<?php
	// Upload a product image (admin only). Only real images are accepted and
	// they are stored under a generated name with an image extension.
	include("../config/config.php");
	include("../classes/utility.php");
	include("../classes/database.php");

	shoes_require_admin();
	header("Content-Type: application/json; charset=utf-8");

	function upload_fail($msg){
		echo json_encode(array("ok"=>false, "error"=>$msg));
		exit;
	}

	$shoes_id = (int)($_POST["shoes_id"] ?? 0);
	$db = new database(true);
	if($shoes_id <= 0 || $db->db_getonerow("SELECT shoes_id FROM ms_shoes WHERE shoes_id=?", array($shoes_id)) == NULL){
		upload_fail("Unknown product, save the product first.");
	}

	$file = $_FILES["shoes_image"] ?? null;
	if(!$file || !is_array($file) || ($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK){
		upload_fail("No file received (max 2 MB).");
	}
	if($file["size"] > 2 * 1024 * 1024){
		upload_fail("The image is larger than 2 MB.");
	}

	$allowed = array(IMAGETYPE_JPEG=>"jpeg", IMAGETYPE_PNG=>"png", IMAGETYPE_GIF=>"gif", IMAGETYPE_WEBP=>"webp");
	$info = @getimagesize($file["tmp_name"]);
	if($info === false || !isset($allowed[$info[2]])){
		upload_fail("Only JPG, PNG, GIF or WEBP images are allowed.");
	}

	$name = "upload-" . $shoes_id . "-" . date("YmdHis") . "-" . bin2hex(random_bytes(4)) . "." . $allowed[$info[2]];
	if(!is_dir($display_image_dir) || !is_writable($display_image_dir)){
		error_log("shoes_store: upload dir not writable: " . $display_image_dir);
		upload_fail("Uploads are not available right now.");
	}
	if(!move_uploaded_file($file["tmp_name"], $display_image_dir . $name)){
		upload_fail("Could not store the image.");
	}
	@chmod($display_image_dir . $name, 0644);

	// the newest maskot image is the one shown as the main product image
	$db->db_insert("ms_shoes_image", array(
		"shoes_id"=>$shoes_id,
		"image_name"=>$name,
		"image_size"=>(int)$file["size"],
		"image_type"=>$info["mime"],
		"maskot"=>1,
		"ip_address"=>"",
		"datetime"=>date("Y-m-d H:i:s"),
	));

	echo json_encode(array("ok"=>true, "image"=>shoes_image_url($name)));
