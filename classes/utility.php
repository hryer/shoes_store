<?php 

		
	class utility{
		function isarrayempty($dataarray=NULL){
			$result = false;

			if($dataarray!=NULL){
				if(count($dataarray)>0 && empty($dataarray[0])){
					$result = true;
				}else{
					$result = false;
				}
			}
			return $result;
		}

		function createoption($thevalue="",$thelable="",$selected=false){
			$selectedstr = "";
			if($selected == true){
				$selectedstr = "selected";
			}

			$theoptions = "<option value='" . e($thevalue) . "' " . $selectedstr . ">";
			$theoptions = $theoptions . $thelable . "</option>";

			return $theoptions;

		}
	}
 ?>