 <?php   require_once('config/connection.php');
require_once('config/session.php');
?>

<footer>
	<section>
	<div class="footer_div_in">

		<div class="footer_div_in_top" data-aos="fade-up" data-aos-duration="1000">
			<div class="footer_img_txt_div">
			<img src="<?php echo $logo_pics ?>" data-aos="flip-left" data-aos-duration="1500"/>
			<h2>Wellness Republic Resource Concept</h2>
			<h2 id="ft_mb_vw">Wellness Republic<br> Resource Concept</h2>
			</div>
			<div class="footer_text_div">
				<p>179 (First Floor) Bagbose Street,<br> by Oshodi Street,<br> Lagos Island, Lagos.</p>
				<p>Visit Us at:</p> 
				<ul class="footer_ul">
					<a href="<?php echo $whatsapp_link ?>"><li id="footer_ul" title="WhatsApp"><i class="fa fa-whatsapp"></i></li></a>
					<a href="<?php echo $facebook_link ?>"><li id="footer_ul" title="Facebook"><i class="fa fa-facebook"></i></li></a>
					<a href="<?php echo $instagram_link ?>"><li id="footer_ul" title="Instagram"><i class="fa fa-instagram"></i></li></a>
					<a href="<?php echo $twitter_link ?>"><li id="footer_ul" title="Twitter"><i class="fa fa-twitter"></i></li></a>
					
				</ul>
				<ul class="footer_ul_no">
					<a href="mailto:admin@wellnessrepublic.org"><li id="footer_ul_no">admin@wellnessrepublic.org</li></a>
					<li id="footer_ul_no" style="margin-top:10px;">Or <i class="fa fa-phone"></i> <a href="tel:+234 (0) 816 402 7116">+234 (0)8164027116</a> , <a href="tel:+234 (0) 818 491 2292">+234 (0)8184912292</a></li>
				</ul>
			</div>
		</div>

		<div class="footer_div_in_top" id="dsk_vw_id" data-aos="fade-up" data-aos-duration="1000">
			<h3>Contact Us</h3>
			<p>Sign Up to keep up to date with Wellness Republic Resource Concept</p>
				
				<div class="footer_txt_div">
				<label>Fullname<span>*</span></label>
				<input type="text" name="fullname" id="fullname" class="textbox" placeholder="Enter your fullname here.." required/>
				</div>

				<div class="footer_txt_div">
				<label>Email<span>*</span></label>
				<input type="email" name="email" id="email" class="textbox" placeholder="Enter your Email to Subscribe to our news letter.." required/>
				</div>

				<label>Message<span>*</span></label>
				<textarea name="textarea" id="textarea" class="textarea" placeholder="Type your message here..." required></textarea>
				

				<button id="sub_btn" onclick="mem_sub_onclick();" type="button"><i class="fa fa-check"></i> Send</button>
			
			
			<div class="footer_img_div">
			<!--<a href="https://play.google.com"><img src="img/playstore.png"/></a>-->
			</div>
		</div>
	</div>
	</section>
</footer>



<script type="text/javascript" src="js/aos.js"></script>
    <script>
		    
      AOS.init({
        easing: 'ease-in-out-sine'
      });
	  
</script>
<script src="js/superplaceholder.js"></script> 

<script>
superplaceholder({
		el: fullname,
			sentences: [ 'Enter your fullname here', 'e.g Wellness Resource' ],
			options: {
			letterDelay: 80,
			loop: true,
			startOnFocus: false
		}
	});

</script>
	

	<script>
superplaceholder({
			el: email,
				sentences: [ 'Enter your Email Address', 'e.g wellnesrepublicresourceconcept@gmail.com', 'info@wrrc.com.ng' ],
				options: {
				letterDelay: 80,
				loop: true,
				startOnFocus: false
			}
		});

    </script>

<script>
superplaceholder({
		el: textarea,
			sentences: [ 'Type your message here.....' ],
			options: {
			letterDelay: 80,
			loop: true,
			startOnFocus: false
		}
	});

</script>

	
	<script>
		function nonstop_type(){
			const textEl = document.querySelector('.text')

			const words = ['Talk to qualified doctors on- demand and on-time', 'At Wellness Republic Resource Concept'].map(word => word + '.')

			let wordIndex = 0
			let charIndex = 0

			let addingChars = true
			let shouldWait = false

			let currentWord = words[wordIndex]

			const updateCurrWord = () => {
				wordIndex++

				if (wordIndex === words.length) wordIndex = 0

				currentWord = words[wordIndex]
			}

			const addChar = () => {
				let currChar = currentWord[charIndex]

				const char = document.createElement('span')

				char.innerText = currChar
				char.classList.add('char')

				textEl.appendChild(char)

				charIndex++

				if (charIndex === currentWord.length) {
					charIndex--
					addingChars = false
					shouldWait = true
				}
			}

			const removeChar = () => {
				const char = textEl.lastElementChild

				textEl.removeChild(char)

				charIndex--

				if (charIndex < 0) {
					charIndex++
					addingChars = true
					updateCurrWord()
				}
			}

			const runTypewriter = () => {
				const operation = addingChars ? addChar : removeChar

				operation()

				let timeout = addingChars ? 100 : 90

				if (shouldWait) {
					timeout = 1000
					shouldWait = false
				}

				setTimeout(runTypewriter, timeout)
			}


			setTimeout(runTypewriter, 1500)

		}

            var i=0;
			var ii=0;
            var txt1 = 'Your Health';
			var txt2 = 'At Your Fingertips';
            var speed = 90;

            function typeWriter(){
                if (i <= 29) 
                {
					if(i <= txt1.length){
                    document.getElementById("demo1").innerHTML += txt1.charAt(i); 
                    i++;
					}
					else{
						document.getElementById("demo2").innerHTML += txt2.charAt(ii); 
						i++;
						ii++;
					}
					setTimeout(typeWriter, speed);	
                }
			
            }
			window.onload =typeWriter();
			 nonstop_type();
            </script>
