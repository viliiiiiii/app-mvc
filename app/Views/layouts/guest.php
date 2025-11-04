<?php
$title ??= $config->get('name');
$manifest = $config->get('pwa.manifest', '/manifest.webmanifest');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= sanitize($title); ?> - <?= sanitize($config->get('name')); ?></title>
  <link rel="stylesheet" href="/assets/css/app.css?v=pro-1.1">
  <link rel="icon" href="/assets/favicon.ico">
  <link rel="manifest" href="<?= sanitize($manifest); ?>">
  <meta name="theme-color" content="#f6f9ff">
  <script type="module" src="/assets/js/app.js?v=pro-1.1" defer></script>
</head>
<body class="guest">
  <?= $content; ?>
  <script>
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
      navigator.serviceWorker.register('<?= sanitize($config->get('pwa.service_worker', '/service-worker.js')); ?>').catch(function(err) {
        console.warn('SW registration failed', err);
      });
    });
  }
  </script>
</body>
</html>
