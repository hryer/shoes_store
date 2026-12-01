<?php
    include("../config/config.php");
    include("../classes/database.php");
    include("../classes/order.php");

    shoes_session_start();

    if($_SERVER["REQUEST_METHOD"] !== "POST" || empty($_SESSION["customer_id"])){
        shoes_redirect("index.php?nologin");
    }

    $fields = array();
    foreach(array("address","city","country","email","phone") as $f){
        $fields[$f] = mb_substr(trim((string)($_POST[$f] ?? "")), 0, 100);
    }
    if(in_array("", $fields, true) || empty($_SESSION["cart"])){
        shoes_redirect("index.php?checkout");
    }

    $orderobj = new order(true);
    $order_id = $orderobj->saveorder((int)$_SESSION["customer_id"],$fields["address"],$fields["city"],$fields["country"],$fields["email"],mb_substr($fields["phone"],0,15));
    if(!$order_id){
        shoes_redirect("index.php?checkout");
    }

    // original behaviour: the order closes the shopping session
    unset($_SESSION["cart"]);
    unset($_SESSION["customer_id"]);
    unset($_SESSION["customer_name"]);

    session_destroy();

    shoes_redirect("index.php?ordersuccess");
