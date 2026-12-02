<div class="empty result">
  <span class="empty__icon is-error"><?php echo icon('alert'); ?></span>
  <h1 style="font-size:var(--step-4)">We couldn&rsquo;t create your account</h1>
  <div class="alert alert--error" style="text-align:left">
    <div>
      <p><strong>Please check that:</strong></p>
      <ul style="margin:0; padding-left:1.2rem">
        <li>every field is filled in and the email address is valid,</li>
        <li>phone and post code contain digits only,</li>
        <li>both passwords match,</li>
        <li>the username is not taken yet.</li>
      </ul>
    </div>
  </div>
  <div class="form-actions"><a class="btn btn--primary" href="<?php echo e($base_url); ?>index.php?regis">Try again</a></div>
</div>
