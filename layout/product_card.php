<?php
/* One product card. Expects $card: row from shoes::catalog(). */
$card_url = $base_url . 'productsdetail/' . (int)$card['shoes_id'];
?>
<article class="product-card">
  <a class="product-card__media" href="<?php echo e($card_url); ?>" tabindex="-1" aria-hidden="true">
    <img src="<?php echo e(shoes_image_url($card['image_name'] ?? '')); ?>" alt="" width="400" height="300" loading="lazy">
  </a>
  <div class="product-card__body">
    <?php if(!empty($card['brand_name'])){ ?><p class="eyebrow"><?php echo e($card['brand_name']); ?></p><?php } ?>
    <h3 class="product-card__title"><a href="<?php echo e($card_url); ?>"><?php echo e(trim($card['shoes_name'])); ?></a></h3>
    <div class="product-card__foot">
      <p class="price"><?php echo e(shoes_price($card['price'])); ?></p>
      <button type="button" class="btn btn--dark btn--sm addtocart" data-shoes-id="<?php echo (int)$card['shoes_id']; ?>" data-name="<?php echo e(trim($card['shoes_name'])); ?>">
        <?php echo icon('bag'); ?> Add<span class="sr-only"> <?php echo e(trim($card['shoes_name'])); ?> to cart</span>
      </button>
    </div>
  </div>
</article>
