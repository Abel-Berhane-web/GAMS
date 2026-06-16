<!DOCTYPE html>
<html lang="<?= $lang ?? 'en' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="GAMS - Gondar Agricultural Marketplace System">
    <title><?= htmlspecialchars($title ?? 'GAMS') ?> | GAMS</title>
    <link rel="stylesheet" href="<?= $appUrl ?>/assets/css/style.css?v=3">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js" defer></script>
    <script>
        // Clean InfinityFree ?i=1 param from URL without reloading
        if (window.history.replaceState && window.location.search.match(/[\?&]i=\d+/)) {
            const newUrl = window.location.href.replace(/([&?])i=\d+&?/, '$1').replace(/[&?]$/, '');
            window.history.replaceState({}, document.title, newUrl);
        }
    </script>
</head>
<body>
<?php if (!empty($flashes)): ?>
<div style="position:fixed;top:16px;right:16px;z-index:999;max-width:400px;width:100%;">
<?php foreach ($flashes as $f): ?>
    <div class="alert alert-<?= $f['type'] ?>" onclick="this.remove()" style="cursor:pointer">
        <?= htmlspecialchars($f['message']) ?>
        <span class="alert-close">&times;</span>
    </div>
<?php endforeach; ?>
</div>
<script>setTimeout(()=>{document.querySelectorAll('.alert').forEach(a=>a.remove())},5000);</script>
<?php endif; ?>
