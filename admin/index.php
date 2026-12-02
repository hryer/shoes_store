<?php
  include("../config/config.php");
  shoes_session_start();
  if(!empty($_SESSION["admin"])){
    header("Location: admin.php");
    exit;
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin sign in · Kuy Shoes Store</title>
  <link rel="icon" href="<?php echo e($base_url); ?>images/1386061917_96324.ico" type="image/x-icon">
  <link rel="preload" href="<?php echo e($base_url); ?>assets/fonts/archivo-latin-var.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?php echo e(shoes_asset('assets/css/app.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(shoes_asset('assets/css/admin.css')); ?>">
</head>
<body data-base="<?php echo e($base_url); ?>">
  <main class="admin-login">
    <section class="admin-login__brand">
      <a class="logo" href="<?php echo e($base_url); ?>"><span class="logo__mark" aria-hidden="true">KUY</span><span class="logo__text">Shoes Store</span></a>
      <div>
        <p class="eyebrow">Admin panel</p>
        <h1>Run the shop floor.</h1>
        <p>Manage products and brands, upload photos, and follow every order and customer in one place.</p>
      </div>
      <p class="hint" style="margin:0">The demo data is reset every night.</p>
    </section>
    <section class="admin-login__form">
      <div>
        <h2>Sign in</h2>
        <p class="muted">Use your admin account to continue.</p>
        <form class="login-form" id="admin_login" method="post" action="index.php" novalidate>
          <div class="field">
            <label for="username">Username</label>
            <input class="input" type="text" id="username" name="username" autocomplete="username" required>
          </div>
          <div class="field">
            <label for="password">Password</label>
            <input class="input" type="password" id="password" name="password" autocomplete="current-password" required>
          </div>
          <p class="alert alert--error" id="success" role="alert" hidden></p>
          <button type="submit" class="btn btn--dark btn--block btn--lg" id="login_submit" name="commit" value="Login">Sign in</button>
        </form>
        <div class="demo-box" id="demo_login" style="margin-top:var(--space-5)">
          <strong>Demo admin account</strong>
          <dl><dt>Username</dt><dd><code>demo</code></dd><dt>Password</dt><dd><code>demo1234</code></dd></dl>
          <button type="button" class="link-btn" id="demo_fill">Fill in demo login</button>
        </div>
        <p style="margin-top:var(--space-5)"><a href="<?php echo e($base_url); ?>"><?php echo icon('arrow-left'); ?> Back to the store</a></p>
      </div>
    </section>
  </main>
  <script src="<?php echo e(shoes_asset('assets/js/admin.js')); ?>" defer></script>
</body>
</html>
