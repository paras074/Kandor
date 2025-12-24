
<footer class="footer">
	<div class="booking-block">
		<div class="container">
			<div class="col-12">
				<div class="booking-header-block">
					<div class="booking-block-inner">
						<h4>Want more wellness experiences in your area? Get updates and special offers from Kandor</h4>
						<div class="kandor-bottom-search">
							<form class="list_update_form" action="{{ url('/query_form') }}" method="post">
								@csrf
								<div class="update_form">
									<div class="filed_update_cstm">
										<div class="update_form_group_list">
											<input class="list_control" type="text" name="name" required placeholder="First Name" />
										</div>									   
										<div class="update_form_group_list">
											<input type="email" class="list_control" required name="email" placeholder="Email" />
										</div>                                     
										<button class="update_btnlist" >
											<input class="cstmadvancebtnserch" type="submit" name="submit" value="Sign Me Up" />
											<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
											</svg>
										</button>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="footer-block">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-5 col-12">
					<div class="footer-blocks">
						<div class="footer-mail-logo">
							<div class="footer-logo">
								<a href="">
									<img src="/assets/Kandor_images/k-logo.svg" alt="kandor logo">
								</a>
							</div>
							<div class="footer-mail">
								<h4>Get in touch</h4>
								<a href="mailto:hello@k.works">hello@k.works</a>  
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-3 col-md-4 col-12">
					<div class="footer-blocks">
						<h5>Support</h5>
							<div class="ft-links">
								<p>
									<a href="tel:+442039665819"><i class="fa-solid fa-phone"></i> +442039665819</a>
									<a href="mailto:usersupport@k.works"><i class="fa-solid fa-envelope"></i>usersupport@k.works</a>
									<a href="mailto:partnersupport@k.works"><i class="fa-solid fa-envelope"></i>partnersupport@k.works</a>
								</p>
						    </div>
					</div>
				</div>
				<div class="col-lg-3 col-md-3 col-12">
					<div class="footer-blocks">
						<h5>Kandor</h5>
						<ul>
							<li>
								<a href="#">Search</a>
							</li>
							<li>
								<a href="#">Categories</a>
							</li>
							<li>
								<a href="#">Referral programe</a>
							</li>
							<li>
								<a href="#">Privacy policy</a>
							</li>
							<li>
								<a href="#">Terms of service</a> 
							</li>
						</ul>
						
						<div class="social-block">
							<a target="blank" href="https://www.linkedin.com/company/kandorworks/"><i class="fa-brands fa-linkedin-in"></i></a>
							<a target="blank" href="https://www.instagram.com/k.works/"><i class="fa-brands fa-instagram"></i></a>
						</div>
					</div>
				</div>
			</div>
			<hr>
			<div class="row pb-5 align-items-center">
				<div class="col-md-6 col-12">
					<div class="kandor-copyrightlogo">
						<a href="">
							<img src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor logo">
						</a>
					</div>
				</div>
				<div class="col-md-6 col-12">
					<div class="kandor-copyright ">
						<p>kandor &copy; I {{date('Y')}} All rights reserved</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</footer>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.1.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script> -->
<script src="{{ url('/') }}/assets/Kandor_js/kandor-script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>		
<script src="{{ url('/') }}/assets/js/owl.carousel.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
$(window).scroll(function(){
    if ($(window).scrollTop() >= 200) {
        $('.search-middle-home').addClass('sticky');
      
    }
    else {
        $('.search-middle-home').removeClass('sticky');
       
    }
});
</script>	
<script>
$(document).ready(function() {
    $('.main-menu-toggle').click(function(e) {
        e.preventDefault();
        $(this).next('.dropdown-menu').stop(true, true).slideToggle(200);
    });

    $(document).click(function(e) {
        if (!$(e.target).closest('.mynav').length) {
            $('.dropdown-menu').slideUp(200);
        }
    });
});

</script>