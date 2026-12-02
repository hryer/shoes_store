<?php
 if(!isset($_SESSION["customer_id"])){
      include __DIR__ . "/nologin_layout.php";
      return;
 }
 $fc_db = new database();
 $fc = $fc_db->db_getonerow("SELECT * FROM ms_customer WHERE customer_id=?", array((int)$_SESSION["customer_id"]));
 if($fc == NULL){
      include __DIR__ . "/nologin_layout.php";
      return;
 }
 $fc_is_demo = shoes_is_demo_customer($fc['username']);
?>
<div class="auth-wrap">
  <div class="page-head">
    <p class="eyebrow">My account</p>
    <h1>My profile</h1>
    <p>Keep your contact details and address up to date so we can reach you about your orders.</p>
  </div>
  <?php if(isset($_GET['sucessed'])){ ?><div class="alert alert--success" role="status"><?php echo icon('check'); ?> <span>Your profile has been updated.</span></div><?php } ?>
  <?php if(isset($_GET['error'])){ ?><div class="alert alert--error" role="alert"><?php echo icon('alert'); ?> <span>Your changes were not saved. Please fill all required fields: post code and phone must be digits only, the passwords must match and the username must not be taken.</span></div><?php } ?>
  <?php if($fc_is_demo){ ?><div class="alert alert--info"><?php echo icon('lock'); ?> <span>This is the shared demo account: its username and password cannot be changed.</span></div><?php } ?>
  <form class="stack" method="post" action="process/submit_edit_customer.php" id="profile_form">
    <?php
      $cf = array('name' => 'fullname', 'email' => 'email', 'phone' => 'phone', 'gender' => 'sex', 'address' => 'address');
      $cv = array('name' => $fc['customer_name'], 'email' => $fc['customer_email'], 'phone' => $fc['phone_no'], 'gender' => $fc['gender'],
        'address' => $fc['customer_address'], 'city' => $fc['city'], 'province' => $fc['province'], 'post_code' => $fc['post_code'],
        'country' => $fc['country'], 'username' => $fc['username']);
      $cf_mode = 'profile';
      $cf_locked = $fc_is_demo;
      include __DIR__ . '/customer_fields.php';
    ?>
    <div class="form-actions">
      <button type="submit" class="btn btn--primary btn--lg" name="submit" id="submit" value="Submit">Save changes</button>
      <a class="btn btn--ghost" href="<?php echo e($base_url); ?>">Cancel</a>
    </div>
  </form>
</div>
