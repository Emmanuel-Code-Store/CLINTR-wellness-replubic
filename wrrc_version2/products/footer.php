<footer data-aos="fade-up" data-aos-duration="1500">
    <section>
        <div class="div_iv">
            <ul class="ulclass">
                <li class="liclass">Home</li>
                <li class="liclass">About Us</li>
               
            </ul>
        </div>

        <div class="div_iv subcribe_div" data-aos="fade-up" data-aos-duration="1400">
            <div class="shape_div"></div>
    <h2>Subcribe to our News</h2>

                        <div class="txtx_div">
                            <label>Email Address<span>*</span></label><br>
                            <input type="text" class="txtbx" name="subcribe_email" id="subcribe_email" required/><br>
							
                        </div>
                        <button class="subcribe_btn_dv" id="subcribe_btn_dv" onclick="mem_subscribe_onclick()">Subcribe <i class="fa fa-send"></i></button>
        </div>    
    </section>
    <section>
    
    <div class="div_iv icon_div">
            <p>Visit us at:</p>
            <i class="fa fa-facebook"></i>
            <i class="fa fa-instagram"></i>
            <i class="fa fa-twitter"></i>
            <i class="fa fa-youtube"></i>
        </div>
    </section>
    <section>
        <div class="bottom_div">
            Copyright <i class="fa fa-copyright"></i> 2022 esi All right reserved 
        </div>
    </section>
</footer>
		<script src="js/superplaceholder.js"></script> 

	<script>
superplaceholder({
			el: subcribe_email,
				sentences: [ 'Enter your Email here...', 'e.g wellness@gmail.com' ],
				options: {
				letterDelay: 80,
				loop: true,
				startOnFocus: false
			}
		});
    </script>

	<script>
superplaceholder({
			el: search,
				sentences: [ 'Enter your Fullname here...', 'e.g Wellness Republic Resource Concept' ],
				options: {
				letterDelay: 80,
				loop: true,
				startOnFocus: false
			}
		});
    </script>