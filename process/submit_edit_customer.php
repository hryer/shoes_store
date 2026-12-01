<?php
	//submit edit customer
	include "../config/config.php";
	include "../classes/database.php";

	shoes_session_start();

	if($_SERVER["REQUEST_METHOD"] !== "POST" || empty($_SESSION['customer_id'])){
		shoes_redirect("index.php?nologin");
	}

	$customer_id = (int)$_SESSION['customer_id'];
	$in = function($key){ return trim((string)($_POST[$key] ?? "")); };

	$name 		= $in("fullname");
	$email 		= $in("email");
	$phone 		= $in("phone");
	$gender 	= strcasecmp($in("sex"), "Female") == 0 ? "Female" : "Male";
	$address 	= $in("address");
	$post_code 	= $in("post_code");
	$country 	= $in("country");
	$province 	= $in("province");
	$city 		= $in("city");
	$username 	= $in("username");
	$password 	= (string)($_POST["password"] ?? "");
	$cpassword	= (string)($_POST["cpassword"] ?? "");

	$flag = 0;

	if($name === "" || $email === "" || $phone === "" || $address === "" || $post_code === "" || $country === "" || $province === "" || $city === "" || $username === "")
	{
		$flag = 1 ;
	}
	if(!ctype_digit($post_code) || !ctype_digit($phone) || strlen($phone) > 18 || strlen($post_code) > 9)
	{
		$flag = 1;
	}
	if($password !== $cpassword)
	{
		$flag = 1;
	}

	$db = new database(true);
	$current = $db->db_getonerow("SELECT username FROM ms_customer WHERE customer_id=?", array($customer_id));
	if($current == NULL){
		shoes_redirect("index.php?nologin");
	}

	// the shared demo account keeps its credentials
	if(shoes_is_demo_customer($current["username"])){
		$username = $current["username"];
		$password = "";
	}

	// username must stay unique
	if($db->db_getonerow("SELECT customer_id FROM ms_customer WHERE username=? AND customer_id<>?", array($username, $customer_id)) != NULL){
		$flag = 1;
	}

	if($flag == 0)
	{
		$data = array(
			"customer_name" => $name,
			"customer_email" => $email,
			"phone_no" => $phone,
			"gender" => $gender,
			"customer_address" => $address,
			"post_code" => (int)$post_code,
			"country" => mb_substr($country, 0, 20),
			"city" => $city,
			"province" => $province,
			"username" => $username,
		);
		if($password !== "")
		{
			$data["password"] = password_hash($password, PASSWORD_DEFAULT);
		}

		$db->db_update("ms_customer", $data, "customer_id=?", array($customer_id));
		$_SESSION["customer_name"] = $name;
		shoes_redirect("index.php?customer_detail&sucessed");
	}
	else
	{
		shoes_redirect("index.php?customer_detail&error");
	}
