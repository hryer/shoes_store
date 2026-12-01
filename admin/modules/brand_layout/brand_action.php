<?php
	// POST handler for the Brands page (included by admin.php before any output)
	$brand_db = new database(true);
	$brand_action = $_POST["action"] ?? "";
	$brand_id = (int)($_POST["brand_id"] ?? 0);
	$brand_name = trim((string)($_POST["brand_name"] ?? ""));
	$brand_desc = trim((string)($_POST["brand_desc"] ?? ""));
	$brand_msg = "error";

	if($brand_action == "add" && $brand_name !== ""){
		if($brand_db->db_insert("ms_brand", array("brand_name"=>mb_substr($brand_name,0,255), "brand_desc"=>$brand_desc))){
			$brand_msg = "added";
		}
	}else if($brand_action == "edit" && $brand_id > 0 && $brand_name !== ""){
		if($brand_db->db_update("ms_brand", array("brand_name"=>mb_substr($brand_name,0,255), "brand_desc"=>$brand_desc), "brand_id=?", array($brand_id))){
			$brand_msg = "updated";
		}
	}else if($brand_action == "delete" && $brand_id > 0){
		$used = $brand_db->db_getonerow("SELECT COUNT(*) AS n FROM ms_shoes WHERE brand_id=?", array($brand_id));
		if($used != NULL && (int)$used["n"] > 0){
			$brand_msg = "inuse";
		}else if($brand_db->db_execute("DELETE FROM ms_brand WHERE brand_id=?", array($brand_id))){
			$brand_msg = "deleted";
		}
	}

	header("Location: admin.php?p=brand&msg=" . $brand_msg);
	exit;
