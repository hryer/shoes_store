<?php
	$brand_db = new database(true);
	$brands = $brand_db->db_queryresult("SELECT mb.*, (SELECT COUNT(*) FROM ms_shoes ms WHERE ms.brand_id = mb.brand_id) AS total_shoes FROM ms_brand mb ORDER BY mb.brand_name");
	$brand_edit = NULL;
	if(isset($_GET["edit"])){
		$brand_edit = $brand_db->db_getonerow("SELECT * FROM ms_brand WHERE brand_id=?", array((int)$_GET["edit"]));
	}
	$brand_messages = array(
		"added" => array("success", "Brand added."),
		"updated" => array("success", "Brand updated."),
		"deleted" => array("success", "Brand deleted."),
		"inuse" => array("error", "This brand still has products, so it cannot be deleted. Move or delete its products first."),
		"error" => array("error", "Please fill in the brand name."),
	);
	$brand_msg = $brand_messages[$_GET["msg"] ?? ""] ?? null;
?>
<div class="admin-head">
  <div>
    <h1>Brands <span class="count"><?php echo count($brands); ?> total</span></h1>
    <p>Brands group products in the shop menu and filters. A brand with products cannot be deleted.</p>
  </div>
  <a class="btn btn--primary" href="admin.php?p=brand#dataformplaceholder" id="addbutton"><?php echo icon('plus'); ?> Add brand</a>
</div>

<?php if($brand_msg){ ?>
<div class="alert alert--<?php echo $brand_msg[0]; ?>" id="updatestatus" role="<?php echo $brand_msg[0] === 'error' ? 'alert' : 'status'; ?>"><?php echo icon($brand_msg[0] === 'error' ? 'alert' : 'check'); ?> <span><?php echo e($brand_msg[1]); ?></span></div>
<?php } ?>

<div class="admin-grid">
  <div class="table-card">
    <table class="table table--stack" id="datalisttable">
      <caption class="sr-only">Brands</caption>
      <thead><tr><th scope="col">Brand</th><th scope="col">Description</th><th scope="col" class="num">Products</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
      <tbody>
      <?php foreach($brands as $row){ $bid = (int)$row["brand_id"]; ?>
        <tr<?php if($brand_edit && (int)$brand_edit["brand_id"] === $bid){ echo ' class="is-selected"'; } ?>>
          <td class="cell-main"><strong><?php echo e($row["brand_name"]); ?></strong></td>
          <td data-label="Description" class="<?php echo trim($row["brand_desc"]) === '' ? 'muted-cell' : ''; ?>"><?php echo trim($row["brand_desc"]) === '' ? '&mdash;' : e($row["brand_desc"]); ?></td>
          <td class="num" data-label="Products"><?php echo (int)$row["total_shoes"]; ?></td>
          <td class="actions">
            <a class="btn btn--sm linkedit" href="admin.php?p=brand&amp;edit=<?php echo $bid; ?>#dataformplaceholder"><?php echo icon('edit'); ?> Edit<span class="sr-only"> <?php echo e($row["brand_name"]); ?></span></a>
            <form method="post" action="admin.php?p=brand" style="display:inline" class="js-confirm" data-confirm="Delete the brand <?php echo e($row["brand_name"]); ?>?">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="brand_id" value="<?php echo $bid; ?>">
              <button type="submit" class="btn btn--sm btn--danger"><?php echo icon('trash'); ?> Delete<span class="sr-only"> <?php echo e($row["brand_name"]); ?></span></button>
            </form>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>

  <section class="card" id="dataformplaceholder" aria-labelledby="brand_form_title">
    <h2 class="card__title" id="brand_form_title"><?php echo $brand_edit ? "Edit brand" : "Add a brand"; ?></h2>
    <form action="admin.php?p=brand" method="post" name="thedataform" id="thedataform" class="stack">
      <input type="hidden" name="action" value="<?php echo $brand_edit ? "edit" : "add"; ?>">
      <input type="hidden" id="brand_id" name="brand_id" value="<?php echo (int)($brand_edit["brand_id"] ?? 0); ?>">
      <div class="field">
        <label for="brand_name">Brand name <span class="req" aria-hidden="true">*</span></label>
        <input class="input" type="text" id="brand_name" name="brand_name" maxlength="255" value="<?php echo e($brand_edit["brand_name"] ?? ""); ?>" required>
      </div>
      <div class="field">
        <label for="brand_desc">Description</label>
        <textarea class="textarea" id="brand_desc" name="brand_desc" rows="4"><?php echo e($brand_edit["brand_desc"] ?? ""); ?></textarea>
      </div>
      <div class="form-actions" style="margin-top:0">
        <?php if($brand_edit){ ?>
        <button type="submit" class="btn btn--primary" id="editbrand" name="editbrand" value="1">Save changes</button>
        <a class="btn btn--ghost" href="admin.php?p=brand">Cancel</a>
        <?php }else{ ?>
        <button type="submit" class="btn btn--primary" id="addbrand" name="addbrand" value="1">Add brand</button>
        <?php } ?>
      </div>
    </form>
  </section>
</div>
