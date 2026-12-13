<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'FashionShop') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= ASSET_URL ?>/css/style.css">
</head>
<body class="bg-light">
<?php foreach (pull_flash() as $f): ?><div class="container pt-3"><div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div></div><?php endforeach; ?>
<?= $content ?>
</body>
</html>
