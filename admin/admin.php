<?php
include("../config/config.php");
include("../classes/utility.php");
include("../classes/database.php");
include("../classes/shoes.php");
include("../classes/brand.php");

shoes_session_start();
if(empty($_SESSION["admin"])){
  header("Location: index.php");
  exit;
}

// only known modules can be included: key => [title, icon, nav group]
$admin_pages = array(
  "product" => array("Products", "box", "Catalog"),
  "brand" => array("Brands", "tag", "Catalog"),
  "order" => array("Orders", "receipt", "Sales"),
  "customer" => array("Customers", "users", "Sales"),
  "user_admin" => array("Admins", "shield", "Team"),
  "user_group" => array("Admin groups", "lock", "Team"),
);
$admin_p = $_GET["p"] ?? "product";
if(!isset($admin_pages[$admin_p])){
  $admin_p = "product";
}

// form posts (handled before any output so they can redirect)
if($_SERVER["REQUEST_METHOD"] === "POST" && $admin_p === "brand"){
  include($adminlayoutmodule_url . "brand_layout/brand_action.php");
}

$admin_name = (string)$_SESSION["admin"];
$admin_initial = strtoupper(mb_substr(trim($admin_name), 0, 1)) ?: "A";
$admin_groups = array();
foreach($admin_pages as $key => $info){ $admin_groups[$info[2]][$key] = $info; }

ob_start();
include($adminlayoutmodule_url . $admin_p . "_layout/" . $admin_p . "_content.php");
$admin_body = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($admin_pages[$admin_p][0]); ?> · Admin · Kuy Shoes Store</title>
  <link rel="icon" href="<?php echo e($base_url); ?>images/1386061917_96324.ico" type="image/x-icon">
  <link rel="preload" href="<?php echo e($base_url); ?>assets/fonts/archivo-latin-var.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?php echo e(shoes_asset('assets/css/app.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(shoes_asset('assets/css/admin.css')); ?>">
</head>
<body class="admin-body" data-base="<?php echo e($base_url); ?>">
  <a class="skip-link" href="#main">Skip to content</a>
  <div class="progress" id="progress" aria-hidden="true"></div>
  <div class="admin-shell">
    <aside class="admin-side">
      <div class="admin-side__top">
        <a class="logo" href="admin.php"><span class="logo__mark" aria-hidden="true">KUY</span><span class="logo__text">Admin</span></a>
        <div class="admin-side__mobile">
          <a class="btn btn--ghost btn--icon" href="<?php echo e($base_url); ?>" target="_blank" rel="noopener"><?php echo icon('store'); ?><span class="sr-only">View store (opens in a new tab)</span></a>
          <a class="btn btn--ghost btn--icon" href="config/logout_process.php"><?php echo icon('logout'); ?><span class="sr-only">Log out</span></a>
        </div>
      </div>
      <nav class="admin-nav" aria-label="Admin">
        <?php foreach($admin_groups as $group => $items){ ?>
        <div>
          <h2><?php echo e($group); ?></h2>
          <ul>
            <?php foreach($items as $key => $info){ ?>
            <li><a href="admin.php?p=<?php echo e($key); ?>"<?php if($key === $admin_p){ echo ' aria-current="page"'; } ?>><?php echo icon($info[1]); ?> <?php echo e($info[0]); ?></a></li>
            <?php } ?>
          </ul>
        </div>
        <?php } ?>
      </nav>
      <div class="admin-side__foot">
        <div class="admin-user">
          <span class="avatar" aria-hidden="true"><?php echo e($admin_initial); ?></span>
          <div><strong id="activeuser"><?php echo e($admin_name); ?></strong><span>Administrator</span></div>
        </div>
        <div class="admin-side__links">
          <a href="<?php echo e($base_url); ?>" target="_blank" rel="noopener"><?php echo icon('store'); ?> View store</a>
          <a href="config/logout_process.php"><?php echo icon('logout'); ?> Log out</a>
        </div>
      </div>
    </aside>
    <main class="admin-main" id="main" tabindex="-1">
      <?php echo $admin_body; ?>
    </main>
  </div>
  <div class="toast-region" id="toasts" role="status" aria-live="polite"></div>
  <script src="<?php echo e(shoes_asset('assets/js/admin.js')); ?>" defer></script>
</body>
</html>
