<?php
	// Returns the cart region HTML (see layout/cart_region.php).
	include("../config/config.php");
	include("../classes/database.php");
	include("../classes/shoes.php");

	shoes_session_start();
	header("Content-Type: text/html; charset=utf-8");
	include("../layout/cart_region.php");
