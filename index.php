<?php
// index.php
?>
<!DOCTYPE html>
<html>
<head>
  <title>FrankenPHP Demo</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    .container { max-width: 800px; margin: 0 auto; }
    .feature { background: #f4f4f4; padding: 20px; margin: 10px 0; border-radius: 5px; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Hello from FrankenPHP!</h1>
    <div class="feature">
      <h3>Server Information</h3>
      <p><strong>PHP Version:</strong> <?= PHP_VERSION ?></p>
      <p><strong>Server Software:</strong> <?= $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' ?></p>
      <p><strong>Request Time:</strong> <?= date('Y-m-d H:i:s') ?></p>
    </div>

    <div class="feature">
      <h3>HTTP Protocol</h3>
      <p><strong>Protocol:</strong> <?= $_SERVER['SERVER_PROTOCOL'] ?? 'Unknown' ?></p>
      <p><strong>HTTPS:</strong> <?= isset($_SERVER['HTTPS']) ? 'Yes' : 'No' ?></p>
    </div>
  </div>
</body>
</html>