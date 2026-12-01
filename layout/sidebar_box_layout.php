<div class="sidebar_box"><span class="bottom"></span>

    <h3>Best Sellers </h3>   

    <div class="content">

        

        <?php
            // best seller = most ordered product
            $bs_db = new database();
            $bs_rows = $bs_db->db_queryresult("SELECT ms.shoes_id, ms.shoes_name, ms.price, SUM(od.jumlah_barang) AS sold
                FROM tr_order_detail od INNER JOIN ms_shoes ms ON ms.shoes_id = od.shoes_id
                GROUP BY ms.shoes_id, ms.shoes_name, ms.price ORDER BY sold DESC LIMIT 2");
            $bs_shoes = new shoes();
            foreach ($bs_rows as $bs) {
        ?>
        <div class="bs_box">

            <a href="<?php echo $base_url; ?>productsdetail/<?php echo (int)$bs['shoes_id']; ?>"><img src="<?php echo e(shoes_image_url($bs_shoes->maskot_image($bs['shoes_id']), true)); ?>" width="60" alt="" /></a>

            <h4><a href="<?php echo $base_url; ?>productsdetail/<?php echo (int)$bs['shoes_id']; ?>"><?php echo e($bs['shoes_name']); ?></a></h4>

            <p class="price">Rp. <?php echo number_format($bs['price'],0,",","."); ?></p>

            <div class="cleaner"></div>

        </div>
        <?php } ?>

        

       

    </div>

</div>