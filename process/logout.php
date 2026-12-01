<?php
	// ini adalah logout
	include("../config/config.php");

	shoes_session_start();

	//menghapus sesion
	unset($_SESSION['username']);
	unset($_SESSION['customer_id']);
	unset($_SESSION['customer_name']);

	//kembali ke index.php
	shoes_redirect("index.php");
