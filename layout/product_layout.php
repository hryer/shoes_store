<?php
$cat_shoes = new shoes();
$cat_brand_id = (int)($_GET['brand_id'] ?? 0);
$cat_search = trim((string)($_GET['s'] ?? ''));
$cat_items = $cat_shoes->catalog(array("brand_id" => $cat_brand_id, "search" => $cat_search));
$cat_brands = $cat_shoes->db_queryresult("SELECT mb.brand_id, mb.brand_name, COUNT(ms.shoes_id) AS n FROM ms_brand mb
  LEFT JOIN ms_shoes ms ON ms.brand_id = mb.brand_id GROUP BY mb.brand_id, mb.brand_name ORDER BY mb.brand_name");
$cat_brand_name = '';
foreach($cat_brands as $cb){ if((int)$cb['brand_id'] === $cat_brand_id){ $cat_brand_name = $cb['brand_name']; } }
$cat_title = $cat_brand_name !== '' ? $cat_brand_name : ($cat_search !== '' ? 'Search results' : 'All shoes');
$page_title = $cat_title;
$cat_count = count($cat_items);
?>
<nav class="breadcrumbs" aria-label="Breadcrumb">
  <ol><li><a href="<?php echo e($base_url); ?>">Home</a></li><li><a href="<?php echo e($base_url); ?>products">Shop</a></li><?php if($cat_brand_name !== ''){ ?><li aria-current="page"><?php echo e($cat_brand_name); ?></li><?php } ?></ol>
</nav>
<div class="page-head">
  <h1><?php echo e($cat_title); ?> <span class="count"><?php echo $cat_count; ?> product<?php echo $cat_count === 1 ? '' : 's'; ?></span></h1>
  <?php if($cat_search !== ''){ ?>
  <p class="result-meta">Search results for &ldquo;<?php echo e($cat_search); ?>&rdquo;<?php if($cat_brand_name !== ''){ ?> in <?php echo e($cat_brand_name); ?><?php } ?></p>
  <?php } ?>
</div>

<div class="catalog-toolbar">
  <nav class="chip-scroller" aria-label="Filter by brand">
    <a class="chip" href="<?php echo e($base_url); ?>products"<?php if($cat_brand_id === 0){ echo ' aria-current="true"'; } ?>>All</a>
    <?php foreach($cat_brands as $cb){ ?>
    <a class="chip" href="<?php echo e($base_url); ?>index.php?products&amp;brand_id=<?php echo (int)$cb['brand_id']; ?>"<?php if((int)$cb['brand_id'] === $cat_brand_id){ echo ' aria-current="true"'; } ?>><?php echo e($cb['brand_name']); ?> <span class="chip__count"><?php echo (int)$cb['n']; ?></span></a>
    <?php } ?>
  </nav>
</div>

<?php if($cat_count === 0){ ?>
<div class="empty">
  <span class="empty__icon"><?php echo icon('search'); ?></span>
  <h2>No shoes found</h2>
  <p><?php if($cat_search !== ''){ ?>Nothing matches &ldquo;<?php echo e($cat_search); ?>&rdquo;. Check the spelling or try a brand name.<?php } else { ?>This brand has no products yet. Have a look at the rest of the shop.<?php } ?></p>
  <div class="form-actions"><a class="btn btn--dark" href="<?php echo e($base_url); ?>products">Browse all shoes</a></div>
</div>
<?php } else { ?>
<div class="product-grid">
  <?php foreach($cat_items as $card){ include __DIR__ . '/product_card.php'; } ?>
</div>
<?php } ?>
