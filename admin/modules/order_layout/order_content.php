<?php
	$order_db = new database(true);
	$orders = $order_db->db_queryresult("SELECT o.*, c.customer_name FROM tr_order o LEFT JOIN ms_customer c ON c.customer_id = o.customer_id ORDER BY o.order_date DESC, o.order_id DESC");
	$order_detail_id = (int)($_GET["id"] ?? 0);
	$order_sum = 0;
	foreach($orders as $o){ $order_sum += (int)$o["total_price"]; }
?>
<div class="admin-head">
  <div>
    <h1>Orders <span class="count"><?php echo count($orders); ?> total</span></h1>
    <p>Orders placed at checkout. Call the customer to confirm the bank transfer before shipping.</p>
  </div>
  <span class="badge badge--accent">Revenue <?php echo e(shoes_price($order_sum)); ?></span>
</div>

<?php if($order_detail_id > 0){
	$order_row = null;
	foreach($orders as $o){ if((int)$o["order_id"] === $order_detail_id){ $order_row = $o; } }
	$details = $order_db->db_queryresult("SELECT d.*, s.shoes_name FROM tr_order_detail d LEFT JOIN ms_shoes s ON s.shoes_id = d.shoes_id WHERE d.order_id=? ORDER BY d.order_detail_id", array($order_detail_id));
?>
<section class="card panel" id="orderdetail" aria-labelledby="orderdetail_title">
  <div class="panel__head">
    <h2 id="orderdetail_title">Order #<?php echo $order_detail_id; ?></h2>
    <a class="btn btn--ghost btn--icon" href="admin.php?p=order"><?php echo icon('close'); ?><span class="sr-only">Close order detail</span></a>
  </div>
  <?php if($order_row){ ?>
  <dl class="spec" style="margin-bottom:var(--space-4)">
    <dt>Customer</dt><dd><?php echo e($order_row["customer_name"] ?? "-"); ?></dd>
    <dt>Ship to</dt><dd><?php echo e($order_row["address"]); ?>, <?php echo e($order_row["city"]); ?>, <?php echo e($order_row["country"]); ?></dd>
    <dt>Contact</dt><dd><?php echo e($order_row["email"]); ?> &middot; <?php echo e($order_row["phone"]); ?></dd>
    <dt>Placed</dt><dd><?php echo e($order_row["order_date"]); ?></dd>
  </dl>
  <?php } ?>
  <div class="table-card">
    <table class="table table--stack">
      <caption class="sr-only">Items in order <?php echo $order_detail_id; ?></caption>
      <thead><tr><th scope="col">Product</th><th scope="col" class="num">Qty</th><th scope="col" class="num">Price</th><th scope="col" class="num">Subtotal</th></tr></thead>
      <tbody>
      <?php if(!$details){ ?><tr><td colspan="4" class="muted-cell">No items recorded for this order.</td></tr><?php } ?>
      <?php foreach($details as $d){ ?>
        <tr>
          <td class="cell-main"><strong><?php echo e($d["shoes_name"] ?? ("#" . $d["shoes_id"])); ?></strong></td>
          <td class="num" data-label="Qty"><?php echo (int)$d["jumlah_barang"]; ?></td>
          <td class="num" data-label="Price"><?php echo e(shoes_price($d["harga"])); ?></td>
          <td class="num" data-label="Subtotal"><?php echo e(shoes_price($d["jumlah_harga"])); ?></td>
        </tr>
      <?php } ?>
      </tbody>
      <?php if($order_row){ ?>
      <tfoot><tr><td colspan="3">Total</td><td class="num"><?php echo e(shoes_price($order_row["total_price"])); ?></td></tr></tfoot>
      <?php } ?>
    </table>
  </div>
</section>
<?php } ?>

<div class="table-card">
  <table class="table table--stack" id="datalisttable">
    <caption class="sr-only">Orders</caption>
    <thead><tr><th scope="col">Order</th><th scope="col">Customer</th><th scope="col" class="num">Total</th><th scope="col">Ship to</th><th scope="col">Contact</th><th scope="col">Date</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
    <tbody>
    <?php if(!$orders){ ?><tr><td colspan="7" class="muted-cell">No orders yet.</td></tr><?php } ?>
    <?php foreach($orders as $row){ $oid = (int)$row["order_id"]; ?>
      <tr<?php if($oid === $order_detail_id){ echo ' class="is-selected"'; } ?>>
        <td class="cell-main"><strong>#<?php echo $oid; ?></strong></td>
        <td data-label="Customer"><?php echo e($row["customer_name"] ?? "-"); ?></td>
        <td class="num" data-label="Total"><?php echo e(shoes_price($row["total_price"])); ?></td>
        <td data-label="Ship to"><?php echo e($row["address"]); ?>, <?php echo e($row["city"]); ?></td>
        <td data-label="Contact"><?php echo e($row["email"]); ?><br><span class="muted-cell"><?php echo e($row["phone"]); ?></span></td>
        <td data-label="Date" class="muted-cell"><?php echo e($row["order_date"]); ?></td>
        <td class="actions"><a class="btn btn--sm" href="admin.php?p=order&amp;id=<?php echo $oid; ?>#orderdetail"><?php echo icon('eye'); ?> View<span class="sr-only"> order <?php echo $oid; ?></span></a></td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>
