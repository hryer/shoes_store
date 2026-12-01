 <div id="sliderFrame">

     <div id="slider">

     <img alt="" src="<?php echo $base_url; ?>images/slider/CAPA.jpg" />

     <img alt="" src="<?php echo $base_url; ?>images/slider/puma-ronda1.jpg" />

     <img alt="" src="<?php echo $base_url; ?>images/slider/skora6.jpg" />

     </div>

 </div>



 <h1>New Products</h1>
  
  <?php 
      $db = new database();
      $sql = "SELECT * FROM ms_shoes ORDER BY create_date DESC LIMIT 3";
      $product = $db->db_queryresult($sql);
   ?>  
  

  <?php if(count($product)>0){ ?>
        <?php foreach ($product as $row){ ?>
          <div class="product_box">

	            <h3><?php echo e($row["shoes_name"]);  ?></h3>
                <a href="<?php echo $base_url;?>productsdetail/<?php echo $row["shoes_id"]; ?>">
                <?php 
                  $shoesimg=$db->db_getonerow("SELECT image_name FROM ms_shoes_image WHERE shoes_id=? AND maskot=1 ORDER BY image_id DESC LIMIT 1", array((int)$row["shoes_id"]));
                 ?>
                <img src="<?php echo e(shoes_image_url($shoesimg["image_name"] ?? '')); ?>" width="200" height="150" alt="<?php echo e($row["shoes_name"]); ?>"/></a>
               <p class="product_price">Rp. <?php echo number_format($row["price"],2,",","."); ?></p>

                <p></p>
  

                <a href="javascript:" shoes-id="<?php echo $row["shoes_id"]; ?>" class="addtocart"></a>

                <a href="<?php echo $base_url;?>productsdetail/<?php echo $row["shoes_id"]; ?>" class="detail"></a>

            </div>
          <?php } ?>
   
   <?php } ?>
   <input type="hidden" id="qty" name="qty" value="1">