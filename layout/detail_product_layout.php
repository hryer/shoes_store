<?php
$pd_id = (string)($_GET["shoes_id"] ?? "");
$pd = ($pd_id !== "" && ctype_digit($pd_id)) ? new shoes((int)$pd_id) : null;

if(!$pd || $pd->shoes_id() == 0){
  http_response_code(404);
  $page_title = "Product not found";
?>
<div class="empty result">
  <span class="empty__icon"><?php echo icon('search'); ?></span>
  <h1 style="font-size:var(--step-3)">Product not found</h1>
  <p>This product may have been removed or the link is wrong.</p>
  <div class="form-actions"><a class="btn btn--dark" href="<?php echo e($base_url); ?>products">Browse all shoes</a></div>
</div>
<?php
  return;
}

$page_title = trim($pd->shoes_name());
$pd_main = $pd->maskot_image($pd->shoes_id());
$pd_images = array();
if($pd_main !== ""){ $pd_images[] = $pd_main; }
foreach($pd->get_image($pd->shoes_id()) as $img){ $pd_images[] = $img["image_name"]; }
$pd_stock = (int)$pd->stock();
$pd_related = $pd->catalog(array("brand_id" => $pd->brand_id(), "exclude_id" => $pd->shoes_id(), "order" => "newest", "limit" => 4));
$pd_main_url = shoes_image_url($pd_main);
?>
<nav class="breadcrumbs" aria-label="Breadcrumb">
  <ol>
    <li><a href="<?php echo e($base_url); ?>">Home</a></li>
    <li><a href="<?php echo e($base_url); ?>products">Shop</a></li>
    <li><a href="<?php echo e($base_url); ?>index.php?products&amp;brand_id=<?php echo (int)$pd->brand_id(); ?>"><?php echo e($pd->brand_name()); ?></a></li>
    <li aria-current="page"><?php echo e($page_title); ?></li>
  </ol>
</nav>

<div class="pdp">
  <div class="gallery">
    <button type="button" class="gallery__main" data-zoom aria-label="Enlarge image of <?php echo e($page_title); ?>">
      <img id="gallery_main" src="<?php echo e($pd_main_url); ?>" alt="<?php echo e($page_title); ?>" width="800" height="600">
    </button>
    <?php if(count($pd_images) > 1){ ?>
    <ul class="gallery__thumbs" aria-label="More images">
      <?php foreach($pd_images as $i => $img){ ?>
      <li><button type="button" data-full="<?php echo e(shoes_image_url($img)); ?>" aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>" aria-label="Show image <?php echo $i + 1; ?> of <?php echo count($pd_images); ?>">
        <img src="<?php echo e(shoes_image_url($img, true)); ?>" alt="" width="76" height="76" loading="lazy">
      </button></li>
      <?php } ?>
    </ul>
    <?php } ?>
  </div>

  <div class="pdp__info">
    <p class="eyebrow"><?php echo e($pd->brand_name()); ?></p>
    <h1><?php echo e($page_title); ?></h1>
    <p class="price price--lg"><?php echo e(shoes_price($pd->price())); ?></p>
    <div class="pdp__meta">
      <?php if($pd_stock <= 0){ ?><span class="badge badge--danger">Out of stock</span>
      <?php } elseif($pd_stock < 20){ ?><span class="badge badge--warning">Only <?php echo $pd_stock; ?> left</span>
      <?php } else { ?><span class="badge badge--success"><?php echo icon('check'); ?> In stock</span><?php } ?>
    </div>

    <div class="pdp__buy">
      <div class="pdp__buy-row">
        <div class="field">
          <label for="qty">Quantity</label>
          <div class="qty">
            <button type="button" id="minus" aria-label="Decrease quantity">&minus;</button>
            <input type="number" name="qty" id="qty" value="1" min="1" max="999" inputmode="numeric">
            <button type="button" id="plus" aria-label="Increase quantity">+</button>
          </div>
        </div>
        <button type="button" class="btn btn--primary btn--lg addtocart" data-shoes-id="<?php echo (int)$pd->shoes_id(); ?>" data-name="<?php echo e($page_title); ?>" data-qty-input="qty"<?php if($pd_stock <= 0){ echo ' disabled'; } ?>>
          <?php echo icon('bag'); ?> Add to cart
        </button>
      </div>
      <p class="hint" style="margin:0"><?php echo icon('bank'); ?> Pay by bank transfer at checkout &middot; ships from Jakarta</p>
    </div>

    <h2 style="font-size:var(--step-1)">Details</h2>
    <dl class="spec">
      <dt>Brand</dt><dd><?php echo e($pd->brand_name()); ?></dd>
      <dt>Availability</dt><dd><?php echo $pd_stock; ?> pairs</dd>
    </dl>
    <?php if(trim($pd->description()) !== ""){ ?>
    <h2 style="font-size:var(--step-1); margin-top:var(--space-5)">Description</h2>
    <div class="description"><p><?php echo nl2br(e(trim($pd->description()))); ?></p></div>
    <?php } ?>
  </div>
</div>

<?php if($pd_related){ ?>
<section class="section" aria-labelledby="related_title">
  <div class="section-head">
    <h2 id="related_title">More from <?php echo e($pd->brand_name()); ?></h2>
    <a href="<?php echo e($base_url); ?>index.php?products&amp;brand_id=<?php echo (int)$pd->brand_id(); ?>">View all <?php echo icon('arrow-right'); ?></a>
  </div>
  <div class="product-grid">
    <?php foreach($pd_related as $card){ include __DIR__ . '/product_card.php'; } ?>
  </div>
</section>
<?php } ?>

<dialog class="lightbox" id="lightbox" aria-label="Product image">
  <div class="lightbox__inner">
    <form method="dialog"><button class="btn btn--icon lightbox__close" aria-label="Close"><?php echo icon('close'); ?></button></form>
    <img id="lightbox_img" src="<?php echo e($pd_main_url); ?>" alt="<?php echo e($page_title); ?>">
    <p class="lightbox__caption"><?php echo e($page_title); ?></p>
  </div>
</dialog>
