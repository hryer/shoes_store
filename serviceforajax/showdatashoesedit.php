<?php
	include("../config/config.php");
	include("../classes/utility.php");
	include("../classes/database.php");
	include("../classes/shoes.php");

	shoes_require_admin();

	$shoes_obj = new shoes((int)($_REQUEST["shoes_id"] ?? 0),true);
	header("Content-Type: application/json; charset=utf-8");
	$maskot = $shoes_obj->maskot_image($shoes_obj->shoes_id());
	echo json_encode(array(
		"shoes_name" => $shoes_obj->shoes_name(),
		"shoes_id" => (string)$shoes_obj->shoes_id(),
		"brand_id" => (string)$shoes_obj->brand_id(),
		"price" => (string)$shoes_obj->price(),
		"stock" => (string)$shoes_obj->stock(),
		"description" => $shoes_obj->description(),
		"image" => $maskot !== "" ? shoes_image_url($maskot) : "",
	));
