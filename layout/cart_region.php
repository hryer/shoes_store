<?php
/* Cart contents + summary. Rendered by the cart page and re-rendered by
   serviceforajax/showcart.php after every change. Needs a started session
   and the shoes class. */
$cr_lines = array();
$cr_total = 0;
$cr_qty = 0;
foreach(($_SESSION["cart"] ?? array()) as $cr_item){
  $cr_shoes = new shoes((int)$cr_item["shoes_id"], true);
  if($cr_shoes->shoes_id() == 0){ continue; }
  $cr_q = (int)$cr_item["qty"];
  $cr_lines[] = array($cr_shoes, $cr_q, $cr_shoes->price() * $cr_q);
  $cr_total += $cr_shoes->price() * $cr_q;
  $cr_qty += $cr_q;
}
if(!$cr_lines){ ?>
<div class="empty">
  <span class="empty__icon"><?php echo icon('bag'); ?></span>
  <h2>Your cart is empty</h2>
  <p>Find a pair you like and press &ldquo;Add&rdquo;. It will be waiting here.</p>
  <div class="form-actions"><a class="btn btn--dark" href="<?php echo e($base_url); ?>products">Start shopping</a></div>
</div>
<?php } else { ?>
<div class="two-col">
  <div>
    <ul class="cart-lines" id="shoppingcarttable" aria-label="Items in your cart">
    <?php foreach($cr_lines as $l){ list($s, $q, $sub) = $l; $sid = (int)$s->shoes_id(); $sname = trim($s->shoes_name()); ?>
      <li class="cart-line">
        <a class="cart-line__img" href="<?php echo e($base_url); ?>productsdetail/<?php echo $sid; ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo e(shoes_image_url($s->maskot_image($sid), true)); ?>" alt="" width="96" height="96"></a>
        <div>
          <a class="cart-line__title" href="<?php echo e($base_url); ?>productsdetail/<?php echo $sid; ?>"><?php echo e($sname); ?></a>
          <p class="cart-line__meta"><?php echo e($s->brand_name()); ?> &middot; <?php echo e(shoes_price($s->price())); ?> each</p>
          <div class="cart-line__actions">
            <span class="cart-qty">
              <label class="sr-only" for="qty<?php echo $sid; ?>">Quantity for <?php echo e($sname); ?></label>
              <input class="input" type="number" min="1" max="999" inputmode="numeric" id="qty<?php echo $sid; ?>" value="<?php echo $q; ?>">
              <button type="button" class="btn btn--sm editcart" data-shoes-id="<?php echo $sid; ?>">Update<span class="sr-only"> quantity</span></button>
            </span>
            <button type="button" class="link-btn removecart" data-shoes-id="<?php echo $sid; ?>" data-name="<?php echo e($sname); ?>">Remove<span class="sr-only"> <?php echo e($sname); ?></span></button>
          </div>
        </div>
        <p class="cart-line__total"><?php echo e(shoes_price($sub)); ?></p>
      </li>
    <?php } ?>
    </ul>
    <div class="cart-tools">
      <button type="button" class="btn btn--sm" id="updateallcart"><?php echo icon('refresh'); ?> Update all quantities</button>
      <button type="button" class="btn btn--sm btn--ghost" id="clearcart"><?php echo icon('trash'); ?> Clear the cart</button>
    </div>
  </div>
  <aside class="card summary" aria-labelledby="summary_title">
    <h2 class="card__title" id="summary_title">Order summary</h2>
    <dl>
      <dt>Items</dt><dd><?php echo $cr_qty; ?></dd>
      <dt>Shipping</dt><dd>Confirmed by phone</dd>
      <dt class="total">Total</dt><dd class="total" id="cart_total"><?php echo e(shoes_price($cr_total)); ?></dd>
    </dl>
    <a class="btn btn--primary btn--block btn--lg" href="<?php echo e($base_url); ?>index.php?checkout">Proceed to checkout <?php echo icon('arrow-right'); ?></a>
    <a class="btn btn--block" href="<?php echo e($base_url); ?>products">Continue shopping</a>
  </aside>
</div>
<?php }
