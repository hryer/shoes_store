<?php 
	include("../config/config.php");
	include("../classes/shoppingcart.php");

	shoes_session_start();

	if(isset($_POST["shoes_id"]) && isset($_POST["qty"])){

		$cart = new shoppingcart();
		$cart->editcart($_POST["shoes_id"],$_POST["qty"]);
		echo $cart->gettotalqty();
	}
