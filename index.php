<?php
include "config/config.php";
include "classes/utility.php";
include "classes/database.php";
include "classes/shoes.php";
include "classes/shoppingcart.php";

shoes_session_start();

// route = first matching query key, same order as the original if/else chain
$routes = array(
	"home" => array("home_layout.php", ""),
	"products" => array("product_layout.php", "Shop"),
	"about" => array("about_layout.php", "About"),
	"regis_success" => array("regis_success_layout.php", "Welcome aboard"),
	"regis_error" => array("regis_error_layout.php", "Registration problem"),
	"faqs" => array("faqs_layout.php", "FAQs"),
	"checkout" => array("checkout_layout.php", "Checkout"),
	"ordersuccess" => array("ordersuccess_layout.php", "Order placed"),
	"nologin" => array("nologin_layout.php", "Please sign in"),
	"contact" => array("contact_layout.php", "Contact"),
	"detail" => array("detail_product_layout.php", "Product"),
	"shoppingcart" => array("shoppingcart_layout.php", "Your cart"),
	"regis" => array("regis_member_layout.php", "Create account"),
	"customer_detail" => array("detail_customer_layout.php", "My profile"),
);
$page = "home";
foreach (array_keys($routes) as $key) {
	if (isset($_GET[$key])) {
		$page = $key;
		break;
	}
}
// Apache sends unknown URLs here (ErrorDocument 404 in .htaccess)
if (($_SERVER["REDIRECT_STATUS"] ?? "") === "404") {
	http_response_code(404);
	$page = "notfound";
	$routes["notfound"] = array("notfound_layout.php", "Page not found");
}
$page_title = $routes[$page][1];

// render the page body first so layouts can set the title / status
ob_start();
include "layout/" . $routes[$page][0];
$page_body = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<base href="<?php echo e($base_url); ?>">
	<?php include "layout/head_layout.php"; ?>
</head>
<body class="page-<?php echo e($page); ?>" data-base="<?php echo e($base_url); ?>">
	<a class="skip-link" href="#main">Skip to content</a>
	<div class="progress" id="progress" aria-hidden="true"></div>
	<?php include "layout/header_layout.php"; ?>
	<main id="main" class="site-main" tabindex="-1">
		<div class="container">
			<?php echo $page_body; ?>
		</div>
	</main>
	<?php include "layout/footer_layout.php"; ?>
	<div class="toast-region" id="toasts" role="status" aria-live="polite"></div>
	<script src="<?php echo e(shoes_asset('assets/js/app.js')); ?>" defer></script>
</body>
</html>
