<?php
/* Customer sign-in form (AJAX, see assets/js/app.js). Expects $login_prefix
   (id prefix, unique per page) and optional $login_heading. */
$lp = $login_prefix ?? 'login';
?>
<form class="login-form js-login-form" method="post" action="<?php echo e($base_url); ?>serviceforajax/ceklogin.php" novalidate>
  <?php if(!empty($login_heading)){ ?><h2 id="<?php echo e($lp); ?>_title"><?php echo e($login_heading); ?></h2><?php } ?>
  <div class="field">
    <label for="<?php echo e($lp); ?>_username">Username</label>
    <input class="input" type="text" name="username" id="<?php echo e($lp); ?>_username" autocomplete="username" required>
  </div>
  <div class="field">
    <label for="<?php echo e($lp); ?>_password">Password</label>
    <input class="input" type="password" name="password" id="<?php echo e($lp); ?>_password" autocomplete="current-password" required>
  </div>
  <p class="alert alert--error js-login-error" id="<?php echo e($lp); ?>_error" role="alert" hidden>
    <?php echo icon('alert'); ?> <span>Wrong username or password. Please try again.</span>
  </p>
  <div class="form-actions">
    <button type="submit" class="btn btn--primary" id="<?php echo e($lp); ?>_submit">Sign in</button>
    <a class="btn" href="<?php echo e($base_url); ?>index.php?regis">Create account</a>
  </div>
  <div class="demo-box">
    <strong>Demo customer account</strong>
    <dl><dt>Username</dt><dd><code>demo</code></dd><dt>Password</dt><dd><code>demo1234</code></dd></dl>
    <button type="button" class="link-btn js-demo-fill">Fill in demo login</button>
  </div>
</form>
