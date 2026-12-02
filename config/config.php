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

	/** Price in rupiah, e.g. "Rp 419.000". */
	function shoes_price($amount)
	{
		return 'Rp ' . number_format((float) $amount, 0, ',', '.');
	}

	/** URL of a static asset with a cache-busting version. */
	function shoes_asset($path)
	{
		$file = __DIR__ . '/../' . $path;
		$v = is_file($file) ? substr((string) filemtime($file), -6) : '1';
		return $GLOBALS['base_url'] . $path . '?v=' . $v;
	}

	/** Inline SVG icon (stroke icons, 24x24 grid). Decorative unless a label is given. */
	function icon($name, $label = '')
	{
		static $paths = array(
			'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
			'bag' => '<path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
			'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
			'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
			'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
			'check' => '<path d="m5 12 5 5 9-10"/>',
			'alert' => '<path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9 2.4 18a2 2 0 0 0 1.7 3h15.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>',
			'lock' => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
			'truck' => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
			'bank' => '<path d="M3 10 12 4l9 6M5 10v8M9 10v8M15 10v8M19 10v8M3 20h18"/>',
			'refresh' => '<path d="M20 11a8 8 0 1 0-2.3 5.7M20 4v7h-7"/>',
			'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
			'arrow-left' => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
			'trash' => '<path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
			'edit' => '<path d="M4 20h4L19 9l-4-4L4 16v4Z"/><path d="m13 7 4 4"/>',
			'plus' => '<path d="M12 5v14M5 12h14"/>',
			'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
			'logout' => '<path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10"/>',
			'store' => '<path d="M4 9 5 4h14l1 5M4 9v11h16V9M4 9h16M9 20v-6h6v6"/>',
			'box' => '<path d="M3 7l9-4 9 4v10l-9 4-9-4V7Z"/><path d="m3 7 9 4 9-4M12 11v10"/>',
			'tag' => '<path d="M3 12V4h8l10 10-8 8L3 12Z"/><circle cx="7.5" cy="8.5" r="1.5"/>',
			'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2 20a7 7 0 0 1 14 0M16 4.5a3.5 3.5 0 0 1 0 7M18 13.5a6 6 0 0 1 4 6.5"/>',
			'receipt' => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/><path d="M9 8h6M9 12h6"/>',
			'shield' => '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6l-8-3Z"/>',
			'map' => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
			'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
			'phone' => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2Z"/>',
			'image' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-9 9"/>',
			'upload' => '<path d="M12 16V4M7 9l5-5 5 5M4 20h16"/>',
		);
		$attr = $label === ''
			? 'aria-hidden="true" focusable="false"'
			: 'role="img" aria-label="' . e($label) . '"';
		return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" ' . $attr . '>'
			. ($paths[$name] ?? '') . '</svg>';
	}
}
