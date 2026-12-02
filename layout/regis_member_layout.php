<div class="auth-wrap">
  <div class="page-head">
    <p class="eyebrow">New customer</p>
    <h1>Create your account</h1>
    <p>One account for checkout and order updates. Already have one? Use <strong>Sign in</strong> in the header.</p>
  </div>
  <form class="stack" method="post" action="process/submit_regis.php" id="regis_form">
    <?php
      $cf = array('name' => 'customer_name', 'email' => 'customer_email', 'phone' => 'phone_no', 'gender' => 'gender', 'address' => 'customer_address');
      $cv = array();
      $cf_mode = 'register';
      $cf_locked = false;
      include __DIR__ . '/customer_fields.php';
    ?>
    <div class="card">
      <label class="check"><input type="checkbox" name="term" required> <span>I agree to receive email newsletters and other promotional information, and I have read the terms and conditions of this store.</span></label>
      <div class="form-actions">
        <button type="submit" class="btn btn--primary btn--lg" name="submit" id="submit" value="Submit">Create account</button>
        <a class="btn btn--ghost" href="<?php echo e($base_url); ?>products">Cancel</a>
      </div>
    </div>
  </form>
</div>
