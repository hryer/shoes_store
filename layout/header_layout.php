<?php
/* Top bar, header (logo, nav, search, account, cart). Expects $page (route key). */
$hdr_cart_qty = 0;
if(!empty($_SESSION["cart"])){
  $hdr_cart = new shoppingcart();
  $hdr_cart_qty = $hdr_cart->gettotalqty();
}
$hdr_logged_in = isset($_SESSION["customer_name"]);
$hdr_nav = array(
  'home' => array('Home', 'home'),
  'products' => array('Shop', 'products'),
  'about' => array('About', 'about'),
  'faqs' => array('FAQs', 'faqs'),
  'contact' => array('Contact', 'contact'),
);
?>
<div class="topbar">
  <div class="container">
    <p style="margin:0">Demo store &middot; pay by bank transfer &middot; data resets every night</p>
    <div class="topbar__links">
      <a href="<?php echo e($base_url); ?>faqs">Help</a>
      <a href="<?php echo e($base_url); ?>admin/">Admin panel</a>
    </div>
  </div>
</div>
<header class="site-header">
  <div class="container site-header__row">
    <a class="logo" href="<?php echo e($base_url); ?>" aria-label="Kuy Shoes Store, home">
      <span class="logo__mark" aria-hidden="true">KUY</span><span class="logo__text" aria-hidden="true">Shoes Store</span>
    </a>

    <nav class="main-nav" id="main_nav" aria-label="Main">
      <ul>
        <?php foreach($hdr_nav as $key => $item){ ?>
        <li><a href="<?php echo e($base_url . $item[1]); ?>"<?php if($page === $key){ echo ' aria-current="page"'; } ?>><?php echo e($item[0]); ?></a></li>
        <?php } ?>
      </ul>
    </nav>

    <form class="search" action="<?php echo e($base_url); ?>index.php" method="get" role="search">
      <input type="hidden" name="products" value="">
      <label class="sr-only" for="s">Search shoes</label>
      <?php echo icon('search'); ?>
      <input class="input" type="search" name="s" id="s" placeholder="Search shoes" value="<?php echo e($_GET['s'] ?? ''); ?>">
    </form>

    <div class="header-actions">
      <div class="account">
        <button type="button" class="btn btn--ghost btn--icon" id="account_toggle" aria-expanded="false" aria-controls="account_panel">
          <?php echo icon('user'); ?><span class="sr-only"><?php echo $hdr_logged_in ? 'Your account' : 'Sign in'; ?></span>
        </button>
        <div class="account__panel" id="account_panel" hidden>
          <?php if($hdr_logged_in){ ?>
          <div id="login_info">
            <p class="eyebrow">Signed in as</p>
            <h2 id="customer_name_active"><?php echo e($_SESSION["customer_name"]); ?></h2>
            <ul class="account__menu">
              <li><a href="<?php echo e($base_url); ?>index.php?customer_detail"><?php echo icon('user'); ?> My profile</a></li>
              <li><a href="<?php echo e($base_url); ?>index.php?shoppingcart"><?php echo icon('bag'); ?> My cart</a></li>
              <li><a href="<?php echo e($base_url); ?>index.php?checkout"><?php echo icon('arrow-right'); ?> Checkout</a></li>
              <li><a href="<?php echo e($base_url); ?>process/logout.php"><?php echo icon('logout'); ?> Log out</a></li>
            </ul>
          </div>
          <?php } else { ?>
          <div id="login_box">
            <?php $login_prefix = 'login'; $login_heading = 'Sign in'; include __DIR__ . '/login_form.php'; ?>
          </div>
          <?php } ?>
        </div>
      </div>
      <a class="btn btn--ghost btn--icon cart-link" href="<?php echo e($base_url); ?>index.php?shoppingcart">
        <?php echo icon('bag'); ?><span class="sr-only">Cart, </span>
        <span class="cart-count" id="totalqty" data-count="<?php echo (int)$hdr_cart_qty; ?>"><?php echo (int)$hdr_cart_qty; ?></span><span class="sr-only"> items</span>
      </a>
      <button type="button" class="btn btn--ghost btn--icon nav-toggle" aria-expanded="false" aria-controls="main_nav">
        <?php echo icon('menu'); ?><span class="sr-only">Menu</span>
      </button>
    </div>
  </div>
</header>
