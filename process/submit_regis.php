<?php
	include "../config/config.php";
	include "../classes/database.php";

	if($_SERVER["REQUEST_METHOD"] !== "POST"){
		shoes_redirect("index.php?regis");
	}

	$in = function($key){ return trim((string)($_POST[$key] ?? "")); };

	$customer_name 	= $in("customer_name");
	$customer_email = $in("customer_email");
	$phone_no = $in("phone_no");
	$gender = strcasecmp($in("gender"), "Female") == 0 ? "Female" : "Male";
	$customer_address = $in("customer_address");
	$post_code = $in("post_code");
	$country = $in("country");
	$province = $in("province");
	$city = $in("city");
	$username = $in("username");
	$password = (string)($_POST["password"] ?? "");
	$cpassword = (string)($_POST["cpassword"] ?? "");

	$valid = $customer_name !== "" && filter_var($customer_email, FILTER_VALIDATE_EMAIL)
		&& ctype_digit($phone_no) && strlen($phone_no) <= 18
		&& ctype_digit($post_code) && strlen($post_code) <= 9
		&& $customer_address !== "" && $country !== "" && $province !== "" && $city !== ""
		&& $username !== "" && strlen($username) <= 50
		&& $password !== "" && $password === $cpassword
		&& isset($_POST["term"]);

	$db = new database(true);

	if($valid && $db->db_getonerow("SELECT customer_id FROM ms_customer WHERE username=?", array($username)) != NULL){
		$valid = false;
	}

	if(!$valid){
		shoes_redirect("index.php?regis_error");
	}

	$data=array("customer_name" => $customer_name,
				"customer_email" => $customer_email,
				"phone_no" => $phone_no,
				"gender" => $gender,
				"customer_address" => $customer_address,
				"post_code" => (int)$post_code,
				"country" => mb_substr($country, 0, 20),
				"province" => $province,
				"city" => $city,
				"username" => $username,
				"password" => password_hash($password, PASSWORD_DEFAULT),
				"bank_account" => "",
				"create_date" => date("Y-m-d H:i:s"));

	$result=$db->db_insert("ms_customer",$data);

	if($result){
		shoes_redirect("index.php?regis_success");
	}else{
		shoes_redirect("index.php?regis_error");
	}
