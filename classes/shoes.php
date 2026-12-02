<?php 
	class shoes extends database{
		private $_shoes_id=0;
		private $_brand_id=0;
		private $_brand_name="";
		private $_shoes_name="";
		private $_description="";
		private $_price=0;
		private $_size=0;
		private $_stock=0;
		private $_best_seller_flag=0;
		private $_publish=0;
		private $_create_date="";
		private $sql="SELECT ms.*,mb.brand_name FROM ms_shoes ms INNER JOIN ms_brand mb
						ON ms.brand_id=mb.brand_id ";

		function __construct($shoes_id="",$root=false){

			// set construct from parent
			parent::__construct($root);

			if($shoes_id!=""){
				$sqlc=$this->sql . "WHERE ms.shoes_id=?";

				// call fucntion db_getonerow() from parent
				$query=parent::db_getonerow($sqlc, array((int)$shoes_id));

				if($query != NULL){
					$this->_shoes_id 	= $query["shoes_id"];
					$this->_brand_id 	= $query["brand_id"];
					$this->_brand_name	= $query["brand_name"];
					$this->_shoes_name 	= $query["shoes_name"];
					$this->_description = $query["description"];
					$this->_price		= $query["price"];
					$this->_size		= $query["size"];
					$this->_stock		= $query["stock"];
					$this->_best_seller_flag = $query["best_seller_flag"];
					$this->_publish 	= $query["publish"];
					$this->_create_date = $query["create_date"];
				}

			}



		}

	

		function shoes_id(){
			return $this->_shoes_id;
		}

		function brand_id(){
			return $this->_brand_id;
		}

		function brand_name(){
			return $this->_brand_name;
		}

		function shoes_name(){
			return $this->_shoes_name;
		}

		function description(){
			return $this->_description;
		}

		function price(){
			return $this->_price;
		}

		function size(){
			return $this->_size;
		}

		function stock(){
			return $this->_stock;
		}

		function best_seller_flag(){
			return $this->_best_seller_flag;
		}

		function publish(){
			return $this->_publish;
		}

		function create_date(){
			return $this->_create_date;
		}

		function maskot_image($shoes_id=0){
			$result="";

			if($shoes_id>0){
				$sql = "SELECT image_name FROM ms_shoes_image WHERE maskot=1 AND shoes_id=? ORDER BY image_id DESC LIMIT 1";
				$query = parent::db_getonerow($sql, array((int)$shoes_id));
				if($query != NULL){
					$result = $query["image_name"];
				}
			}
			return $result;
		}

		function get_image($shoes_id=0){
			$result =  array();
			$cek = new utility();
			if($shoes_id>0){
				$sql = "SELECT image_name FROM ms_shoes_image WHERE maskot=0 AND shoes_id=? ORDER BY image_id";
				$query = parent::db_queryresult($sql, array((int)$shoes_id));
				if(!$cek->isarrayempty($query)){
					$result = $query;
				}
			}
			return $result;
		}

		/**
		 * Product cards in one query: brand name and main image included.
		 * $opts: brand_id, search, exclude_id, order ("id" | "newest"), limit
		 */
		function catalog(array $opts = array()){
			$where = array();
			$params = array();
			if(!empty($opts["brand_id"])){
				$where[] = "ms.brand_id = ?";
				$params[] = (int)$opts["brand_id"];
			}
			if(isset($opts["search"]) && $opts["search"] !== ""){
				$where[] = "ms.shoes_name LIKE ?";
				$params[] = "%" . $opts["search"] . "%";
			}
			if(!empty($opts["exclude_id"])){
				$where[] = "ms.shoes_id <> ?";
				$params[] = (int)$opts["exclude_id"];
			}
			$sql = "SELECT ms.shoes_id, ms.shoes_name, ms.price, ms.stock, ms.brand_id, mb.brand_name,
					(SELECT si.image_name FROM ms_shoes_image si WHERE si.shoes_id = ms.shoes_id AND si.maskot = 1
					 ORDER BY si.image_id DESC LIMIT 1) AS image_name
				FROM ms_shoes ms LEFT JOIN ms_brand mb ON mb.brand_id = ms.brand_id"
				. ($where ? " WHERE " . implode(" AND ", $where) : "")
				. (($opts["order"] ?? "id") === "newest" ? " ORDER BY ms.create_date DESC, ms.shoes_id DESC" : " ORDER BY ms.shoes_id");
			if(!empty($opts["limit"])){
				$sql .= " LIMIT " . (int)$opts["limit"];
			}
			return parent::db_queryresult($sql, $params);
		}

		function get_all($brand_id=0,$exshoes_id=0){
			$result = NULL;
			$sql = $this->sql;
			$where = array();
			$params = array();

			if($brand_id>0){
				$where[] = "ms.brand_id=?";
				$params[] = (int)$brand_id;
			}

			if($exshoes_id > 0){
				// tidak sama dengan di sql <>
				$where[] = "ms.shoes_id<>?";
				$params[] = (int)$exshoes_id;
			}

			if($where){
				$sql = $sql . "WHERE " . implode(" AND ", $where);
			}

			$sql = $sql . " ORDER BY shoes_id desc";

			$query=parent::db_queryresult($sql, $params);
			$utility_obj = new utility();
			if(!$utility_obj->isarrayempty($query)){
				$result = $query;
			}

			return $result;
		}

	}
 ?>