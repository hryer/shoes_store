<?php 
    if(isset($_GET["shoes_id"])){
      IF($_GET["shoes_id"]!="" && ctype_digit((string)$_GET["shoes_id"])){
      $shoes_obj = new shoes((int)$_GET["shoes_id"]);
      $utility_obj = new utility();
      if($shoes_obj->shoes_id() == 0){
        echo "<h2>Product not found</h2>";
      } else {

 ?>

      	<h2><?php echo e($shoes_obj->shoes_name()); ?></h2>

            <div class="content_half float_l">

        

        	 <?php $main_img = shoes_image_url($shoes_obj->maskot_image($shoes_obj->shoes_id())); ?>
        	 <a title="<?php echo e($shoes_obj->shoes_name()); ?>"  rel='lightbox[roadtrip]' href='<?php echo e($main_img); ?>' >
               <img width="300" height="225" src="<?php echo e($main_img); ?>" alt="<?php echo e($shoes_obj->shoes_name()); ?>" />
             </a>
              
            
              <div class="img_box">

                <?php 
                  $shoes_img = $shoes_obj->get_image($shoes_obj->shoes_id());
                
                  if (!empty($shoes_img)){
                    
                 ?> 

                   <?php foreach ($shoes_img as $rowimg) {
                     ?> 
                    <a title="<?php echo e($shoes_obj->shoes_name()); ?>"  rel='lightbox[roadtrip]' href='<?php echo e(shoes_image_url($rowimg["image_name"])); ?>' >
                       <img class="detail_img" src="<?php echo e(shoes_image_url($rowimg["image_name"], true)); ?>" alt="image" />
                     </a>
                    <?php } ?>
                  <?php } ?>

                </div>

               

            </div>

            <script type="text/javascript" src="<?php echo $base_url; ?>js/plus_minus.js"></script>

            <div class="content_half float_r">

                <table>

                    <tr>

                        <td width="160">Price:</td>

                        <td>Rp.<?php echo number_format($shoes_obj->price(),2,",","."); ?></td>

                    </tr>

                    <tr>

                        <td>Availability:</td>

                        <td><?php echo $shoes_obj->stock(); ?></td>

                    </tr>

                    <tr>

                        <td>Manufacturer:</td>

                        <td><?php echo e($shoes_obj->brand_name()); ?></td>

                    </tr>

                    <tr>

                    	<td>Quantity</td>

                        <td>

                        <input type="button" value=" - " onclick="minus()" id="minus" >

                       		<input type="text" value="1" style="width: 20px; text-align: right" name="qty" id="qty"/>

                        <input type="button" value=" + " onClick="plus()" id="plus">

                        </td>

                    </tr>

                </table>

                <div class="cleaner">

               
                </div>

                  <div class="desc_box">

                  	  <h5>Product Description</h5>

                        <p><?php echo nl2br(e($shoes_obj->description())); ?></p>	

                  </div>
                <a style="float:right; margin-right:90px;" href="javascript:" class="addtocart" id="aaxx" shoes-id="<?php echo $shoes_obj->shoes_id();  ?>"></a>

			</div>

            <div class="cleaner h30"></div>

            

          

            

          <div class="cleaner h50"></div>

             <?php 
                  $same_brand = $shoes_obj->get_all($shoes_obj->brand_id(),$shoes_obj->shoes_id());
                  if($same_brand!=NULL){


              ?>

            


            <?php foreach ($same_brand as $rowsame) {
               ?>
        	<div class="product_box">
              
             
            	<a href="<?php echo $base_url;?>productsdetail/<?php echo (int)$rowsame["shoes_id"]; ?>">
              <img src="<?php echo e(shoes_image_url($shoes_obj->maskot_image($rowsame["shoes_id"]))); ?>" alt="" width="200" height="150">
              </a>

                 <h3><?php echo e($rowsame["shoes_name"]); ?></h3>

                <p class="product_price">Rp. <?php echo number_format($rowsame["price"],2,",","."); ?></p>

                <a href="javascript:" class="addtocart" 
                shoes-id="<?php echo $rowsame["shoes_id"]; ?>"></a>

                <a href="<?php echo $base_url;?>productsdetail/<?php echo $rowsame["shoes_id"]; ?>" class="detail"></a>

            </div>
            
          
          <?php 

            }
              }
                  }
            }
            } ?>

