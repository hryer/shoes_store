<?php
$home_shoes = new shoes();
$home_new = $home_shoes->catalog(array("order" => "newest", "limit" => 3));
// best sellers = most ordered products
$home_best = $home_shoes->db_queryresult("SELECT ms.shoes_id, ms.shoes_name, ms.price, mb.brand_name, SUM(od.jumlah_barang) AS sold,
    (SELECT si.image_name FROM ms_shoes_image si WHERE si.shoes_id = ms.shoes_id AND si.maskot = 1 ORDER BY si.image_id DESC LIMIT 1) AS image_name
  FROM tr_order_detail od INNER JOIN ms_shoes ms ON ms.shoes_id = od.shoes_id LEFT JOIN ms_brand mb ON mb.brand_id = ms.brand_id
  GROUP BY ms.shoes_id, ms.shoes_name, ms.price, mb.brand_name ORDER BY sold DESC LIMIT 3");
$home_brands = $home_shoes->db_queryresult("SELECT mb.brand_id, mb.brand_name, COUNT(ms.shoes_id) AS n FROM ms_brand mb
  INNER JOIN ms_shoes ms ON ms.brand_id = mb.brand_id GROUP BY mb.brand_id, mb.brand_name ORDER BY mb.brand_name");
$hero_img = array(
  shoes_image_url($home_shoes->maskot_image(2)),
  shoes_image_url($home_shoes->maskot_image(5)),
  shoes_image_url($home_shoes->maskot_image(3)),
);
?>
<section class="hero" aria-labelledby="hero_title">
  <div>
    <p class="eyebrow">New season &middot; Jakarta</p>
    <h1 id="hero_title">Fresh pairs.<br>Kuy, let&rsquo;s go.</h1>
    <p>Classic court shoes, skate staples and everyday sneakers from adidas, Nike, Vans, Puma and more.</p>
    <div class="form-actions">
      <a class="btn btn--primary btn--lg" href="<?php echo e($base_url); ?>products">Shop all shoes <?php echo icon('arrow-right'); ?></a>
      <a class="btn btn--lg" href="#new">See what&rsquo;s new</a>
    </div>
  </div>
  <div class="hero__art" aria-hidden="true">
    <figure><img src="<?php echo e($hero_img[0]); ?>" alt="" width="600" height="300"></figure>
    <figure><img src="<?php echo e($hero_img[1]); ?>" alt="" width="300" height="300"></figure>
    <figure><img src="<?php echo e($hero_img[2]); ?>" alt="" width="300" height="300"></figure>
  </div>
</section>

<section class="section" aria-labelledby="brands_title">
  <div class="section-head"><h2 id="brands_title">Shop by brand</h2></div>
  <div class="brand-strip">
    <?php foreach($home_brands as $hb){ ?>
    <a class="chip" href="<?php echo e($base_url); ?>index.php?products&amp;brand_id=<?php echo (int)$hb['brand_id']; ?>"><?php echo e($hb['brand_name']); ?> <span class="chip__count"><?php echo (int)$hb['n']; ?></span></a>
    <?php } ?>
  </div>
</section>

<section class="section" id="new" aria-labelledby="new_title">
  <div class="section-head">
    <h2 id="new_title">New arrivals</h2>
    <a href="<?php echo e($base_url); ?>products">View all <?php echo icon('arrow-right'); ?></a>
  </div>
  <?php if($home_new){ ?>
  <div class="product-grid product-grid--3">
    <?php foreach($home_new as $card){ include __DIR__ . '/product_card.php'; } ?>
  </div>
  <?php } else { ?>
  <div class="empty"><h2>No products yet</h2><p>New shoes will show up here as soon as they are added.</p></div>
  <?php } ?>
</section>

<?php if($home_best){ ?>
<section class="section" aria-labelledby="best_title">
  <div class="section-head"><h2 id="best_title">Best sellers</h2><p class="muted" style="margin:0">Most ordered by our customers</p></div>
  <div class="product-grid product-grid--3">
    <?php foreach($home_best as $card){ include __DIR__ . '/product_card.php'; } ?>
  </div>
</section>
<?php } ?>

<section class="section perks" aria-label="Why shop with us">
  <div class="perk"><?php echo icon('truck'); ?><div><h3>Ships from Jakarta</h3><p>Orders are packed and handed to the courier after your transfer is confirmed.</p></div></div>
  <div class="perk"><?php echo icon('bank'); ?><div><h3>Simple bank transfer</h3><p>Pay to our BCA or Mandiri account. No card details needed.</p></div></div>
  <div class="perk"><?php echo icon('shield'); ?><div><h3>Real people</h3><p>Questions about sizing or an order? Our team will call you back.</p></div></div>
</section>
