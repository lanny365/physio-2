<?php
    $title = $title ?? 'Manual Page';
    $subtitle = $subtitle ?? 'Software guide';
    $items = collect($items ?? [])
        ->filter()
        ->take(4)
        ->map(fn ($item) => \Illuminate\Support\Str::limit((string) $item, 42))
        ->values()
        ->all();
    $accent = $accent ?? '#0d6efd';

    $svgId = md5($title . $subtitle . implode('|', $items) . $accent);
    $safeTitle = e(\Illuminate\Support\Str::limit($title, 36));
    $safeSubtitle = e(\Illuminate\Support\Str::limit($subtitle, 28));
    $slug = \Illuminate\Support\Str::slug($title . '-' . $subtitle);
    $pngPath = public_path('manual-images/' . $slug . '.png');

    $itemRows = '';
    foreach ($items as $index => $item) {
        $y = 226 + ($index * 62);
        $circleY = 249 + ($index * 62);
        $textY = 255 + ($index * 62);
        $safeItem = e($item);

        $itemRows .= <<<SVG
<rect x="310" y="{$y}" width="576" height="46" rx="12" fill="#ffffff" stroke="#dbe5f0"></rect>
<circle cx="338" cy="{$circleY}" r="9" fill="{$accent}"></circle>
<text x="360" y="{$textY}" fill="#32485d" font-size="17" font-family="Arial, sans-serif">{$safeItem}</text>
SVG;
    }

    $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 960 540" role="img" aria-label="{$safeTitle} illustration">
    <defs>
        <linearGradient id="manualBg-{$svgId}" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#f8fbff"></stop>
            <stop offset="100%" stop-color="#eef4fb"></stop>
        </linearGradient>
    </defs>

    <rect x="0" y="0" width="960" height="540" rx="24" fill="url(#manualBg-{$svgId})"></rect>
    <rect x="36" y="36" width="888" height="468" rx="20" fill="#ffffff" stroke="#d9e2ec" stroke-width="2"></rect>

    <rect x="36" y="36" width="888" height="58" rx="20" fill="{$accent}"></rect>
    <circle cx="74" cy="65" r="8" fill="#ffffff" opacity="0.9"></circle>
    <circle cx="99" cy="65" r="8" fill="#ffffff" opacity="0.7"></circle>
    <circle cx="124" cy="65" r="8" fill="#ffffff" opacity="0.5"></circle>

    <text x="160" y="72" fill="#ffffff" font-size="26" font-family="Arial, sans-serif" font-weight="700">{$safeTitle}</text>

    <rect x="70" y="126" width="198" height="320" rx="16" fill="#f5f8fb" stroke="#dde6ef"></rect>
    <text x="94" y="164" fill="#3f5266" font-size="22" font-family="Arial, sans-serif" font-weight="700">Page Guide</text>
    <rect x="94" y="186" width="112" height="10" rx="5" fill="{$accent}" opacity="0.85"></rect>
    <text x="94" y="224" fill="#6b7c8f" font-size="17" font-family="Arial, sans-serif">{$safeSubtitle}</text>

    <rect x="310" y="126" width="576" height="78" rx="16" fill="#f8fbff" stroke="#dbe5f0"></rect>
    <text x="338" y="162" fill="#22384d" font-size="22" font-family="Arial, sans-serif" font-weight="700">Printable visual reference</text>
    <text x="338" y="188" fill="#6b7c8f" font-size="16" font-family="Arial, sans-serif">Use this page together with the notes below when training staff.</text>

    {$itemRows}

    <rect x="310" y="422" width="576" height="24" rx="12" fill="#edf3f8"></rect>
    <rect x="310" y="422" width="224" height="24" rx="12" fill="{$accent}" opacity="0.25"></rect>
</svg>
SVG;

    $imageSrc = file_exists($pngPath)
        ? (!empty($isPdf) ? str_replace('\\', '/', $pngPath) : asset('manual-images/' . $slug . '.png'))
        : 'data:image/svg+xml;base64,' . base64_encode($svg);
?>

<div class="manual-page-image mb-3">
    <img src="<?php echo e($imageSrc); ?>" alt="<?php echo e($title); ?> illustration" class="manual-page-img">
</div>
<?php /**PATH C:\physio-fit2\resources\views\reports\partials\training-manual-illustration.blade.php ENDPATH**/ ?>