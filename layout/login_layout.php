<div id="login_info" class="sidebar_box">
   <div style="padding:8px;">
     <div>Halo selamat Datang , </div> 
     <div><span id="customer_name_active">
          <?php if(isset($_SESSION["customer_name"])){?>
            <?php echo e($_SESSION["customer_name"]); ?>
          <?php } ?></span></div>
     <div>
       <a href="process/logout.php" style="margin-right:10px;">Log Out</a>
       <a href="index.php?customer_detail"> Profile User </a>
     </div>
   </div>
</div>

<div id="login_box" class="sidebar_box" >
            	<span class="bottom"></span>

                <h3>Login</h3>

         	

                <div id="login_form" class="content" style="width:222px;">

                <form action="javascript:" method="post" name="contact" onsubmit="$('#login_submit').click(); return false;">

                  <label> Username : </label>

                  <input type="text" name="username" id="username" value="" required class="required input_field" />

                  <div class="cleaner h10"></div>

                  <label> Password : </label>

                  <input type="password" name="password" required id="password" value="" class="required input_field" />

                  <div class="cleaner h10"></div>

                  <input class="submit_btn login" name="submit" id="login_submit" value="Login" type="button" style="float:left; margin-right:10px;">

                   <input class="submit_btn sign_up " id="submit" onClick="location.href='<?php echo $base_url;?>index.php?regis'" value="Sign Up" type="button" style="float:left; margin-right:10px;">

           

                </form>

                 <div class="cleaner h10"></div>

                 
                <div id="demo_login" style="border:1px dashed #999; background:#fff; padding:6px 8px; margin:0 0 10px; font-size:11px; line-height:16px;">
                  <strong>Demo</strong> &ndash; customer account<br />
                  Username: <code>demo</code><br />
                  Password: <code>demo1234</code><br />
                  <a href="javascript:" id="demo_fill" onclick="$('#username').val('demo'); $('#password').val('demo1234'); return false;">Fill in demo login</a>
                </div>

                <span id="login_error" class="error" style="color:#F00; display:none;" >

                Username/Password error!<br />please log in again..

                </span>

          

               </div>      

           

</div> 

