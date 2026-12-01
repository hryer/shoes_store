<?php 
	include("../config/config.php");
	include("../classes/shoppingcart.php");

	shoes_session_start();

	if(isset($_POST["shoes_id"])){
		// print_r($_POST["shoes_id"]);
		// echo $_POST["shoes_id"];
		
		$cart = new shoppingcart();
		$cart->removecart($_POST["shoes_id"]);
		echo $cart->gettotalqty();
	}
