<?php 
	include("../config/config.php");
	include("../classes/shoppingcart.php");
	include("../classes/database.php");

	shoes_session_start();

	if(isset($_POST["shoes_id"]) && isset($_POST["qty"])){
		//echo $_POST["qty"];
		//cho $_POST["shoes_id"];
		//die;
		$cart = new shoppingcart();
		$db = new database(true);
		if($db->db_getonerow("SELECT shoes_id FROM ms_shoes WHERE shoes_id=?", array((int)$_POST["shoes_id"])) != NULL){
			$cart->addtocart($_POST["shoes_id"],$_POST["qty"]);
		}
		//die;
		
		echo $cart->gettotalqty();
		//die;
	}
