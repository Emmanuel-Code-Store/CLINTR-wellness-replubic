<?php 
    class ecommerce_product_query{

        function _fetch_spec_offr_asc($conn){
             $s_query_asc=mysqli_query($conn,"SELECT post_tab.post_id, post_tab.post_title, post_tab.post_content, post_tab.quantity, post_tab.real_price, post_tab.post_pics1,post_tab.post_pics2,post_tab.post_pics3,post_tab.post_pics4,  post_tab.post_status_id,post_status_tab.post_status_value,offer_category_tab.offer_category_id,product_category_tab.product_category_id, post_tab.post_date FROM post_tab,post_status_tab,offer_category_tab,product_category_tab WHERE post_status_tab.post_status_id = post_tab.post_status_id AND offer_category_tab.offer_category_id = post_tab.offer_category_id AND product_category_tab.product_category_id = post_tab.product_category_id AND post_tab.offer_category_id='spoffr' ORDER BY post_tab.post_date ASC LIMIT 5")or die ('cannot select post!');
				$count = 0;
			   while($s_sel_asc=mysqli_fetch_array($s_query_asc)){
                $post_id_asc=$s_sel_asc['post_id'];
                $post_title_asc=$s_sel_asc['post_title'];
                $post_content_asc=$s_sel_asc['post_content'];
                $quantity_asc=$s_sel_asc['quantity'];
                $real_price_asc=$s_sel_asc['real_price'];
                $post_status_value_asc=$s_sel_asc['post_status_value'];
                $post_pics1_asc=$s_sel_asc['post_pics1'];
				$count++;
                ?>
                <div class="special_offer">
                    <div class="special_offer_img_div">
                        <img src="admin/admin/connection/post_images/<?php echo $post_pics1_asc ?>"/>
                    </div>
                    <p><label class="product_tag">Price: </label><?php echo $real_price_asc ?></p>
                    <p><label class="product_tag">Product Name: </label> <?php echo $post_title_asc ?></p>
                    <p><label class="product_tag">Quantity: </label> <?php echo $quantity_asc ?></p>
                    <p><label class="product_tag">Status:</label> <?php echo $post_status_value_asc ?></p>
					<div class="quantityDiv">
					<p class="cartCountReduce" onclick="reduceCartCount('<?php echo $post_id_asc ?>')">-</p>
					<p class="quantityCount" id="<?php echo $post_id_asc ?>">1</p>
					<p class="cartCountIncrease" onclick="increaseCartCount('<?php echo $post_id_asc ?>')">+</p>
				</div>
						
			<div class="addtocartParetnDiv">
		<p class="productAddToCart"><i class="fa fa-shopping-cart"></i> Add to Cart</p>
		<div class="item" data-product-id="z<?php echo $count ?>">
				<img class="btn-item imgclssselect" data-product-id="z<?php echo $count ?>" id="toastbtn" onclick="toastbtn()" src="admin/admin/connection/post_images/<?php echo $post_pics1_asc ?>"/>
		</div>
	</div>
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
                    <p onclick="_show_this()" class="view_btn_cls"><i class="fa fa-eye"></i> View Details</p>
                    <div class="tag_div"><p>Special Offer</p></div>
                </div>

        <?php 
        }  
        }

        function _fetch_spec_offr_dsc($conn){
            $s_query_dsc=mysqli_query($conn,"SELECT post_tab.post_id, post_tab.post_title, post_tab.post_content, post_tab.quantity, post_tab.real_price, post_tab.post_pics1,post_tab.post_pics2,post_tab.post_pics3,post_tab.post_pics4,  post_tab.post_status_id,post_status_tab.post_status_value,offer_category_tab.offer_category_id,product_category_tab.product_category_id, post_tab.post_date FROM post_tab,post_status_tab,offer_category_tab,product_category_tab WHERE post_status_tab.post_status_id = post_tab.post_status_id AND offer_category_tab.offer_category_id = post_tab.offer_category_id AND product_category_tab.product_category_id = post_tab.product_category_id AND post_tab.offer_category_id='spoffr' ORDER BY post_tab.post_date DESC LIMIT 5")or die ('cannot select post status!');
			$count=0;
                while($s_sel_dsc=mysqli_fetch_array($s_query_dsc)){
                $post_id_dsc=$s_sel_dsc['post_id'];
                $post_title_dsc=$s_sel_dsc['post_title'];
                $post_content_dsc=$s_sel_dsc['post_content'];
                $quantity_dsc=$s_sel_dsc['quantity'];
                $real_price_dsc=$s_sel_dsc['real_price'];
                $post_status_value_dsc=$s_sel_dsc['post_status_value'];
                $post_pics1_dsc=$s_sel_dsc['post_pics1'];
				$count++;
                ?>
				
                <div class="special_offer">
                    <div class="special_offer_img_div">
                        <img src="admin/admin/connection/post_images/<?php echo $post_pics1_dsc ?>"/>
                    </div>
                    <p><label class="product_tag">Price: </label><?php echo $real_price_dsc ?></p>
                    <p><label class="product_tag">Product Name: </label> <?php echo $post_title_dsc ?></p>
                    <p><label class="product_tag">Quantity: </label> <?php echo $quantity_dsc ?></p>
                    <p><label class="product_tag">Status:</label> <?php echo $post_status_value_dsc ?></p>
					<div class="quantityDiv">
					<p class="cartCountReduce" onclick="reduceCartCount('<?php echo $post_id_dsc ?>')">-</p>
					<p class="quantityCount" id="<?php echo $post_id_dsc ?>">1</p>
					<p class="cartCountIncrease" onclick="increaseCartCount('<?php echo $post_id_dsc ?>')">+</p>
				</div>
						
			<div class="addtocartParetnDiv">
		<p class="productAddToCart"><i class="fa fa-shopping-cart"></i> Add to Cart</p>
		<div class="item" data-product-id="y<?php echo $count ?>">
				<img class="btn-item imgclssselect" data-product-id="y<?php echo $count ?>" id="toastbtn" onclick="toastbtn()" src="admin/admin/connection/post_images/<?php echo $post_pics1_dsc ?>"/>
		</div>
	</div>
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
                    <p onclick="_show_this()" class="view_btn_cls"><i class="fa fa-eye"></i> View Details</p>
                    <div class="tag_div"><p>Special Offer</p></div>
                </div>
            
        <?php 
        }  
        }
        function _fetch_norml_offr_asc($conn){
            $s_query_nml_asc=mysqli_query($conn,"SELECT post_tab.post_id, post_tab.post_title,post_tab.post_product_address, post_tab.post_content, post_tab.quantity, post_tab.real_price, post_tab.post_pics1,post_tab.post_pics2,post_tab.post_pics3,post_tab.post_pics4,  post_tab.post_status_id,post_status_tab.post_status_value,offer_category_tab.offer_category_id,product_category_tab.product_category_id, post_tab.post_date FROM post_tab,post_status_tab,offer_category_tab,product_category_tab WHERE post_status_tab.post_status_id = post_tab.post_status_id AND offer_category_tab.offer_category_id = post_tab.offer_category_id AND product_category_tab.product_category_id = post_tab.product_category_id AND post_tab.offer_category_id='normloffr' ORDER BY post_tab.post_date ASC LIMIT 2")or die ('cannot select post status!');
			$count=0;
                while($s_sel_nml_asc=mysqli_fetch_array($s_query_nml_asc)){
                $post_id_nml_asc=$s_sel_nml_asc['post_id'];
                $post_title_nml_asc=$s_sel_nml_asc['post_title'];
                $post_content_nml_asc=$s_sel_nml_asc['post_content'];
                $quantity_nml_asc=$s_sel_nml_asc['quantity'];
                $real_price_nml_asc=$s_sel_nml_asc['real_price'];
                $post_status_value_nml_asc=$s_sel_nml_asc['post_status_value'];
                $post_pics1_nml_asc=$s_sel_nml_asc['post_pics1'];
                $post_pics2_nml_asc=$s_sel_nml_asc['post_pics2'];
                $post_pics3_nml_asc=$s_sel_nml_asc['post_pics3'];
                $post_pics4_nml_asc=$s_sel_nml_asc['post_pics4'];
				$count++;
                ?>
             <div class="each_product_div">
            <div class="each_product_div_div_in">
            <div class="each_product_div_div_in_img_div">
                <img class="each_product_div_img" src="admin/admin/connection/post_images/<?php echo $post_pics1_nml_asc ?>"/>
                <img class="each_product_div_img" src="admin/admin/connection/post_images/<?php echo $post_pics2_nml_asc ?>"/>
                <img class="each_product_div_img" src="admin/admin/connection/post_images/<?php echo $post_pics3_nml_asc ?>"/>
                <img class="each_product_div_img" src="admin/admin/connection/post_images/<?php echo $post_pics4_nml_asc ?>"/>
            </div>
</div>
            <div class="each_product_div_div_in">
                <div class="each_product_div_div_in_content">
                <h2><?php echo $post_title_nml_asc ?></h2>
                <p>Snagotedo, Lekki Lagos</p>
                <p class="product_tag">Details:</p>
                <p><?php echo $post_content_nml_asc ?></p>
				<div class="quantityDiv">
					<p class="cartCountReduce" onclick="reduceCartCount('<?php echo $post_id_nml_asc ?>')">-</p>
					<p class="quantityCount" id="<?php echo $post_id_nml_asc ?>">1</p>
					<p class="cartCountIncrease" onclick="increaseCartCount('<?php echo $post_id_nml_asc ?>')">+</p>
				</div>
			
			<div class="addtocartParetnDiv">
		<p class="productAddToCart"><i class="fa fa-shopping-cart"></i> Add to Cart</p>
		<div class="item" data-product-id="a<?php echo $count ?>">
				<img class="btn-item imgclssselect" data-product-id="a<?php echo $count ?>" id="toastbtn" onclick="toastbtn()" src="admin/admin/connection/post_images/<?php echo $post_pics1_nml_asc ?>"/>
		</div>
	</div>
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
				
                <button class="view_btn view_btn_cls" onclick="_show_this()"><i class="fa fa-eye"></i> View Details</button>
            </div>
            </div>
        </div>
    
        <?php 
        }   
        }
        function _fetch_norml_offr_dsc($conn){
            $s_query_nml_asc=mysqli_query($conn,"SELECT post_tab.post_id, post_tab.post_title,post_tab.post_product_address, post_tab.post_content, post_tab.quantity, post_tab.real_price, post_tab.post_pics1,post_tab.post_pics2,post_tab.post_pics3,post_tab.post_pics4,  post_tab.post_status_id,post_status_tab.post_status_value,offer_category_tab.offer_category_id,product_category_tab.product_category_id, post_tab.post_date FROM post_tab,post_status_tab,offer_category_tab,product_category_tab WHERE post_status_tab.post_status_id = post_tab.post_status_id AND offer_category_tab.offer_category_id = post_tab.offer_category_id AND product_category_tab.product_category_id = post_tab.product_category_id AND post_tab.offer_category_id='normloffr' ORDER BY post_tab.post_date DESC LIMIT 2")or die ('cannot select post status!');
			$count=0;
                while($s_sel_nml_dsc=mysqli_fetch_array($s_query_nml_asc)){
                $post_id_nml_dsc=$s_sel_nml_dsc['post_id'];
                $post_title_nml_dsc=$s_sel_nml_dsc['post_title'];
                $post_content_nml_dsc=$s_sel_nml_dsc['post_content'];
                $quantity_nml_dsc=$s_sel_nml_dsc['quantity'];
                $real_price_nml_dsc=$s_sel_nml_dsc['real_price'];
                $post_status_value_nml_asc=$s_sel_nml_dsc['post_status_value'];
                $post_pics1_nml_dsc=$s_sel_nml_dsc['post_pics1'];
                $post_pics2_nml_dsc=$s_sel_nml_dsc['post_pics2'];
                $post_pics3_nml_dsc=$s_sel_nml_dsc['post_pics3'];
                $post_pics4_nml_dsc=$s_sel_nml_dsc['post_pics4'];
				$count++;
                ?>
             <div class="each_product_div">
            <div class="each_product_div_div_in">
            <div class="each_product_div_div_in_img_div">
                <img class="each_product_div_img" src="admin/admin/connection/post_images/<?php echo $post_pics1_nml_dsc ?>"/>
                <img class="each_product_div_img" src="admin/admin/connection/post_images/<?php echo $post_pics2_nml_dsc ?>"/>
                <img class="each_product_div_img" src="admin/admin/connection/post_images/<?php echo $post_pics3_nml_dsc ?>"/>
                <img class="each_product_div_img" src="admin/admin/connection/post_images/<?php echo $post_pics4_nml_dsc ?>"/>
            </div>
</div>
            <div class="each_product_div_div_in">
                <div class="each_product_div_div_in_content">
                <h2><?php echo $post_title_nml_dsc ?></h2>
                <p>Snagotedo, Lekki Lagos</p>
                <p class="product_tag">Details:</p>
                <p><?php echo $post_content_nml_dsc ?></p>
				<div class="quantityDiv">
					<p class="cartCountReduce" onclick="reduceCartCount('<?php echo $post_id_nml_dsc ?>')">-</p>
					<p class="quantityCount" id="<?php echo $post_id_nml_dsc ?>">1</p>
					<p class="cartCountIncrease" onclick="increaseCartCount('<?php echo $post_id_nml_dsc ?>')">+</p>
				</div>
				
					<div class="addtocartParetnDiv">
		<p class="productAddToCart"><i class="fa fa-shopping-cart"></i> Add to Cart</p>
		<div class="item" data-product-id="b<?php echo $count ?>">
				<img class="btn-item imgclssselect" data-product-id="b<?php echo $count ?>" id="toastbtn" onclick="toastbtn()" src="admin/admin/connection/post_images/<?php echo $post_pics1_nml_dsc ?>"/>
		</div>
	</div>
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
                <button class="view_btn view_btn_cls" onclick="_show_this()"><i class="fa fa-eye"></i> View Details</button>
            </div>
            </div>
        </div>
    
        <?php 
        }   
        }
  
  }  
  $call_ecommerce_product_query= new ecommerce_product_query();
?>
