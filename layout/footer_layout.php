<?php
$ftr_db = new database();
$ftr_brands = $ftr_db->db_queryresult("SELECT mb.brand_id, mb.brand_name FROM ms_brand mb WHERE EXISTS (SELECT 1 FROM ms_shoes ms WHERE ms.brand_id = mb.brand_id) ORDER BY mb.brand_name LIMIT 6");
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a class="logo" href="<?php echo e($base_url); ?>"><span class="logo__mark" aria-hidden="true">KUY</span><span class="logo__text">Shoes Store</span></a>
        <p>Sneakers and everyday shoes, picked by people who wear them. Kuy means &ldquo;let&rsquo;s go&rdquo;.</p>
      </div>
      <div>
        <h2>Shop</h2>
        <ul>
          <li><a href="<?php echo e($base_url); ?>products">All shoes</a></li>
          <?php foreach($ftr_brands as $fb){ ?>
          <li><a href="<?php echo e($base_url); ?>index.php?products&amp;brand_id=<?php echo (int)$fb['brand_id']; ?>"><?php echo e($fb['brand_name']); ?></a></li>
          <?php } ?>
        </ul>
      </div>
      <div>
        <h2>Help</h2>
        <ul>
          <li><a href="<?php echo e($base_url); ?>faqs">FAQs</a></li>
          <li><a href="<?php echo e($base_url); ?>contact">Contact us</a></li>
          <li><a href="<?php echo e($base_url); ?>about">About</a></li>
        </ul>
      </div>
      <div>
        <h2>Account</h2>
        <ul>
          <li><a href="<?php echo e($base_url); ?>index.php?customer_detail">My profile</a></li>
          <li><a href="<?php echo e($base_url); ?>index.php?shoppingcart">My cart</a></li>
          <li><a href="<?php echo e($base_url); ?>index.php?checkout">Checkout</a></li>
          <li><a href="<?php echo e($base_url); ?>index.php?regis">Create account</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; 2016 Kuy Shoes Store &middot; Created by <a href="https://www.linkedin.com/in/harry-ermawan">Harry Ermawan</a></span>
      <span>Final project for PHP native at <a href="https://www.babastudio.com">Baba Studio Web Consultant</a></span>
    </div>
  </div>
</footer>
