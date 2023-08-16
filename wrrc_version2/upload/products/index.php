<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<?php require_once ("control_page.php")?>         
		<?php include 'reference_page.php'?>
		<?php require_once ("meta.php");?>
		 <title id="title"><?php echo $company_name ?> | Home Page</title>
    </head>
    <body>
		<?php include 'header.php' ?>
		<?php include 'config/connection.php'?>
		<?php include "config/product_query.php";?>
		<div id="back2Top" title="Back to top"  onclick="_back_to_top();">&#10148;</div>
		<?php include 'class.php' ?>
		<?php include 'response.php' ?>
		<?php $allnewClass-> _response_div(); ?>
		
		<div class="content_div">
			<div class="content_div_header">
				<ul class="category_div" data-aos="fade-up" data-aos-duration="1000">
					<li class="active_span">All</li>
					<li class="othr_spn">Laboratory Tool</li>
					<li class="othr_spn">Surgical Tool</li>
					<li class="mobile_list_span ft_btn_cls">More <i class="fa fa-chevron-right"></i></li>
					<li class="mobile_list_span2 ft_btn_cls"><i style="line-height: 40px;" class="fa fa-search"></i></li>
				</ul>
				<div class="txtbox_div" data-aos="fade-up" data-aos-duration="1300">
					<div class="txtbox_div_in">
						<input type="text" class="txtbx" placeholder="Search your products here..." name="search" id="search" required/> 
						<button>Search <i class="fa fa-search"></i></button>   
					</div> 
				</div>
			</div>	
				
			<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" data-aos="fade-up" data-aos-duration="1000">
				<div class="carousel-indicators">
					<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
					<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
					<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
				</div>
				<div class="carousel-inner">
					<div class="carousel-item active">
					  <img src="img/e1a.jpg" class="d-block w-100" alt="...">
					  <div class="darkLandingPage carousel-caption">
						<h5>Best Ecommerce platform in the world</h5>
						<p>We offer the best ecommerce platform in the world to our customers.</p>
					  </div>
					</div>
					<div class="carousel-item">
					  <img src="img/e1b.jpg" class="d-block w-100" alt="...">
					  <div class="darkLandingPage carousel-caption">
						<h5>Services at a high value</h5>
						<p>We offer the best service to our customers all over the world.</p>
					  </div>
					</div>
					<div class="carousel-item">
					  <img src="img/e1c.jpeg" class="d-block w-100" alt="...">
					  <div class="darkLandingPage carousel-caption">
						<h5>Global Sales</h5>
						<p>We aim to have customer in every household all around the globe.</p>
					  </div>
					</div>
				</div>
				<button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
					<span class="carousel-control-prev-icon" aria-hidden="true"></span>
					<span class="visually-hidden">Previous</span>
				</button>
				<button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
					<span class="carousel-control-next-icon" aria-hidden="true"></span>
					<span class="visually-hidden">Next</span>
				</button>
			</div>				


			<div class="featuredContent">
			  <h2 class="featuredItemsClass">Featured Items</h2>
				<div class="itemsUl">
					<div class="itemsListImgDiv" data-aos="fade-up" data-aos-duration="1000">
						<img class="itemsListImgDivImg" src="admin/admin/connection/post_images/7.jpg"/>	
					</div>
					<div class="itemsListImgDiv" data-aos="fade-up" data-aos-duration="1200">
						<img class="itemsListImgDivImg" src="admin/admin/connection/post_images/9.jpg"/>	
					</div>
					<div class="itemsListImgDiv" data-aos="fade-up" data-aos-duration="1300">
						<img class="itemsListImgDivImg" src="admin/admin/connection/post_images/15.jpg"/>	
					</div>
					<div class="itemsListImgDiv" data-aos="fade-up" data-aos-duration="1400">
						<img class="itemsListImgDivImg" src="admin/admin/connection/post_images/12.jpg"/>	
					</div>
					<div class="itemsListImgDiv" data-aos="fade-up" data-aos-duration="1400">
						<img class="itemsListImgDivImg" src="admin/admin/connection/post_images/3.jpg"/>	
					</div>
					<div class="itemsListImgDiv" data-aos="fade-up" data-aos-duration="1500">
						<img class="itemsListImgDivImg" src="admin/admin/connection/post_images/2.jpg"/>	
					</div>
				</div>
			</div>
	
			<div class="content">
				<div class="items">
					<div class="product_div" data-aos="fade-up" data-aos-duration="1000">
						<div class="special_offertitle">
							<p>SPECIAL OFFERS</p>
						</div>
						<div class="special_offer_div" data-aos="fade-up" data-aos-duration="1200">
							<?php $call_ecommerce_product_query -> _fetch_spec_offr_asc($conn);?>
						</div>
						<div class="dailydealstitle">
							<p>DAILY DEALS</p>
						</div>
						<?php $call_ecommerce_product_query -> _fetch_norml_offr_dsc($conn);?>
						<div class="special_offertitle">
							<p>SPECIAL OFFERS</p>
						</div>
						<div class="special_offer_div" data-aos="fade-up" data-aos-duration="1300">
							<?php $call_ecommerce_product_query -> _fetch_spec_offr_dsc($conn);?>
						</div>
						<div class="dailydealstitle">
							<p>DAILY DEALS</p>
						</div>
						<?php $call_ecommerce_product_query -> _fetch_norml_offr_asc($conn);?>
					
					</div>
				</div>
			</div>
		</div>
		<?php include 'footer.php' ?>
		
		<script type="text/javascript" src="js/aos.js"></script>
		<script>
		  AOS.init({
			easing: 'ease-in-out-sine'
		  });
		</script>	
		
		<script>
		function toastbtn() {
		  var toastElList = [].slice.call(document.querySelectorAll('.toast'))
		  var toastList = toastElList.map(function(toastEl) {
			return new bootstrap.Toast(toastEl)
		  })
		  toastList.forEach(toast => toast.show()) 
		  $('.fixedBodyDiv').fadeIn().delay(1000).fadeOut();
		}
		</script>
	
