<?php
	$group_db = new database(true);
	$groups = $group_db->db_queryresult("SELECT * FROM ms_user_group ORDER BY group_id");
?>
  <h1 class="rightcontenttitle"> Admin Group </h1>
   <table border="1" cellpadding="5" cellspacing="0" width="80%" id="datalisttable">
                <thead>
                  <tr>
                    <th width="2%">&nbsp;</th>
                    <th width="4%">No</th>
                    <th width="19%">Group Name </th>
                    <th width="75%">Description </th>
                  </tr>
                </thead>
                <tbody>
                 <?php $no = 1; foreach($groups as $row){ ?>
                 <tr>
                    <td>&nbsp;</td>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo e($row["group_name"]); ?></td>
                    <td><?php echo e($row["description"]); ?></td>
                  </tr>
                 <?php } ?>
                </tbody>
              </table>
  <br>
