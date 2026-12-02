<?php
	$group_db = new database(true);
	$groups = $group_db->db_queryresult("SELECT g.*, (SELECT COUNT(*) FROM ms_user_admin a WHERE a.group_id = g.group_id) AS members FROM ms_user_group g ORDER BY g.group_id");
?>
<div class="admin-head">
  <div>
    <h1>Admin groups <span class="count"><?php echo count($groups); ?> total</span></h1>
    <p>Groups describe what each kind of admin is responsible for.</p>
  </div>
</div>
<div class="table-card">
  <table class="table table--stack" id="datalisttable">
    <caption class="sr-only">Admin groups</caption>
    <thead><tr><th scope="col">Group</th><th scope="col">Description</th><th scope="col" class="num">Members</th></tr></thead>
    <tbody>
    <?php foreach($groups as $row){ ?>
      <tr>
        <td class="cell-main"><strong><?php echo e($row["group_name"]); ?></strong></td>
        <td data-label="Description"><?php echo e($row["description"]); ?></td>
        <td class="num" data-label="Members"><?php echo (int)$row["members"]; ?></td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>
