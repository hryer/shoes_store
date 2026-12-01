<?php
	$brand_db = new database(true);
	$brands = $brand_db->db_queryresult("SELECT mb.*, (SELECT COUNT(*) FROM ms_shoes ms WHERE ms.brand_id = mb.brand_id) AS total_shoes FROM ms_brand mb ORDER BY mb.brand_name");
	$brand_edit = NULL;
	if(isset($_GET["edit"])){
		$brand_edit = $brand_db->db_getonerow("SELECT * FROM ms_brand WHERE brand_id=?", array((int)$_GET["edit"]));
	}
	$brand_messages = array(
		"added" => "Brand added.",
		"updated" => "Brand updated.",
		"deleted" => "Brand deleted.",
		"inuse" => "This brand still has products, it cannot be deleted.",
		"error" => "Please fill the brand name.",
	);
?>
<h1 class="rightcontenttitle">Brands </h1>
               <?php if(isset($_GET["msg"]) && isset($brand_messages[$_GET["msg"]])){ ?>
               <p id="updatestatus"><?php echo e($brand_messages[$_GET["msg"]]); ?></p><br>
               <?php } ?>
               <table border="1" cellpadding="5" cellspacing="0" width="80%" id="datalisttable">
                <thead>
                  <tr>
                    <th width="5%">&nbsp;</th>
                    <th width="5%">No</th>
                    <th width="35%">Brands Name</th>
                    <th width="38%">Description</th>
                    <th width="7%">Products</th>
                    <th>&nbsp;</th>
                  </tr>
                </thead>
                <tbody>
                 <?php $no = 1; foreach($brands as $row){ ?>
                 <tr>
                    <td>&nbsp;</td>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo e($row["brand_name"]); ?></td>
                    <td><?php echo e($row["brand_desc"]); ?></td>
                    <td><?php echo (int)$row["total_shoes"]; ?></td>
                    <td>
                      <a class="linkedit" href="admin.php?p=brand&amp;edit=<?php echo (int)$row["brand_id"]; ?>#dataformplaceholder"><img src="<?php echo $base_url; ?>asset/cms/b_edit.png" alt="edit"></a>&nbsp;&nbsp;
                      <form method="post" action="admin.php?p=brand" style="display:inline" onsubmit="return confirm('Delete this brand?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="brand_id" value="<?php echo (int)$row["brand_id"]; ?>">
                        <input type="image" src="<?php echo $base_url; ?>asset/cms/b_drop.png" alt="delete">
                      </form>
                    </td>
                  </tr>
                 <?php } ?>
                </tbody>
              </table>
              <br>
              <br>
              <a href="admin.php?p=brand#dataformplaceholder" id="addbutton">+&nbsp;Add</a>
              <br>
              <br>
              <div id="dataformplaceholder" class="always-visible">
                <h2><?php echo $brand_edit ? "Edit Brand" : "Add Brands"; ?></h2>
                <br>
                <form action="admin.php?p=brand" method="post" name="thedataform" id="thedataform">
                  <input type="hidden" name="action" value="<?php echo $brand_edit ? "edit" : "add"; ?>">
                  <table border="0" width="500" cellpadding="10" cellspacing="0">
                    <tr>
                      <td>Brands Name</td>
                      <td>:</td>
                      <td>
                        <input type="text" id="brand_name" name="brand_name" class="membertextfield" value="<?php echo e($brand_edit["brand_name"] ?? ""); ?>" required>
                        <input type="hidden" id="brand_id" name="brand_id" value="<?php echo (int)($brand_edit["brand_id"] ?? 0); ?>">
                      </td>
                    </tr>
                    <tr>
                     <td valign="top">Brand Desc.</td>
                     <td valign="top">:</td>
                     <td valign="top">
                       <textarea id="brand_desc" name="brand_desc" style="height:150px;"><?php echo e($brand_edit["brand_desc"] ?? ""); ?></textarea>
                     </td>
                    </tr>
                    <tr>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td>
                        <?php if($brand_edit){ ?>
                        <input type="submit" id="editbrand" name="editbrand" value="Update Brand">
                        <a href="admin.php?p=brand">Cancel</a>
                        <?php }else{ ?>
                        <input type="submit" id="addbrand" name="addbrand" value="Add Brand">
                        <?php } ?>
                      </td>
                    </tr>
                  </table>
                </form>
              </div>
