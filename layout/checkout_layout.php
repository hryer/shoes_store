<?php
if(!isset($_SESSION["customer_id"])){
  include __DIR__ . "/nologin_layout.php";
  return;
}
$co_lines = array();
$co_total = 0;
foreach(($_SESSION["cart"] ?? array()) as $co_item){
  $co_s = new shoes((int)$co_item["shoes_id"]);
  if($co_s->shoes_id() == 0){ continue; }
  $co_q = (int)$co_item["qty"];
  $co_lines[] = array($co_s, $co_q);
  $co_total += $co_s->price() * $co_q;
}
?>
<div class="page-head">
  <h1>Checkout</h1>
  <p>Tell us where to send your shoes. We will call to confirm the order before shipping.</p>
</div>
<?php if(!$co_lines){ ?>
<div class="empty">
  <span class="empty__icon"><?php echo icon('bag'); ?></span>
  <h2>Your cart is empty</h2>
  <p>Add a pair or two to your cart before checking out.</p>
  <div class="form-actions"><a class="btn btn--dark" href="<?php echo e($base_url); ?>products">Continue shopping</a></div>
</div>
<?php return; } ?>

<form class="two-col" action="process/save_order.php" method="post">
  <div>
    <section class="card" aria-labelledby="ship_title">
      <h2 class="card__title" id="ship_title">Shipping information</h2>
      <div class="form-grid">
        <div class="field span-2">
          <label for="fullname">Full name</label>
          <input class="input" type="text" id="fullname" name="fullname" value="<?php echo e($_SESSION["customer_name"]); ?>" readonly>
          <span class="hint">Taken from your profile. Must match the name on your bank account.</span>
        </div>
        <div class="field span-2">
          <label for="address">Address <span class="req" aria-hidden="true">*</span></label>
          <input class="input" type="text" id="address" name="address" autocomplete="street-address" maxlength="100" required>
        </div>
        <div class="field">
          <label for="city">City <span class="req" aria-hidden="true">*</span></label>
          <input class="input" type="text" id="city" name="city" autocomplete="address-level2" maxlength="100" required>
        </div>
        <div class="field">
          <label for="country">Country <span class="req" aria-hidden="true">*</span></label>
          <input class="input" type="text" id="country" name="country" autocomplete="country-name" maxlength="100" required>
        </div>
        <div class="field">
          <label for="email">Email <span class="req" aria-hidden="true">*</span></label>
          <input class="input" type="email" id="email" name="email" autocomplete="email" maxlength="100" required>
        </div>
        <div class="field">
          <label for="phone">Phone <span class="req" aria-hidden="true">*</span></label>
          <input class="input" type="tel" id="phone" name="phone" autocomplete="tel" maxlength="15" required aria-describedby="phone_hint">
          <span class="hint" id="phone_hint">We may call this number to verify and complete the order.</span>
        </div>
      </div>
    </section>

    <section class="card" aria-labelledby="pay_title">
      <h2 class="card__title" id="pay_title">Payment</h2>
      <p class="muted">Pay by bank transfer after placing the order. Our admin confirms your payment by phone.</p>
      <div class="pay-options">
        <div class="pay-option"><img src="images/bank-bca.png" alt="BCA" width="84" height="48"><p><strong>BCA transfer</strong>Recommended if you bank with BCA. Fastest confirmation.</p></div>
        <div class="pay-option"><img src="images/bank-mandiri.jpg" alt="Mandiri" width="84" height="48"><p><strong>Mandiri transfer</strong>Recommended if you bank with Mandiri. Fastest confirmation.</p></div>
      </div>
    </section>
  </div>

  <aside class="card summary" aria-labelledby="co_summary">
    <h2 class="card__title" id="co_summary">Your order</h2>
    <ul class="summary-lines">
      <?php foreach($co_lines as $l){ list($s, $q) = $l; ?>
      <li>
        <img class="thumb" src="<?php echo e(shoes_image_url($s->maskot_image($s->shoes_id()), true)); ?>" alt="" width="56" height="56">
        <span><a href="productsdetail/<?php echo (int)$s->shoes_id(); ?>"><?php echo e(trim($s->shoes_name())); ?></a><br><span class="qtyx"><?php echo $q; ?> &times; <?php echo e(shoes_price($s->price())); ?></span></span>
        <strong><?php echo e(shoes_price($s->price() * $q)); ?></strong>
      </li>
      <?php } ?>
    </ul>
    <dl>
      <dt class="total">Total</dt><dd class="total"><?php echo e(shoes_price($co_total)); ?></dd>
    </dl>
    <label class="check" style="margin-bottom:var(--space-4)">
      <input type="checkbox" value="commit" name="commit" required>
      <span>I accept the terms of use of this store.</span>
    </label>
    <button type="submit" class="btn btn--primary btn--block btn--lg">Place order</button>
    <a class="btn btn--block" href="index.php?shoppingcart">Edit cart</a>
  </aside>
</form>
