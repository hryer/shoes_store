<?php
	$customer_db = new database(true);
	$customers = $customer_db->db_queryresult("SELECT * FROM ms_customer ORDER BY customer_id");
?>
<div class="admin-head">
  <div>
    <h1>Customers <span class="count"><?php echo count($customers); ?> total</span></h1>
    <p>Everyone who registered in the store. Customers edit their own details from their profile page.</p>
  </div>
</div>
<div class="table-card">
  <table class="table table--stack" id="datalisttable">
    <caption class="sr-only">Customers</caption>
    <thead><tr><th scope="col">Customer</th><th scope="col">Username</th><th scope="col">Email</th><th scope="col">Gender</th><th scope="col">Phone</th><th scope="col">City</th><th scope="col">Registered</th></tr></thead>
    <tbody>
    <?php if(!$customers){ ?><tr><td colspan="7" class="muted-cell">No customers yet.</td></tr><?php } ?>
    <?php foreach($customers as $row){ ?>
      <tr>
        <td class="cell-main"><strong><?php echo e($row["customer_name"]); ?></strong></td>
        <td data-label="Username"><?php echo e($row["username"]); ?></td>
        <td data-label="Email"><?php echo e($row["customer_email"]); ?></td>
        <td data-label="Gender"><?php echo e($row["gender"]); ?></td>
        <td data-label="Phone"><?php echo e($row["phone_no"]); ?></td>
        <td data-label="City"><?php echo e($row["city"]); ?></td>
        <td data-label="Registered" class="muted-cell"><?php echo e($row["create_date"]); ?></td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>
