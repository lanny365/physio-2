<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($manualMeta['title']); ?></title>
    <style>
        @page {
            margin: 16mm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #1f2d3d;
        }

        .card {
            border: 1px solid #dbe3ec;
            margin-bottom: 16px;
        }

        .card-body {
            padding: 16px;
        }

        .alert {
            border: 1px solid #b6d4fe;
            background: #e7f1ff;
            padding: 12px;
            margin-bottom: 12px;
        }

        .small {
            font-size: 10px;
        }

        .text-uppercase {
            text-transform: uppercase;
        }

        .text-muted {
            color: #6b7280;
        }

        .mb-0 { margin-bottom: 0; }
        .mb-2 { margin-bottom: 8px; }
        .mb-3 { margin-bottom: 12px; }
        .mb-4 { margin-bottom: 16px; }
        .mt-3 { margin-top: 12px; }
        .h2, .h4, .h5, .h6 { margin: 0 0 8px; }
        .h2 { font-size: 24px; }
        .h4 { font-size: 18px; }
        .h5 { font-size: 16px; }
        .h6 { font-size: 14px; }

        .manual-page-image {
            border: 1px solid #dbe3ec;
            margin-bottom: 12px;
        }

        .manual-print-page {
            page-break-before: always;
            page-break-inside: avoid;
        }

        .manual-print-page:first-child {
            page-break-before: auto;
        }

        .manual-page-svg {
            display: block;
            width: 100%;
            height: auto;
        }

        .manual-page-img {
            display: block;
            width: 100%;
            height: auto;
        }

        ul, ol {
            padding-left: 20px;
        }

        li {
            margin-bottom: 6px;
        }
    </style>
</head>
<body>
    <?php echo $__env->make('reports.partials.training-manual-content', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>
</html>
<?php /**PATH C:\physio-fit2\resources\views\reports\training-manual-pdf.blade.php ENDPATH**/ ?>