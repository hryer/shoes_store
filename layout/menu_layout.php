<div id="top_nav" class="ddsmoothmenu">

            <ul>

                <li><a href="<?php echo $base_url; ?>home" class="<?php if(isset($_GET['home'])){echo "selected";} ?>">Home</a></li>

                <li><a href="<?php echo $base_url; ?>products" class="<?php if(isset($_GET['products'])){echo "selected";} ?>">Products</a>

                    <ul>

                    

                        <?php
                            $menu_db = new database();
                            foreach ($menu_db->db_queryresult("SELECT brand_id, brand_name FROM ms_brand ORDER BY brand_name ASC") as $menu_brand) {
                        ?>
                        <li><a href="<?php echo $base_url; ?>index.php?products&amp;brand_id=<?php echo (int)$menu_brand['brand_id']; ?>"><?php echo e($menu_brand['brand_name']); ?></a></li>
                        <?php } ?>

                  </ul>

                </li>

                <li><a href="<?php echo $base_url; ?>about" class="<?php if(isset($_GET['about'])){echo "selected";} ?>">About</a>

                </li>

                <li><a href="<?php echo $base_url; ?>faqs" class="<?php if(isset($_GET['faqs'])){echo "selected";} ?>">FAQs</a></li>

                <li><a href="<?php echo $base_url; ?>contact" class="<?php if(isset($_GET['contact'])){echo "selected";} ?>">Contact Us</a></li>

            </ul>

            <br style="clear: left" />

     </div>

