<?php $page_title = "Please sign in"; ?>
<div class="auth-wrap">
  <div class="page-head">
    <h1>Please sign in first</h1>
    <p>You need an account to check out and to see your profile. Sign in below, or create an account in a minute.</p>
  </div>
  <div class="auth-grid">
    <section class="card" aria-labelledby="page_login_title">
      <?php $login_prefix = 'page_login'; $login_heading = 'Sign in'; include __DIR__ . '/login_form.php'; ?>
    </section>
    <section class="card" aria-labelledby="new_title">
      <h2 id="new_title">New here?</h2>
      <p class="muted">Create a free account to save your details and check out faster.</p>
      <a class="btn btn--dark" href="<?php echo e($base_url); ?>index.php?regis">Create account</a>
    </section>
  </div>
</div>
