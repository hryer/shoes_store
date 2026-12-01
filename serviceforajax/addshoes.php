<?php
	include("../config/config.php");
	include("../classes/utility.php");
	include("../classes/database.php");

	shoes_require_admin();

	$shoes_name = trim((string)($_POST["shoes_name"] ?? ""));
	$brand_id = (int)($_POST["brand_id"] ?? 0);
	$price = (int)($_POST["price"] ?? 0);
	$stock = (int)($_POST["stock"] ?? 0);
	$description = trim((string)($_POST["description"] ?? ""));

	if($shoes_name === "" || $brand_id <= 0 || $price < 0 || $stock < 0){
		echo "Add Data Failed: please fill all fields";
		exit;
	}

	$db_obj = new database(true);
	$data = array("shoes_name"=>mb_substr($shoes_name,0,255),
				  "brand_id"=>$brand_id,
				  "price"=>$price,
				  "stock"=>$stock,
				  "description"=>$description,
				  "size"=>"",
				  "best_seller_flag"=>0,
				  "publish"=>1,
				  "create_date"=>date("Y-m-d H:i:s"));

	$result = $db_obj->db_insert("ms_shoes",$data);

	if($result>0){
		echo "Add Data success";
	}else{
		echo "Add Data Failed";
	}
