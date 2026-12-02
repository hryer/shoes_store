<?php
/* Shared customer form fields for register + profile.
   Expects $cf (field-name map), $cv (values) and $cf_mode ('register'|'profile'). */
$v = function($k) use ($cv){ return e($cv[$k] ?? ''); };
$is_female = strcasecmp((string)($cv['gender'] ?? ''), 'Female') === 0;
$req = '<span class="req" aria-hidden="true">*</span>';
?>
<fieldset class="card">
  <legend class="card__title">About you</legend>
  <div class="form-grid">
    <div class="field span-2">
      <label for="<?php echo $cf['name']; ?>_f">Full name <?php echo $req; ?></label>
      <input class="input" type="text" id="<?php echo $cf['name']; ?>_f" name="<?php echo $cf['name']; ?>" value="<?php echo $v('name'); ?>" autocomplete="name" required>
    </div>
    <div class="field">
      <label for="<?php echo $cf['email']; ?>_f">Email <?php echo $req; ?></label>
      <input class="input" type="email" id="<?php echo $cf['email']; ?>_f" name="<?php echo $cf['email']; ?>" value="<?php echo $v('email'); ?>" autocomplete="email" required>
    </div>
    <div class="field">
      <label for="<?php echo $cf['phone']; ?>_f">Phone <?php echo $req; ?></label>
      <input class="input" type="tel" id="<?php echo $cf['phone']; ?>_f" name="<?php echo $cf['phone']; ?>" value="<?php echo $v('phone'); ?>" autocomplete="tel" inputmode="numeric" pattern="[0-9]{1,18}" maxlength="18" required aria-describedby="phone_hint">
      <span class="hint" id="phone_hint">Digits only, e.g. 081234567890</span>
    </div>
    <fieldset class="field span-2">
      <legend class="label">Gender <?php echo $req; ?></legend>
      <div class="choice-row">
        <label class="choice"><input type="radio" name="<?php echo $cf['gender']; ?>" value="Male" required<?php if($cf_mode === 'profile' && !$is_female){ echo ' checked'; } ?>> Male</label>
        <label class="choice"><input type="radio" name="<?php echo $cf['gender']; ?>" value="Female"<?php if($cf_mode === 'profile' && $is_female){ echo ' checked'; } ?>> Female</label>
      </div>
    </fieldset>
  </div>
</fieldset>

<fieldset class="card">
  <legend class="card__title">Address</legend>
  <div class="form-grid">
    <div class="field span-2">
      <label for="<?php echo $cf['address']; ?>_f">Street address <?php echo $req; ?></label>
      <input class="input" type="text" id="<?php echo $cf['address']; ?>_f" name="<?php echo $cf['address']; ?>" value="<?php echo $v('address'); ?>" autocomplete="street-address" required>
    </div>
    <div class="field">
      <label for="city_f">City <?php echo $req; ?></label>
      <input class="input" type="text" id="city_f" name="city" value="<?php echo $v('city'); ?>" autocomplete="address-level2" required>
    </div>
    <div class="field">
      <label for="province_f">Province <?php echo $req; ?></label>
      <input class="input" type="text" id="province_f" name="province" value="<?php echo $v('province'); ?>" autocomplete="address-level1" required>
    </div>
    <div class="field">
      <label for="post_code_f">Post code <?php echo $req; ?></label>
      <input class="input" type="text" id="post_code_f" name="post_code" value="<?php echo $v('post_code'); ?>" autocomplete="postal-code" inputmode="numeric" pattern="[0-9]{1,9}" maxlength="9" required>
    </div>
    <div class="field">
      <label for="country_f">Country <?php echo $req; ?></label>
      <input class="input" type="text" id="country_f" name="country" value="<?php echo $v('country'); ?>" autocomplete="country-name" maxlength="20" required>
    </div>
  </div>
</fieldset>

<fieldset class="card">
  <legend class="card__title"><?php echo $cf_mode === 'register' ? 'Sign-in details' : 'Username and password'; ?></legend>
  <div class="form-grid">
    <div class="field span-2">
      <label for="username_f">Username <?php echo $req; ?></label>
      <input class="input" type="text" id="username_f" name="username" value="<?php echo $v('username'); ?>" autocomplete="username" maxlength="50" required<?php if(!empty($cf_locked)){ echo ' readonly aria-describedby="locked_hint"'; } ?>>
      <?php if(!empty($cf_locked)){ ?><span class="hint" id="locked_hint">The shared demo account keeps its username and password.</span><?php } ?>
    </div>
    <div class="field">
      <label for="password_f"><?php echo $cf_mode === 'register' ? 'Password ' . $req : 'New password'; ?></label>
      <input class="input" type="password" id="password_f" name="password" autocomplete="new-password"<?php echo $cf_mode === 'register' ? ' required' : ''; ?><?php if(!empty($cf_locked)){ echo ' disabled'; } ?>>
      <?php if($cf_mode === 'profile'){ ?><span class="hint">Leave empty to keep your current password.</span><?php } ?>
    </div>
    <div class="field">
      <label for="cpassword_f">Confirm password<?php echo $cf_mode === 'register' ? ' ' . $req : ''; ?></label>
      <input class="input" type="password" id="cpassword_f" name="cpassword" autocomplete="new-password"<?php echo $cf_mode === 'register' ? ' required' : ''; ?><?php if(!empty($cf_locked)){ echo ' disabled'; } ?>>
    </div>
  </div>
</fieldset>
