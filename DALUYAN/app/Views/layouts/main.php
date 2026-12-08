<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover, interactive-widget=resizes-content">
  <meta name="theme-color" content="#101a2b">
  <title><?= esc($pageTitle ?? 'DALUYAN SSC-UIM') ?></title>
  <?php if (!empty($pageDescription)): ?>
  <meta name="description" content="<?= esc($pageDescription) ?>">
  <?php endif; ?>
  <?php if (!empty($noIndex)): ?>
  <meta name="robots" content="noindex, nofollow">
  <?php endif; ?>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/brand.css') ?>">
  <script src="<?= base_url('assets/js/page-buffer.js') ?>"></script>

  <?= $this->renderSection('head') ?>
</head>
<body>
  <?= $this->renderSection('content') ?>
</body>
</html>
