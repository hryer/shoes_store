<?php
	include("../config/config.php");
	include("../classes/utility.php");
	include("../classes/database.php");

	shoes_require_admin();

	$shoes_id = (int)($_POST["shoes_id"] ?? 0);
	$shoes_name = trim((string)($_POST["shoes_name"] ?? ""));
	$brand_id = (int)($_POST["brand_id"] ?? 0);
	$price = (int)($_POST["price"] ?? 0);
	$stock = (int)($_POST["stock"] ?? 0);
	$description = trim((string)($_POST["description"] ?? ""));

	if($shoes_id <= 0 || $shoes_name === "" || $brand_id <= 0 || $price < 0 || $stock < 0){
		echo "Update Data Failed: please fill all fields";
		exit;
	}

	$data = array("shoes_name"=>mb_substr($shoes_name,0,255),
					"brand_id"=>$brand_id,
					"price"=>$price,
					"stock"=>$stock,
					"description"=>$description);

	$db_obj = new database(true);
	$result = $db_obj->db_update("ms_shoes",$data,"shoes_id=?",array($shoes_id));

	echo $result ? "Update Data success" : "Update Data Failed";
