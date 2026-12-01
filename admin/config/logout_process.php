<?php
	include("../../config/config.php");

	shoes_session_start();
	unset($_SESSION["admin"]);
	unset($_SESSION["admin_id"]);

	header("Location: ../index.php");
	exit;
