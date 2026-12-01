<?php
	$order_db = new database(true);
	$orders = $order_db->db_queryresult("SELECT o.*, c.customer_name FROM tr_order o LEFT JOIN ms_customer c ON c.customer_id = o.customer_id ORDER BY o.order_date DESC, o.order_id DESC");
	$order_detail_id = (int)($_GET["id"] ?? 0);
?>
<h1 class="rightcontenttitle">Order </h1>

               <table border="1" cellpadding="5" cellspacing="0" width="80%" id="datalisttable">
                <thead>
                  <tr>
                    <th width="">&nbsp;</th>
                    <th width="">No</th>
                    <th width="">Customer Name <!-- dari customer_id--></th>
                    <th width="">Total Price</th>
                    <th width="">Address</th>
                    <th width="">City</th>
                    <th width="">Email</th>
                    <th width="">Phone</th>
                    <th width="">Order Date</th>
                    <th>&nbsp;  </th>
                  </tr>
                </thead>
                <tbody>
                 <?php $no = 1; foreach($orders as $row){ ?>
                 <tr>
                   <td>&nbsp;</td>
                   <td><?php echo $no++; ?></td>
                   <td><?php echo e($row["customer_name"] ?? "-"); ?></td>
                   <td>Rp. <?php echo number_format((int)$row["total_price"],0,",","."); ?></td>
                   <td><?php echo e($row["address"]); ?></td>
                   <td><?php echo e($row["city"]); ?></td>
                   <td><?php echo e($row["email"]); ?></td>
                   <td><?php echo e($row["phone"]); ?></td>
                   <td><?php echo e($row["order_date"]); ?></td>
                   <td><a href="admin.php?p=order&amp;id=<?php echo (int)$row["order_id"]; ?>#orderdetail"><img src="<?php echo $base_url; ?>asset/cms/b_view.gif" alt="detail" title="Order detail"></a></td>
                  </tr>
                 <?php } ?>
                </tbody>
              </table>

<?php if($order_detail_id > 0){
	$details = $order_db->db_queryresult("SELECT d.*, s.shoes_name FROM tr_order_detail d LEFT JOIN ms_shoes s ON s.shoes_id = d.shoes_id WHERE d.order_id=? ORDER BY d.order_detail_id", array($order_detail_id));
?>
              <br><br>
              <h2 id="orderdetail" class="rightcontenttitle">Order Detail #<?php echo $order_detail_id; ?></h2>
              <table border="1" cellpadding="5" cellspacing="0" width="80%" id="datalisttable">
                <thead>
                  <tr><th>No</th><th>Shoes</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                <?php if(!$details){ ?>
                  <tr><td colspan="5">No items recorded for this order.</td></tr>
                <?php } ?>
                <?php $no = 1; foreach($details as $d){ ?>
                  <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo e($d["shoes_name"] ?? ("#" . $d["shoes_id"])); ?></td>
                    <td><?php echo (int)$d["jumlah_barang"]; ?></td>
                    <td>Rp. <?php echo number_format((int)$d["harga"],0,",","."); ?></td>
                    <td>Rp. <?php echo number_format((int)$d["jumlah_harga"],0,",","."); ?></td>
                  </tr>
                <?php } ?>
                </tbody>
              </table>
<?php } ?>
              <br>
