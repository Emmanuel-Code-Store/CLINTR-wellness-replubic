<?php require_once ("control_page.php")?>  
<div class="view_details_overlay-div"></div>
<div class="view_details_content-div" data-aos="fade-up" data-aos-duration="1000">
    <div class="view_details_content-div_in">
        <h2>View Details</h2>
        <div class="close_btn" onclick="_close_panel()">X</div>
        <div class="view_details_content-div_in_content">
            <div class="view_details_content">
                <img src="admin/admin/connection/post_images/1.jpg"/>
                <img src="admin/admin/connection/post_images/2.jpg"/>
                <img src="admin/admin/connection/post_images/3.jpg"/>
                <img src="admin/admin/connection/post_images/4.jpg"/>
                <div class="view_details_content-div_in_content_btn_div">
                    <button class="view_details_button">Download Picture</button>
                </div>
            </div>
            <div class="view_details_content view_details_div_right">
                <ul class="view_details_ul">
                    <li class="view_details_li">Product Name:dafafffsdafdsfsa</li>
                    <li class="view_details_li">Product Price: 500,000</li>
                    <li class="view_details_li">Product Address: dafafffsdafdsfsa</li>
                    <li class="view_details_li">Product Quantity: 20</li>
                    <li class="view_details_li">Product Status:Available</li>
                    <li class="view_details_li">Product Type: Normal Offer</li>
                </ul>
				<div class="quantityDiv">
					<p class="cartCountReduce" onclick="reduceCartCount('<?php echo $post_id_nml_dsc ?>')">-</p>
					<p class="quantityCount" id="<?php echo $post_id_nml_dsc ?>">1</p>
					<p class="cartCountIncrease" onclick="increaseCartCount('<?php echo $post_id_nml_dsc ?>')">+</p>
				</div>
				
				<p class="productAddToCart" id="toastbtn" onclick="toastbtn()"><i class="fa fa-shopping-cart"></i> Add to Cart</p>
				<div class="fixedBodyDiv">			
				  <div class="toast " data-bs-animation="true" autohide="true" delay="1000">
					<div class="toast-header">
					  <strong class="me-auto">Alert!</strong>
					  <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
					</div>
					<div class="toast-body">
					  <p>Product Added to Cart</p>
					</div>
				  </div>
				</div>
                
                <div class="view_details_content-div_in_content_btn_div">
                    <?php
                    $urlencodedtext = "I am purchasing this product from your company. How can I purchase it Please!";
                ?>
                    <a href="https://wa.me/08164027116/?text=<?php echo $urlencodedtext ?>">
	<button class="view_details_button">Buy Now</button>
</a>
                </div>

            </div>
        </div>
        
</div>
</div>
<!-----------------START OF menu_mobile-view-div----------------------->    
        <div class="overlay-div" onclick="_close_menu()"></div>
        <div class="sidemenu-div">
            <ul>
                   <a href="./index.php"><li>Home</li></a>                 
                    <a href="about_us.php"><li>About Us</li></a>
                    
					<li class="main_li"  onclick=" _open_menu();" title="Add to cart"><i class="fa fa-"></i></li>
            </ul>
        </div>
<!-----------------END OF menu_mobile-view-div----------------------->
    <header data-aos="fade-up" data-aos-duration="1000">
	<a href="../"><div class="img_div">
		<img src="<?php echo $logo_pics ?>" class="headerImg">
	</div>
</a>
                <ul class="main_ul">
                    <li class="main_li mobile_view_btn" style="padding:0px 20px;" onclick=" _open_menu();" title="Menu"><i style="line-height: 50px;" class="fa fa-ellipsis-h"></i></li>
					<a href="alert"><li type="button" class="btn btn-primary position-relative main_li" style="padding:0px 20px; border:none;color:rgba(0,100, 0);">
					<i style="line-height: 50px;" class="fa fa-bell"></i>
					<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
						99+
						<span class="visually-hidden">unread messages</span>
					  </span>
					</li></a>
					<li class="main_li"  onclick=" _open_menu();" style="padding:0px 20px;" title="Add to cart"><i class="fa fa-shopping-cart"></i></li>
                    <a href="about_us.php"><li class="main_li">About Us</li></a>

                    <a href="./index.php"><li class="main_li">Home</li></a>

                </ul>
        </header>
 