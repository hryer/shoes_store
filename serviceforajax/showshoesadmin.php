<?php
	include("../config/config.php");
	include("../classes/utility.php");
	include("../classes/database.php");
	include("../classes/shoes.php");

	shoes_require_admin();

	$shoesobj = new shoes("",true);
	$allshoes = $shoesobj->get_all(0,0);

	$no=1;
	foreach (($allshoes ?? array()) as $row){
		echo "<tr>";
		echo "<td>&nbsp;</td>";
		echo "<td>" . $no . "</td>";
		echo "<td>" . e($row["shoes_name"]) . "</td>";
		echo "<td>" . e($row["brand_name"]) . "</td>";
		echo "<td>" . (int)$row["stock"] . "</td>";
		echo "<td>" . number_format((int)$row["price"],0,",",".") . "</td>";
		echo "<td>";
			echo "<a href='javascript:' class='linkedit' shoes-id='" . (int)$row["shoes_id"] . "'><img src='" . $base_url . "asset/cms/b_edit.png' alt='edit'></a>";
			echo "&nbsp;";
			echo "<a href='javascript:' class='linkdelete' shoes-id='" . (int)$row["shoes_id"] . "'><img src='" . $base_url . "asset/cms/b_drop.png' alt='delete'></a>";
		echo "</td>";
		echo "</tr>";
		$no++;
	}
