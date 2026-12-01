<?php
include("../config/config.php");
include("../classes/utility.php");
include("../classes/database.php");
include("../classes/shoes.php");
include("../classes/brand.php");

shoes_session_start();
if(empty($_SESSION["admin"])){
  header("Location: index.php");
  exit;
}

// only known modules can be included
$admin_pages = array("brand", "product", "customer", "order", "user_group", "user_admin");
$admin_p = $_GET["p"] ?? "product";
if(!in_array($admin_p, $admin_pages, true)){
  $admin_p = "product";
}

// form posts (handled before any output so they can redirect)
if($_SERVER["REQUEST_METHOD"] === "POST" && $admin_p === "brand"){
  include($adminlayoutmodule_url . "brand_layout/brand_action.php");
}
?>
<!doctype html>

<html>

  <head>

    <meta charset="utf-8">

    <title>CMS</title>

    

    <link rel="stylesheet" type="text/css" href="<?php echo $base_url; ?>css/cmsstyle.css">

    <link rel="stylesheet" type="text/css" href="<?php echo $base_url; ?>css/ui-lightness/jquery-ui.css">

    
  </head>

    

  <body>
    <img src="<?php echo $base_url; ?>asset/loader.gif" id="theloading" alt="">
    <div id="cmswrapper">

      <div id="header">

        <!--- start header -->

         <div id="leftheader">

         <img src="<?php echo $base_url; ?>images/templatemo_logo.png" width="166" height="24"> </div>

         <div id="rightheader">

           Welcome <span id="activeuser"><?php echo e($_SESSION["admin"]); ?></span><br><a href="<?php echo $base_url; ?>" target="_blank">View Store</a>&nbsp;|&nbsp; <a href="config/logout_process.php">logout</a>

         </div>

        <!--- end header -->

      </div>

      <div id="headerseparator"></div>

      <div id="content">

       <!--- start content -->

        <div id="leftcontent">

         <!--- start Left Content -->

           <ul class="menuwrapper">

              <li class="menuitem">

                <a class="menuitemlink menuitemlinkiconoff" href="javascript:">Products</a>

                <ul class="submenuitem">
                    <li><a href="admin.php?p=brand">Brands</a></li>
                    <li><a href="admin.php?p=product">Products</a></li>

                </ul>

              </li>

              

              <li class="menuitem">

                <a class="menuitemlink menuitemlinkiconoff" href="javascript:">Customer</a>

                <ul class="submenuitem">

                    <li><a href="admin.php?p=customer">Customer</a></li>

                   

                </ul>

              </li>

              

              

              

              <li class="menuitem">

                <a class="menuitemlink menuitemlinkiconoff" href="javascript:">Transaction</a>

                <ul class="submenuitem">

                    <li><a href="admin.php?p=order">Order </a></li>

                </ul>

              </li>

              <li class="menuitem">

                <a class="menuitemlink menuitemlinkiconoff" href="javascript:">Admin</a>

                <ul class="submenuitem">

                    <li><a href="admin.php?p=user_group">Admin Group</a></li>

                    <li><a href="admin.php?p=user_admin">Admin List</a></li>

                </ul>

              </li>

              <li class="menuitem" hidden=true>

                <a class="menuitemlink menuitemlinkiconoff" href="javascript:">Item 5</a>

                <ul class="submenuitem">

                    <li><a href="">Submenuitem 1</a></li>

                    <li><a href="">Submenuitem 2</a></li>

                </ul>

              </li>

           </ul>

         <!--- end Left Content-->

        </div>

        <div id="rightcontent">

         <!--- start Right Content -->
           <?php
		    include($adminlayoutmodule_url . $admin_p . "_layout/" . $admin_p . "_content.php");
		    ?>
         <!--- end Right Content -->

        </div>

       <!--- end content --> 

      </div>

      <div id="footer">

        <!--- start footer -->

        

        <!--- end footer -->

      </div>

    </div> 
    <script type="text/javascript" language="javascript" src="<?php echo $base_url; ?>js/jquery-1.9.1.js"></script>

    <script type="text/javascript" language="javascript" src="<?php echo $base_url; ?>js/jquery-ui.js"></script> 
    <script type="text/javascript" language="javascript" src="<?php echo $base_url; ?>js/dropdownmenu.js"></script>

    <script type="text/javascript" language="javascript">

      function showshoes(){
        $.ajax({
          type:"POST",
          url:"<?php echo $base_url; ?>serviceforajax/showshoesadmin.php",
          beforeSend:function(){
            $("#theloading").fadeIn(1000);
          },
          success:function(data){
            $("#theloading").fadeOut(1000);
            $("#datalisttable tbody").html(data);
            
            $(".linkedit").click(function(){
              $("#dataformplaceholder").fadeIn(1500);
              $("#editshoes").show();
              $("#addshoes").hide();
              $("#field_upload").show();
              $("#dataformplaceholder h2").html("Edit Product");

              var distance = Math.round($("#dataformplaceholder").offset().top-$("body").offset().top);
              
              filldatashoesedit($(this).attr("shoes-id"));
              
              $("html,body").animate({
                scrollTop:distance
              },2000);
            });

            $(".linkdelete").click(function(){
              var yesno;
              yesno = window.confirm("Are you sure to delete this shoes?");

              if(yesno==true){
                  deleteshoes($(this).attr("shoes-id"));
              }
             
            });
          }


        });
      }

      function filldatashoesedit(shoes_id){
        $.ajax({
          type:"POST",
          url:"<?php echo $base_url; ?>serviceforajax/showdatashoesedit.php",
          data:{shoes_id: shoes_id},
          dataType:"json",
          beforeSend:function(){
            $("#theloading").fadeIn(1000);
          },
          success:function(dataedit){
            $("#theloading").fadeOut(1000);
            $("#shoes_name").val(dataedit.shoes_name);
            $("#shoes_id").val(dataedit.shoes_id);
            $("#brand_id").val(dataedit.brand_id);
            $("#price").val(dataedit.price);
            $("#stock").val(dataedit.stock);
            $("#desc").val(dataedit.description);
            $("#currentimage").html(dataedit.image ? '<img src="' + dataedit.image + '" width="120" alt="">' : '');

          }
        });
      }

      function deleteshoes(shoes_id){
        $.ajax({
          type:"POST",
          url:"<?php echo $base_url; ?>serviceforajax/deleteshoes.php",
          data:{shoes_id: shoes_id},
          beforeSend: function(){
            $("#theloading").fadeIn(1000);
          },
          success:function(data){
            showshoes();
          }

        });
      }

      function formvalidationshoes(){
        if($("#shoes_name").val()==""){
          alert("Please fill Shoes Name");
          $("#shoes_name").focus();
          return false;
        }

        if($("#brand_id").val()==""){
          alert("Please select Category / Brand");
          $("#brand_id").focus();
          return false;
        }


        if($("#price").val()==""){
          alert("Please fill price");
          $("#price").focus();
          return false;
        }


        if($("#stock").val()==""){
          alert("Please fill stock");
          $("#stock").focus();
          return false;
        }


        if($("#desc").val()==""){
          alert("Please fill description");
          $("#desc").focus();
          return false;
        }


        if($("#brand_id").val()==""){
          alert("Please select Category / Brand");
          $("#brand_id").focus();
          return false;
        }

        return true;

      }

      function clearformshoes(){
        $("#shoes_name").val("");
        $("#brand_id").val("");
        $("#price").val("");
        $("#stock").val("");
        $("#desc").val("");
        $("#shoes_image").val("");
        $("#currentimage").html("");
      }
      $(document).ready(function(){
        
        dropdownmenu();

        //hide dataformplaceholder
        $("#dataformplaceholder").not(".always-visible").hide();

        // only the product page is driven by ajax
        if($("#addshoes").length == 0){
          return;
        }

        // nampilin data shoes
        showshoes();

        $(".add_data").click(function(){
            clearformshoes();
            $("#addshoes").show();
            $("#editshoes").hide();
            $("#field_upload").hide();
            $("#dataformplaceholder").fadeIn(1000);
            $("#dataformplaceholder h2").html("Add Product");

            var distance;
            distance = Math.round($('#dataformplaceholder').offset().top - $('body').offset().top);
            $('html,body').animate({scrollTop : distance},2000);

        });

        // tambah event untuk tag idshoes
        $("#addshoes").click(function(){

          if(formvalidationshoes() == true){
            $.ajax({
              type:"POST",
              url:"<?php echo $base_url ?>serviceforajax/addshoes.php",
              data:{shoes_name: $("#shoes_name").val(), brand_id: $("#brand_id").val(), price: $("#price").val(), stock: $("#stock").val(), description: $("#desc").val()},
              beforeSend:function(){
                $("#theloading").fadeIn(1000);
              },
              success:function(res){
                $("#theloading").fadeOut(1000);
                if(res.indexOf("success") < 0){ alert(res); return; }
                showshoes(); 
                clearformshoes();
                $("#dataformplaceholder").fadeOut(1000);
                $("html,body").animate({scrollTop : 0},2000);           
              }
            });
          }

        });

        $("#uploadimage").click(function(){
          var file = $("#shoes_image")[0].files[0];
          if(!file){
            alert("Please choose an image first");
            return;
          }
          var fd = new FormData();
          fd.append("shoes_id", $("#shoes_id").val());
          fd.append("shoes_image", file);
          $.ajax({
            type:"POST",
            url:"<?php echo $base_url; ?>serviceforajax/uploadshoesimage.php",
            data:fd,
            processData:false,
            contentType:false,
            dataType:"json",
            beforeSend:function(){
              $("#theloading").fadeIn(1000);
            },
            success:function(res){
              $("#theloading").fadeOut(1000);
              if(res.ok){
                $("#currentimage").html('<img src="' + res.image + '" width="120" alt="">');
                $("#shoes_image").val("");
              }else{
                alert(res.error);
              }
            },
            error:function(){
              $("#theloading").fadeOut(1000);
              alert("Upload failed");
            }
          });
        });

        $("#editshoes").click(function(){
          if(formvalidationshoes() == true){
              $.ajax({
                type:"POST",
                url:"<?php echo $base_url; ?>serviceforajax/editshoes.php",
                data:{shoes_id: $("#shoes_id").val(), shoes_name: $("#shoes_name").val(), brand_id: $("#brand_id").val(), price: $("#price").val(), stock: $("#stock").val(), description: $("#desc").val()},
                beforeSend:function(){
                  $("#theloading").fadeIn(1500);
                },
                success:function(){
                  $("#theloading").fadeOut(1500);
                  showshoes();
                  clearformshoes();
                  $("#dataformplaceholder").fadeOut(1000);
                  $("html,body").animate({scrollTop : 0},2000); 
                }
              });
          }
        });


      });

    </script>
	
  </body>

</html>