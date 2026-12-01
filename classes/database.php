<?php

	class database {

		private static $shared_connection = null;
		protected $db_connection;

		// $root is kept for backwards compatibility with the old include-path hack
		function __construct($root=false){
			if(self::$shared_connection === null){
				mysqli_report(MYSQLI_REPORT_OFF);
				$conn = mysqli_init();
				$conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
				$ok = @$conn->real_connect(
					getenv('DB_HOST') ?: '127.0.0.1',
					getenv('DB_USER') ?: '',
					getenv('DB_PASSWORD') ?: '',
					getenv('DB_NAME') ?: '',
					(int) (getenv('DB_PORT') ?: 3306)
				);
				if(!$ok){
					error_log('shoes_store: database connection failed: ' . mysqli_connect_error());
					http_response_code(503);
					exit('Database unavailable, please try again later.');
				}
				$conn->set_charset('utf8mb4');
				self::$shared_connection = $conn;
			}
			$this->db_connection = self::$shared_connection;
		}

		/**
		 * Run a query, as a prepared statement when parameters are given.
		 * Returns mysqli_result for SELECTs, true for other statements, false on error.
		 */
		function db_run($sql, array $params = array()){
			if(empty($params)){
				$result = $this->db_connection->query($sql);
			}else{
				$stmt = $this->db_connection->prepare($sql);
				if($stmt === false){
					error_log('shoes_store: SQL prepare error: ' . $this->db_connection->error . ' in: ' . $sql);
					return false;
				}
				$types = '';
				foreach($params as $p){
					$types .= is_int($p) ? 'i' : (is_float($p) ? 'd' : 's');
				}
				$stmt->bind_param($types, ...array_values($params));
				if(!$stmt->execute()){
					error_log('shoes_store: SQL error: ' . $stmt->error . ' in: ' . $sql);
					return false;
				}
				$result = $stmt->get_result();
				if($result === false){
					$result = true;
				}
			}
			if($result === false){
				error_log('shoes_store: SQL error: ' . $this->db_connection->error . ' in: ' . $sql);
			}
			return $result;
		}

		function db_queryresult($sql="", array $params = array()){
			$rows = array();
			if($sql!=""){
				$result = $this->db_run($sql, $params);
				if($result instanceof mysqli_result){
					while($row = $result->fetch_assoc()){
						$rows[] = $row;
					}
				}
			}
			return $rows;
		}

		function db_getonerow($sql="", array $params = array()){
			if($sql!=""){
				$result = $this->db_run($sql, $params);
				if($result instanceof mysqli_result){
					return $result->fetch_assoc();
				}
			}
			return null;
		}

		// $fielddata: column => raw value (bound as a parameter)
		function db_insert($table="", $fielddata=NULL){
			if($table=="" || empty($fielddata)){
				return NULL;
			}
			$columns = implode(',', array_keys($fielddata));
			$placeholders = implode(',', array_fill(0, count($fielddata), '?'));
			$sql = "INSERT INTO " . $table . " (" . $columns . ") VALUES (" . $placeholders . ")";
			if($this->db_run($sql, array_values($fielddata)) === false){
				return 0;
			}
			return $this->db_connection->insert_id;
		}

		// $fielddata: column => raw value; $wherestr may contain ? placeholders bound from $whereparams
		function db_update($table="", $fielddata=NULL, $wherestr="", array $whereparams = array()){
			if($table=="" || empty($fielddata) || $wherestr==""){
				return false;
			}
			$sets = array();
			foreach(array_keys($fielddata) as $field){
				$sets[] = $field . "=?";
			}
			$sql = "UPDATE " . $table . " SET " . implode(',', $sets) . " WHERE " . $wherestr;
			return $this->db_run($sql, array_merge(array_values($fielddata), $whereparams)) !== false;
		}

		function db_rowcount($sql="", array $params = array()){
			$result = $this->db_run($sql, $params);
			return ($result instanceof mysqli_result) ? $result->num_rows : 0;
		}

		function db_execute($sql="", array $params = array()){
			if($sql==""){
				return false;
			}
			return $this->db_run($sql, $params) !== false;
		}

	}
