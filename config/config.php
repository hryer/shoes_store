<?php
/*
 * Global configuration / bootstrap. Included by every entry point.
 * Everything environment specific comes from env vars:
 *   BASE_PATH  public path prefix, e.g. /demo/shoes_store (empty when served at /)
 *   DB_HOST DB_PORT DB_NAME DB_USER DB_PASSWORD  (see classes/database.php)
 */

$base_path = rtrim((string) getenv('BASE_PATH'), '/');
$base_url = $base_path . '/';

$adminlayoutmodule_url = __DIR__ . '/../admin/modules/';

$display_image_url = $base_url . 'asset/product_display/';
$display_image_dir = __DIR__ . '/../asset/product_display/';
$no_image_url = $base_url . 'images/no_product_image.jpg';

if (!function_exists('e')) {

	/** HTML-escape a value for output. */
	function e($value)
	{
		return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
	}

	function shoes_is_https()
	{
		if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
			return true;
		}
		return isset($_SERVER['HTTP_X_FORWARDED_PROTO'])
			&& strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https';
	}

	/** Start the session with a cookie scoped to the app's public path. */
	function shoes_session_start()
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_name('SHOESSTORESESSID');
			session_set_cookie_params(array(
				'path' => $GLOBALS['base_url'] ?? '/',
				'httponly' => true,
				'samesite' => 'Lax',
				'secure' => shoes_is_https(),
			));
			session_start();
		}
	}

	/** Redirect to a path relative to the app root and stop. */
	function shoes_redirect($path = '')
	{
		header('Location: ' . $GLOBALS['base_url'] . ltrim($path, '/'));
		exit;
	}

	function shoes_is_admin()
	{
		return !empty($_SESSION['admin']);
	}

	/** Guard for admin-only AJAX endpoints. */
	function shoes_require_admin()
	{
		shoes_session_start();
		if (!shoes_is_admin()) {
			http_response_code(403);
			exit('forbidden');
		}
	}

	/** Check a password against a stored hash (bcrypt, or legacy md5). */
	function shoes_password_ok($password, $stored)
	{
		$stored = (string) $stored;
		if ($stored === '' || $password === '') {
			return false;
		}
		if (strncmp($stored, '$2y$', 4) === 0) {
			return password_verify($password, $stored);
		}
		return hash_equals($stored, md5($password));
	}

	/** URL of a product image, falling back to the placeholder. */
	function shoes_image_url($image_name, $small = false)
	{
		global $display_image_url, $display_image_dir, $no_image_url;
		$image_name = basename((string) $image_name);
		if ($image_name === '' || !is_file($display_image_dir . $image_name)) {
			return $no_image_url;
		}
		if ($small) {
			$info = pathinfo($image_name);
			$thumb = $info['filename'] . '_small.' . ($info['extension'] ?? '');
			if (is_file($display_image_dir . $thumb)) {
				return $display_image_url . rawurlencode($thumb);
			}
		}
		return $display_image_url . rawurlencode($image_name);
	}

	/** Demo accounts (see database/fr_shoesstoredb.sql). */
	function shoes_is_demo_customer($username)
	{
		return strtolower((string) $username) === 'demo';
	}
}
