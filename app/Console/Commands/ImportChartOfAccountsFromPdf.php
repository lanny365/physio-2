<?php

namespace App\Console\Commands;

use App\Models\Branch;
use App\Models\GlAccount;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class ImportChartOfAccountsFromPdf extends Command
{
    protected $signature = 'account:import-chart-of-accounts
                            {pdf_path? : Absolute path to the chart-of-accounts PDF}
                            {--branch_id= : Optional branch to attach imported accounts to}
                            {--replace-existing : Update existing accounts that share the same code}';

    protected $description = 'Import a chart of accounts and sub-accounts from a PDF using Windows OCR.';

    protected array $codeOccurrenceMap = [];

    public function handle(): int
    {
        $pdfPath = $this->argument('pdf_path') ?: 'C:\Data\ILARO\CHART OF ACCOUNT.pdf';
        $pdfPath = trim((string) $pdfPath);

        if (!File::exists($pdfPath)) {
            $this->error("PDF file not found: {$pdfPath}");

            return self::FAILURE;
        }

        $branchId = $this->option('branch_id');
        if ($branchId !== null && $branchId !== '') {
            Branch::findOrFail((int) $branchId);
        } else {
            $branchId = null;
        }

        $this->info('Reading chart of accounts from PDF...');
        $ocrRows = $this->extractRowsFromPdf($pdfPath);
        $accounts = $this->buildAccountsFromRows($ocrRows);

        if ($accounts->isEmpty()) {
            $this->error('No chart-of-account rows could be extracted from the PDF.');

            return self::FAILURE;
        }

        $this->info('Importing chart of accounts...');

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $imported = [];

        foreach ($accounts->sortBy([
            fn (array $account) => strlen($account['account_code']),
            fn (array $account) => $account['account_code'],
        ]) as $account) {
            $payload = [
                'branch_id' => $branchId,
                'parent_id' => null,
                'account_name' => $account['account_name'],
                'account_type' => $account['account_type'],
                'description' => $account['description'],
                'is_active' => true,
            ];

            if (!empty($account['parent_code'])) {
                $payload['parent_id'] = $imported[$account['parent_code']]->id
                    ?? GlAccount::query()->where('account_code', $account['parent_code'])->value('id');
            }

            $existing = GlAccount::query()->where('account_code', $account['account_code'])->first();

            if ($existing && !$this->option('replace-existing')) {
                $imported[$account['account_code']] = $existing;
                $skipped++;
                continue;
            }

            $record = GlAccount::updateOrCreate(
                ['account_code' => $account['account_code']],
                $payload
            );

            $imported[$account['account_code']] = $record;

            if ($existing) {
                $updated++;
            } else {
                $created++;
            }
        }

        $this->table(
            ['Created', 'Updated', 'Skipped', 'Total Parsed'],
            [[
                number_format($created),
                number_format($updated),
                number_format($skipped),
                number_format($accounts->count()),
            ]]
        );

        return self::SUCCESS;
    }

    protected function extractRowsFromPdf(string $pdfPath): Collection
    {
        $tempScriptBase = tempnam(sys_get_temp_dir(), 'coa_ocr_');
        $tempScript = $tempScriptBase . '.ps1';
        @rename($tempScriptBase, $tempScript);

        $script = <<<'POWERSHELL'
Add-Type -AssemblyName System.Runtime.WindowsRuntime
[void][Windows.Storage.StorageFile, Windows.Storage, ContentType=WindowsRuntime]
[void][Windows.Data.Pdf.PdfDocument, Windows.Data.Pdf, ContentType=WindowsRuntime]
[void][Windows.Storage.Streams.InMemoryRandomAccessStream, Windows.Storage.Streams, ContentType=WindowsRuntime]
[void][Windows.Graphics.Imaging.BitmapDecoder, Windows.Graphics.Imaging, ContentType=WindowsRuntime]
[void][Windows.Media.Ocr.OcrEngine, Windows.Media.Ocr, ContentType=WindowsRuntime]
[void][Windows.Graphics.Imaging.SoftwareBitmap, Windows.Graphics.Imaging, ContentType=WindowsRuntime]

function Await-AsyncOperation {
    param([Parameter(Mandatory = $true)] $AsyncOperation, [Parameter(Mandatory = $true)] [Type] $ResultType)

    $method = [System.WindowsRuntimeSystemExtensions].GetMethods() |
        Where-Object {
            $_.Name -eq 'AsTask' -and
            $_.IsGenericMethodDefinition -and
            $_.GetGenericArguments().Count -eq 1 -and
            $_.GetParameters().Count -eq 1
        } |
        Select-Object -First 1

    $genericMethod = $method.MakeGenericMethod($ResultType)
    $task = $genericMethod.Invoke($null, @($AsyncOperation))
    $task.Wait()

    return $task.Result
}

function Await-AsyncAction {
    param([Parameter(Mandatory = $true)] $AsyncAction)

    $method = [System.WindowsRuntimeSystemExtensions].GetMethods() |
        Where-Object {
            $_.Name -eq 'AsTask' -and
            -not $_.IsGenericMethod -and
            $_.GetParameters().Count -eq 1 -and
            $_.GetParameters()[0].ParameterType.FullName -eq 'Windows.Foundation.IAsyncAction'
        } |
        Select-Object -First 1

    $task = $method.Invoke($null, @($AsyncAction))
    $task.Wait()
}

$pdfPath = $args[0]
$file = Await-AsyncOperation ([Windows.Storage.StorageFile]::GetFileFromPathAsync($pdfPath)) ([Windows.Storage.StorageFile])
$pdf = Await-AsyncOperation ([Windows.Data.Pdf.PdfDocument]::LoadFromFileAsync($file)) ([Windows.Data.Pdf.PdfDocument])
$engine = [Windows.Media.Ocr.OcrEngine]::TryCreateFromUserProfileLanguages()
$rows = New-Object System.Collections.Generic.List[object]

for ($pageIndex = 0; $pageIndex -lt $pdf.PageCount; $pageIndex++) {
    $page = $pdf.GetPage($pageIndex)
    $stream = New-Object Windows.Storage.Streams.InMemoryRandomAccessStream
    Await-AsyncAction ($page.RenderToStreamAsync($stream))
    $decoder = Await-AsyncOperation ([Windows.Graphics.Imaging.BitmapDecoder]::CreateAsync($stream)) ([Windows.Graphics.Imaging.BitmapDecoder])
    $bitmap = Await-AsyncOperation ($decoder.GetSoftwareBitmapAsync()) ([Windows.Graphics.Imaging.SoftwareBitmap])
    $result = Await-AsyncOperation ($engine.RecognizeAsync($bitmap)) ([Windows.Media.Ocr.OcrResult])

    foreach ($line in $result.Lines) {
        $rects = @($line.Words | ForEach-Object { $_.BoundingRect })
        if ($rects.Count -eq 0) {
            continue
        }

        $left = ($rects | Measure-Object -Property X -Minimum).Minimum
        $top = ($rects | Measure-Object -Property Y -Minimum).Minimum

        $rows.Add([pscustomobject]@{
            page = $pageIndex + 1
            left = [math]::Round($left, 2)
            top = [math]::Round($top, 2)
            text = $line.Text
        }) | Out-Null
    }

    $page.Dispose()
}

$rows | ConvertTo-Json -Depth 4 -Compress
POWERSHELL;

        File::put($tempScript, $script);

        $process = new Process([
            'powershell',
            '-NoProfile',
            '-ExecutionPolicy',
            'Bypass',
            '-File',
            $tempScript,
            $pdfPath,
        ]);

        $process->setTimeout(180);
        $process->run();
        File::delete($tempScript);

        if (!$process->isSuccessful()) {
            throw new \RuntimeException('Failed to OCR chart-of-accounts PDF: ' . $process->getErrorOutput());
        }

        $decoded = json_decode($process->getOutput(), true);

        if (!is_array($decoded)) {
            throw new \RuntimeException('Failed to decode OCR output from chart-of-accounts import.');
        }

        return collect($decoded)
            ->map(function (array $row) {
                return [
                    'page' => (int) $row['page'],
                    'left' => (float) $row['left'],
                    'top' => (float) $row['top'],
                    'text' => trim((string) $row['text']),
                ];
            })
            ->filter(fn (array $row) => $row['text'] !== '')
            ->values();
    }

    protected function buildAccountsFromRows(Collection $rows): Collection
    {
        $groupedRows = $rows
            ->sortBy([
                fn (array $row) => $row['page'],
                fn (array $row) => $row['top'],
                fn (array $row) => $row['left'],
            ])
            ->groupBy('page');

        $accounts = collect();

        foreach ($groupedRows as $page => $pageRows) {
            $nameRows = $pageRows
                ->filter(function (array $row) {
                    return $row['left'] >= 230 && !$this->shouldIgnoreNameText($row['text']);
                })
                ->values();

            foreach ($pageRows as $row) {
                if ($row['left'] >= 220) {
                    continue;
                }

                $code = $this->normalizeCode($row['text'], (int) $page);
                if ($code === null) {
                    continue;
                }

                $name = $this->resolveAccountName($nameRows, $row['top']);
                if ($name === null) {
                    continue;
                }

                $accounts->push([
                    'account_code' => $code,
                    'parent_code' => strlen($code) === 7 ? substr($code, 0, 5) : null,
                    'account_name' => $this->normalizeAccountName($name),
                    'account_type' => $this->inferAccountType($code),
                    'description' => 'Imported from CHART OF ACCOUNT.pdf',
                ]);
            }
        }

        return $accounts
            ->unique('account_code')
            ->values();
    }

    protected function resolveAccountName(Collection $nameRows, float $top): ?string
    {
        $match = $nameRows->first(function (array $row) use ($top) {
            return abs($row['top'] - $top) <= 2;
        });

        return $match['text'] ?? null;
    }

    protected function shouldIgnoreNameText(string $text): bool
    {
        $normalized = strtoupper(trim($text));

        if ($normalized === '') {
            return true;
        }

        if (in_array($normalized, ['LIABILITIES', 'INCOME', 'EXPENSES'], true)) {
            return true;
        }

        foreach ([
            'AVEST MICROFINANCE BANK LIMITED',
            'EAST CAMPUS, THE FEDERAL POLYTECHNIC, ILARO, OGUN STATE.',
            'TEL:08054559115',
            'CHART OF ACCOUNTS',
            'PRINTED ON :',
        ] as $header) {
            if ($normalized === $header) {
                return true;
            }
        }

        if (str_starts_with($normalized, 'SATURDAY,')) {
            return true;
        }

        return false;
    }

    protected function normalizeCode(string $rawCode, int $page): ?string
    {
        $rawCode = trim($rawCode);

        $pageSpecificMap = [
            1 => ['10105M' => '1010901'],
            3 => ['1021 SO:' => '1021505', '1021' => '1021805'],
            4 => ['LONCQ)7' => '1022007'],
            5 => ['20105M' => '2010901', '2011CH)1' => '2011001'],
            6 => ['20205M' => '2020901'],
            7 => ['2021' => '2021505'],
        ];

        $upperRawCode = strtoupper($rawCode);

        if (isset($pageSpecificMap[$page][$upperRawCode])) {
            return $pageSpecificMap[$page][$upperRawCode];
        }

        if ($page === 10 && $upperRawCode === '5020') {
            $occurrence = $this->codeOccurrenceMap['10:5020'] ?? 0;
            $this->codeOccurrenceMap['10:5020'] = $occurrence + 1;

            return (string) (5020110 + $occurrence);
        }

        $normalized = preg_replace('/[^0-9]/', '', $upperRawCode);

        if ($normalized === null || !in_array(strlen($normalized), [5, 7], true)) {
            return null;
        }

        return $normalized;
    }

    protected function normalizeAccountName(string $name): string
    {
        $name = trim(preg_replace('/\s+/', ' ', $name) ?? $name);

        $replacements = [
            'Offce' => 'Office',
            'Pheripherals' => 'Peripherals',
            'Genaral' => 'General',
            'Genual' => 'General',
            'Savmgs' => 'Savings',
            'Investhnent' => 'Investment',
            'Prcn•ision' => 'Provision',
            'V ehicle' => 'Vehicle',
            'Phenpherals' => 'Peripherals',
            'Profasional' => 'Professional',
            'Niachinery' => 'Machinery',
            'Equlptment' => 'Equipment',
            'laxation' => 'Taxation',
            'Ireuury' => 'Treasury',
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $name);
    }

    protected function inferAccountType(string $accountCode): string
    {
        if (str_starts_with($accountCode, '1')) {
            return 'asset';
        }

        if (str_starts_with($accountCode, '201') || str_starts_with($accountCode, '202')) {
            return 'liability';
        }

        if (str_starts_with($accountCode, '203') || str_starts_with($accountCode, '204')) {
            return 'equity';
        }

        if (str_starts_with($accountCode, '4')) {
            return 'income';
        }

        return 'expense';
    }
}
