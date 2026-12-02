<?php
	$admin_db = new database(true);
	$admins = $admin_db->db_queryresult("SELECT a.*, g.group_name FROM ms_user_admin a LEFT JOIN ms_user_group g ON g.group_id = a.group_id ORDER BY a.admin_id");
?>
<div class="admin-head">
  <div>
    <h1>Admins <span class="count"><?php echo count($admins); ?> total</span></h1>
    <p>People who can sign in to this admin panel, and the group they belong to.</p>
  </div>
</div>
<div class="table-card">
  <table class="table table--stack" id="datalisttable">
    <caption class="sr-only">Admin accounts</caption>
    <thead><tr><th scope="col">Name</th><th scope="col">Group</th><th scope="col">Username</th><th scope="col">Email</th><th scope="col">Address</th><th scope="col">Gender</th></tr></thead>
    <tbody>
    <?php foreach($admins as $row){ ?>
      <tr>
        <td class="cell-main"><div class="cell-product"><span class="avatar" aria-hidden="true"><?php echo e(strtoupper(mb_substr(trim($row["admin_name"]), 0, 1)) ?: "?"); ?></span><strong><?php echo e($row["admin_name"]); ?></strong></div></td>
        <td data-label="Group"><span class="badge"><?php echo e($row["group_name"] ?? "-"); ?></span></td>
        <td data-label="Username"><?php echo e($row["username_admin"]); ?></td>
        <td data-label="Email"><?php echo e($row["admin_email"]); ?></td>
        <td data-label="Address"><?php echo e($row["admin_address"]); ?></td>
        <td data-label="Gender"><?php echo e($row["gender"]); ?></td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>
