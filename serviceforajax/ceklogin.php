<?php
	include("../config/config.php");
	include("../classes/database.php");

	shoes_session_start();

	if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["username"]) && isset($_POST["password"])){
		$db = new database(true);
		$username = trim((string)$_POST["username"]);
		$password = (string)$_POST["password"];

		if(($_POST["level"] ?? "user") == "user"){
			$row = $db->db_getonerow("SELECT customer_id, customer_name, password FROM ms_customer WHERE username=? LIMIT 1", array($username));
			if($row != NULL && shoes_password_ok($password, $row["password"])){
				session_regenerate_id(true);
				$_SESSION["customer_name"]=$row["customer_name"];
				$_SESSION["customer_id"]=(int)$row["customer_id"];
				echo $row["customer_name"];
				exit;
			}
		}
		else{
			$row = $db->db_getonerow("SELECT admin_id, admin_name, password_admin FROM ms_user_admin WHERE username_admin=? LIMIT 1", array($username));
			if($row != NULL && $row["admin_name"] !== "" && shoes_password_ok($password, $row["password_admin"])){
				session_regenerate_id(true);
				$_SESSION["admin"]=$row["admin_name"];
				$_SESSION["admin_id"]=(int)$row["admin_id"];
				echo "1";
				exit;
			}
		}
		echo "failed";
	}
