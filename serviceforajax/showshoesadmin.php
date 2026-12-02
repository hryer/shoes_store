<?php
	include("../config/config.php");
	include("../classes/utility.php");
	include("../classes/database.php");
	include("../classes/shoes.php");

	shoes_require_admin();
	header("Content-Type: text/html; charset=utf-8");

	$shoesobj = new shoes("",true);
	$allshoes = $shoesobj->get_all(0,0);

	if(!$allshoes){
		echo '<tr><td colspan="5" class="muted-cell">No products yet. Use &ldquo;Add product&rdquo; to create the first one.</td></tr>';
		exit;
	}
	foreach ($allshoes as $row){
		$id = (int)$row["shoes_id"];
		$stock = (int)$row["stock"];
		$name = trim((string)$row["shoes_name"]);
		$badge = $stock <= 0 ? "badge--danger" : ($stock < 20 ? "badge--warning" : "badge--success");
		echo '<tr data-id="' . $id . '">';
		echo '<td class="cell-main"><div class="cell-product"><img class="thumb" src="' . e(shoes_image_url($shoesobj->maskot_image($id), true)) . '" alt="" width="56" height="56">';
		echo '<div><a href="' . e($base_url) . 'productsdetail/' . $id . '" target="_blank" rel="noopener">' . e($name) . '</a><div class="hint">#' . $id . '</div></div></div></td>';
		echo '<td data-label="Brand">' . e($row["brand_name"]) . '</td>';
		echo '<td class="num" data-label="Stock"><span class="badge ' . $badge . '">' . $stock . '</span></td>';
		echo '<td class="num" data-label="Price">' . e(shoes_price($row["price"])) . '</td>';
		echo '<td class="actions">';
		echo '<button type="button" class="btn btn--sm linkedit" data-shoes-id="' . $id . '">' . icon('edit') . ' Edit<span class="sr-only"> ' . e($name) . '</span></button>';
		echo '<button type="button" class="btn btn--sm btn--danger linkdelete" data-shoes-id="' . $id . '" data-name="' . e($name) . '">' . icon('trash') . ' Delete<span class="sr-only"> ' . e($name) . '</span></button>';
		echo '</td></tr>';
	}
