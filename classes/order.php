<?php
	class order extends database {

		function __construct($root=false){
			parent::__construct($root);

		}

		// Saves the cart in $_SESSION["cart"] as an order. Prices and the total are
		// taken from the database, never from the client. Returns the order id or 0.
		function saveorder($customer_id=0,$address="",$city="",$country="",$email="",$phone=""){
			if(empty($_SESSION["cart"]) || $customer_id<=0){
				return 0;
			}

			$lines = array();
			$total_price = 0;
			foreach($_SESSION["cart"] as $item){
				$shoesrow = parent::db_getonerow("SELECT price FROM ms_shoes WHERE shoes_id=?", array((int)$item["shoes_id"]));
				if($shoesrow == NULL){
					continue;
				}
				$qty = max(1, (int)$item["qty"]);
				$subtotal = (int)$shoesrow["price"] * $qty;
				$total_price += $subtotal;
				$lines[] = array("shoes_id"=>(int)$item["shoes_id"], "qty"=>$qty, "price"=>(int)$shoesrow["price"], "subtotal"=>$subtotal);
			}
			if(!$lines){
				return 0;
			}

			$data = array("customer_id"=>(int)$customer_id,
				"address"=>$address,
				"country"=>$country,
				"city"=>$city,
				"email"=>$email,
				"phone"=>$phone,
				"total_price"=> $total_price,
				"order_date"=>date("Y-m-d H:i:s")
			);

			$order_id = parent::db_insert("tr_order",$data);
			if(!$order_id){
				return 0;
			}

			foreach($lines as $line){
				$datadetail = array("order_id"=>$order_id,
					"shoes_id"=>$line["shoes_id"],
					"jumlah_barang"=>$line["qty"],
					"harga"=>$line["price"],
					"jumlah_harga"=>$line["subtotal"]);

				parent::db_insert("tr_order_detail",$datadetail);
			}
			return $order_id;
		}
	}
