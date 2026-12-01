<h1> Products</h1>
 <?php
    $db = new database();
    $where = array();
    $params = array();
    if( isset( $_GET['brand_id'] ) && (int)$_GET['brand_id'] > 0 ){
      $where[] = "brand_id = ?";
      $params[] = (int)$_GET['brand_id'];
    }
    if( isset( $_GET['s'] ) && trim($_GET['s']) !== '' ){
      $where[] = "shoes_name LIKE ?";
      $params[] = '%' . trim($_GET['s']) . '%';
      echo '<p>Search results for &quot;' . e(trim($_GET['s'])) . '&quot;</p>';
    }
    $sql = "SELECT * FROM ms_shoes" . ($where ? " WHERE " . implode(" AND ", $where) : "") . " ORDER BY shoes_id";
    $shoes = $db->db_queryresult($sql, $params);
    if(count($shoes)==0){
      echo '<p>No products found.</p>';
    }
?>
 <?php 
    if(count($shoes)>0){
  ?>
<?php 
        foreach ($shoes as $row) {
          $shoesimg=$db->db_getonerow("SELECT image_name FROM ms_shoes_image WHERE shoes_id=? AND maskot=1 ORDER BY image_id DESC LIMIT 1", array((int)$row["shoes_id"]));
?>
    
         <div class="product_box">

             <a href="<?php echo $base_url;?>productsdetail/<?php echo (int)$row["shoes_id"]; ?>"> 

            <!-- echo $v, getimagesize($v) ? " = OK  \n" : " = Not valid \n";
              --> 

               <img src="<?php echo e(shoes_image_url($shoesimg["image_name"] ?? '')); ?>" alt="<?php echo e($row["shoes_name"]); ?>" width="200" height="150" />
            
              <!--  <img src="<?php echo $base_url ;?>images/no_product_image.jpg" width="200" height="150"> -->
             
             </a>

            <h3><?php echo e($row["shoes_name"]); ?></h3>

            <p class="product_price">Rp. <?php echo number_format($row["price"],2,",","."); ?> </p>

            <p></p>

              <a href="javascript:" shoes-id="<?php echo $row["shoes_id"]; ?>" class="addtocart"></a>

            <a href="<?php echo $base_url;?>productsdetail/<?php echo $row["shoes_id"]; ?>" class="detail"></a>

                

            </div> 

<?php 
      }

  }
 ?>
 <input type="hidden" id="qty" name="qty" value="1">