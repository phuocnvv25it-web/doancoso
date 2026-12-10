<?php
use App\Helpers\Url;

$metaHost = $_SERVER['HTTP_HOST'] ?? '';
$metaHost = preg_match('/^[a-z0-9.:-]+$/i', $metaHost) ? $metaHost : '';
$metaScheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$metaImage = $metaHost ? $metaScheme . '://' . $metaHost . Url::asset('images/og-image.png') : Url::asset('images/og-image.png');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'DaNang PC - Linh Kiện & Phụ Kiện Máy Tính Đà Nẵng') ?></title>
  
  <link rel="icon" type="image/svg+xml" href="<?= Url::asset('images/favicon.svg') ?>">
  <link rel="icon" type="image/png" sizes="256x256" href="<?= Url::asset('images/favicon.png') ?>">
  <link rel="apple-touch-icon" href="<?= Url::asset('images/favicon.png') ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= htmlspecialchars($siteSettings['site_name'] ?? 'DaNang PC') ?>">
  <meta property="og:title" content="<?= htmlspecialchars($pageTitle ?? 'DaNang PC - Linh kiện máy tính') ?>">
  <meta property="og:image:type" content="image/png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image" content="<?= htmlspecialchars($metaImage) ?>">
  <meta property="og:image:alt" content="DaNang PC - Linh kiện máy tính chính hãng tại Đà Nẵng">
  <meta name="twitter:card" content="summary">
  <meta name="twitter:image" content="<?= htmlspecialchars($metaImage) ?>">

  <!-- FontAwesome Icons (Free CDN) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="<?= Url::asset('css/main.css') ?>">
</head>
<body>

  <!-- Site Header -->
  <header class="site-header">
    <?php include dirname(__DIR__) . '/layouts/header.php'; ?>
  </header>

  <!-- Flash Alerts -->
  <div class="container" style="margin-top: 20px;">
    <?php if (!empty($flashSuccess)): ?>
      <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i>
        <div><?= $flashSuccess ?></div>
      </div>
    <?php endif; ?>

    <?php if (!empty($flashError)): ?>
      <div class="alert alert-error">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <div><?= $flashError ?></div>
      </div>
    <?php endif; ?>

    <?php if (!empty($flashInfo)): ?>
      <div class="alert alert-info">
        <i class="fa-solid fa-circle-info"></i>
        <div><?= $flashInfo ?></div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Main Content -->
  <main class="main-content">
    <?= $content ?? '' ?>
  </main>

  <!-- Site Footer -->
  <?php include dirname(__DIR__) . '/layouts/footer.php'; ?>

  <!-- Main JavaScript -->
  <script src="<?= Url::asset('js/main.js') ?>"></script>
</body>
</html>
