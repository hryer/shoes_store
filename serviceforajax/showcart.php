<?php
	include("../config/config.php");
	include("../classes/database.php");
	include("../classes/shoes.php");
	include("../classes/utility.php");

	shoes_session_start();

	if(!empty($_SESSION["cart"])){
        $total=0;
        for($i=0;$i<=count($_SESSION["cart"])-1;$i++){
            $shoes = new shoes((int)$_SESSION["cart"][$i]["shoes_id"],true);
            $qty = (int)$_SESSION["cart"][$i]["qty"];
    ?>
    	<tr>
        	<td><img width="100" alt=""
        	src="<?php echo e(shoes_image_url($shoes->maskot_image($shoes->shoes_id()))); ?>">
        	</td>
        	<td><a href="<?php echo $base_url; ?>productsdetail/<?php echo (int)$shoes->shoes_id(); ?>"><?php echo e($shoes->shoes_name()); ?></a></td>
        	<td align="right"><input type="text" id="qty<?php echo (int)$shoes->shoes_id(); ?>" value="<?php echo $qty; ?>" style="width:30px;text-align:right;"></td>
        	<td align="right">Rp.&nbsp;<?php echo number_format($shoes->price(),2,",","."); ?></td>
        	<td align="right">
        	<?php
        	$subtotal=$shoes->price() * $qty;
            echo "Rp.&nbsp;" . number_format($subtotal,2,",",".");
            $total = $total+$subtotal;
         	?>
         	</td>
         	<td>
         	&nbsp;&nbsp;&nbsp;&nbsp;
         	<a href="javascript:" class="editcart" title="Update quantity" shoes-id="<?php echo (int)$shoes->shoes_id(); ?>"><img src="<?php echo $base_url; ?>images/edit.png" width="20" alt="edit"></a>
         	&nbsp;
         	<a href="javascript:" class="removecart" title="Remove" shoes-id="<?php echo (int)$shoes->shoes_id(); ?>"><img src="<?php echo $base_url; ?>images/remove_x.gif" width="20" alt="remove"></a>
         	</td>
    	</tr>
      	<?php
      	}
      	?>

        <tr>
            <td colspan="4" align="right"><strong>Total</strong>&nbsp;</td>
            <td><strong>Rp.&nbsp;<?php echo number_format($total,2,",","."); ?></strong></td>
            <td></td>
        </tr>
 <?php
	} else {
 ?>
        <tr><td colspan="6">Your shopping cart is empty.</td></tr>
 <?php
	}