<aside class="cart">
  <div class="btn-cart-wrapper">
    <button class="btn-cart">
      <svg class="icon" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="192" height="192" fill="currentcolor" viewBox="0 0 256 256">
        <rect width="256" height="256" fill="none"></rect>
        <path d="M184,184H69.8L41.9,30.6A8,8,0,0,0,34.1,24H16" fill="none" stroke="currentcolor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path>
        <circle cx="80" cy="204" r="20" fill="none" stroke="currentcolor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></circle>
        <circle cx="184" cy="204" r="20" fill="none" stroke="currentcolor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></circle>
        <path d="M62.5,144H188.1a15.9,15.9,0,0,0,15.7-13.1L216,64H48" fill="none" stroke="currentcolor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path>
      </svg>
    </button>
    <div class="count"></div>
  </div>
  <div class="items-wrapper">
    <div class="empty-text">Your cart is empty</div>
    <div class="items"></div>
  </div>
</aside>

<!-- 
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/16327/gsap-latest-beta.min.js"></script>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/16327/CustomEase3.min.js"></script>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/16327/CustomBounce3.min.js"></script>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/16327/CustomWiggle3.min.js"></script>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/16327/InertiaPlugin.min.js"></script>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/16327/Draggable3.min.js"></script>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/16327/EasePack3.min.js"></script>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/16327/Flip.min.js"></script> -->

<script>

gsap.registerPlugin(Flip, CustomWiggle);

CustomWiggle.create("cartButtonWiggle", { wiggles: 8, type: "easeOut" });

const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
const pageItems = document.querySelector(".content .items");
const cart = document.querySelector(".cart");
const cartBtnWrapper = cart.querySelector(".btn-cart-wrapper");
const cartBtn = cart.querySelector(".btn-cart");
const cartCount = cart.querySelector(".count");
const cartItems = cart.querySelector(".items");
const cartEmptyText = cart.querySelector(".empty-text");

const setInCartClass = (item, inCart) => item.parentNode.classList.toggle('in-cart', inCart);
const setActiveItemClass = (item, isActive) => item.parentNode.classList.toggle('active', isActive);

const updateCart = (item) => {
  const hasItems = cartItems.children.length > 0;
  
  cartCount.innerText = hasItems ? cartItems.children.length : null;
  cartEmptyText.hidden = hasItems;
  cartItems.hidden = !hasItems;
}

const cartBtnAnimation = () => {
  gsap.timeline()
    .fromTo(cartBtn, { yPercent: 0, rotation: 0 },
    {
      duration: 0.9,
      ease: "cartButtonWiggle",
      yPercent: 20,
      rotation: -5,
      clearProps: 'all'
    })
    .fromTo(cartCount, { rotation: 0 }, {
      duration: 1.3,
      ease: "power4.out",
      rotation: 720,
      y: -30,
    }, "<")
    .to(cartCount, {
      duration: 0.8,
      ease: "elastic.out(1, 0.3)",
      y: 0,
      clearProps: 'all'
    }, "-=0.6");
}

const addToCart = (item) => {
  const state = Flip.getState(item);

  setInCartClass(item, true);
  setActiveItemClass(item, true);
  cartBtnWrapper.appendChild(item);

  Flip.from(state, {
    duration: reducedMotion ? 0 : 0.5,
    ease: "back.in(0.8)",
    onComplete: () => {
      setActiveItemClass(item, false);
      cartItems.appendChild(item);
      
      gsap.fromTo(item,
        { y: -12 },
        { 
          y: 0, 
          duration: reducedMotion ? 0 : 1,
          ease: "elastic.out(1, 0.3)"
        });
      
      updateCart(item);
      !reducedMotion && cartBtnAnimation();
    }
  });
};

const removeFromCart = (item) => {
  let state = Flip.getState(item);
    
  document.querySelector(`[data-product-id="${item.dataset.productId}"]`).appendChild(item);
  updateCart(item);
  setActiveItemClass(item, true);

  Flip.from(state, {
    duration: reducedMotion ? 0 : 0.5,
    ease: "power4.out",
    onComplete: () => {
      setActiveItemClass(item, false);
      setInCartClass(item, false);
    }
  });
};

pageItems.addEventListener("click", (e) => {
  if (e.target.classList.contains("btn-item")) {
    addToCart(e.target);
  }
});

cartItems.addEventListener("click", (e) => {
  if (e.target.classList.contains("btn-item")) {
    removeFromCart(e.target);
  }
});

cartBtn.addEventListener("click", () => cart.classList.toggle("open"));

</script>
	

    </body>
</html>