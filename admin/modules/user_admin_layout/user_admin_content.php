<?php
	$admin_db = new database(true);
	$admins = $admin_db->db_queryresult("SELECT a.*, g.group_name FROM ms_user_admin a LEFT JOIN ms_user_group g ON g.group_id = a.group_id ORDER BY a.admin_id");
?>
<h1 class="rightcontenttitle">User Admin</h1>
               <table border="1" cellpadding="5" cellspacing="0" width="80%" id="datalisttable">
                <thead>
                  <tr>
                    <th width="">&nbsp;</th>
                    <th width="">No</th>
                    <th width="">Admin Name</th>
                    <th width="">Group Name</th>
                    <th width="">Admin Address</th>
                    <th width="">Admin Email</th>
                    <th width="">username</th>
                    <th width="">Gender</th>
                  </tr>
                </thead>
                <tbody>
                 <?php $no = 1; foreach($admins as $row){ ?>
                 <tr>
                    <td>&nbsp;</td>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo e($row["admin_name"]); ?></td>
                    <td><?php echo e($row["group_name"] ?? "-"); ?></td>
                    <td><?php echo e($row["admin_address"]); ?></td>
                    <td><?php echo e($row["admin_email"]); ?></td>
                    <td><?php echo e($row["username_admin"]); ?></td>
                    <td><?php echo e($row["gender"]); ?></td>
                  </tr>
                 <?php } ?>
                </tbody>
              </table>
              <br>
