<?php 
	include("../config/config.php");
	include("../classes/shoppingcart.php");

	shoes_session_start();

	$cart = new shoppingcart();
	$cart->clearcart();
	echo $cart->gettotalqty();
