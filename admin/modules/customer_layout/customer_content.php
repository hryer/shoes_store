<?php
	$customer_db = new database(true);
	$customers = $customer_db->db_queryresult("SELECT * FROM ms_customer ORDER BY customer_id");
?>
  <h1 class="rightcontenttitle">Customer </h1>

   <table border="1" cellpadding="5" cellspacing="0" width="90%" id="datalisttable">
    <thead>
      <tr>
        <th width="">&nbsp;</th>
        <th width="">No</th>
        <th width="">customer Name</th>
        <th width="">Username </th>
        <th width="">Email </th>
        <th width="">gender</th>
        <th width="">No Telp</th>
        <th width="">City</th>
        <th width="">Registered</th>
      </tr>
    </thead>
    <tbody>
     <?php $no = 1; foreach($customers as $row){ ?>
     <tr>
       <td>&nbsp;</td>
       <td><?php echo $no++; ?></td>
       <td><?php echo e($row["customer_name"]); ?></td>
       <td><?php echo e($row["username"]); ?></td>
       <td><?php echo e($row["customer_email"]); ?></td>
       <td><?php echo e($row["gender"]); ?></td>
       <td><?php echo e($row["phone_no"]); ?></td>
       <td><?php echo e($row["city"]); ?></td>
       <td><?php echo e($row["create_date"]); ?></td>
      </tr>
     <?php } ?>
    </tbody>
  </table>
  <br>
