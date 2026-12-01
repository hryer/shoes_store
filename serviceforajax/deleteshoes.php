<?php
	include("../config/config.php");
	include("../classes/utility.php");
	include("../classes/database.php");

	shoes_require_admin();

	$shoes_id = (int)($_POST["shoes_id"] ?? 0);
	$db_obj = new database(true);
	$result = false;
	if($shoes_id > 0){
		// uploaded image files stay on disk until the nightly demo reset
		$db_obj->db_execute("DELETE FROM ms_shoes_image WHERE shoes_id=?", array($shoes_id));
		$result = $db_obj->db_execute("DELETE FROM ms_shoes WHERE shoes_id=?", array($shoes_id));
	}

	echo $result ? "1" : "0";
