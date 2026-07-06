
	<!-- Start Footer Area -->
	<footer class="footer">
		<!-- Footer Top -->
		<div class="footer-top section">
			<div class="container">
				<div class="row">
					<div class="col-lg-5 col-md-6 col-12">
						<!-- Single Widget -->
						<div class="single-footer about">
							<div class="logo">
								<a href="{{route('home')}}"><img src="{{asset(settings('white_logo','backend/img/logo2.png'))}}" alt="#"></a>
							</div>
							<p class="text"> {{settings('short_des')}}</p>
							<p class="call">{{__('Got Question?')}} {{__('Call us 24/7')}}<span><a href="tel:123456789">{{settings('phone')}}</a></span></p>
						</div>
						<!-- End Single Widget -->
					</div>
					<div class="col-lg-2 col-md-6 col-12">
						<!-- Single Widget -->
						<div class="single-footer links">
							<h4>{{__('Information')}}</h4>
							<ul>
								<li><a href="{{route('about-us')}}">{{__('About Us')}}</a></li>
								<li><a href="#">{{__('Faq')}}</a></li>
								<li><a href="#">{{__('Terms & Conditions')}}</a></li>
								<li><a href="{{route('contact')}}">{{__('Contact Us')}}</a></li>
								<li><a href="#">{{__('Help')}}</a></li>
							</ul>
						</div>
						<!-- End Single Widget -->
					</div>
					<div class="col-lg-2 col-md-6 col-12">
						<!-- Single Widget -->
						<div class="single-footer links">
							<h4>{{__('Customer Service')}}</h4>
							<ul>
								<li><a href="#">{{__('Payment Methods')}}</a></li>
								<li><a href="#">{{__('Money-back')}}</a></li>
								<li><a href="#">{{__('Returns')}}</a></li>
								<li><a href="#">{{__('Shipping')}}</a></li>
								<li><a href="#">{{__('Privacy Policy')}}</a></li>
							</ul>
						</div>
						<!-- End Single Widget -->
					</div>
					<div class="col-lg-3 col-md-6 col-12">
						<!-- Single Widget -->
						<div class="single-footer social">
							<h4>{{__('Get In Touch')}}</h4>
							<!-- Single Widget -->
							<div class="contact">
								<ul>
									<li>{{settings('address')}}</li>
									<li>{{settings('email')}}</li>
									<li>{{settings('phone')}}</li>
								</ul>
							</div>
							<!-- End Single Widget -->
{{--							<div class="sharethis-inline-follow-buttons"></div>--}}
						</div>
						<!-- End Single Widget -->
					</div>
				</div>
			</div>
		</div>
		<!-- End Footer Top -->
		<div class="copyright">
			<div class="container">
				<div class="inner">
					<div class="row">
						<div class="col-lg-6 col-12">
							<div class="left">
								<p>{{__('Copyright ©')}} {{date('Y')}} <a href="#" target="_blank">{{__('Gamal Alqadi')}}</a>  -  {{__('All Rights Reserved')}}.</p>
							</div>
						</div>
						<div class="col-lg-6 col-12">
							<div class="right">
								<img src="{{asset('backend/img/payments.png')}}" alt="#">
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</footer>
	<!-- /End Footer Area -->

	<!-- Jquery -->
    <script src="{{asset('frontend/js/jquery.min.js')}}"></script>
    <script src="{{asset('frontend/js/jquery-migrate-3.0.0.js')}}"></script>
	<script src="{{asset('frontend/js/jquery-ui.min.js')}}"></script>
	<!-- Popper JS -->
	<script src="{{asset('frontend/js/popper.min.js')}}"></script>
	<!-- Bootstrap JS -->
	<script src="{{asset('frontend/js/bootstrap.min.js')}}"></script>
	<!-- Color JS -->
	<script src="{{asset('frontend/js/colors.js')}}"></script>
	<!-- Slicknav JS -->
	<script src="{{asset('frontend/js/slicknav.min.js')}}"></script>
	<!-- Magnific Popup JS -->
	<script src="{{asset('frontend/js/magnific-popup.js')}}"></script>
	<!-- Waypoints JS -->
	<script src="{{asset('frontend/js/waypoints.min.js')}}"></script>
	<!-- Countdown JS -->
	<script src="{{asset('frontend/js/finalcountdown.min.js')}}"></script>
	<!-- Nice Select JS -->
	<script src="{{asset('frontend/js/nicesellect.js')}}"></script>
	<!-- Flex Slider JS -->
	<script src="{{asset('frontend/js/flex-slider.js')}}"></script>
	<!-- ScrollUp JS -->
	<script src="{{asset('frontend/js/scrollup.js')}}"></script>
	<!-- Onepage Nav JS -->
	<script src="{{asset('frontend/js/onepage-nav.min.js')}}"></script>
	{{-- Isotope --}}
	<script src="{{asset('frontend/js/isotope/isotope.pkgd.min.js')}}"></script>
	<!-- Easing JS -->
	<script src="{{asset('frontend/js/easing.js')}}"></script>

    <!-- Owl Carousel JS -->
    <script src="{{asset('frontend/owl-carousel/owl.carousel.js')}}"></script>
    {{--	<script src="{{asset('frontend/js/owl-carousel.js')}}"></script>--}}
	@stack('scripts')
	<script>
		setTimeout(function(){
          if(!$('.alert').is('[noHide]'))
              $('.alert').slideUp();
		},5000);
		$(function() {
		// ------------------------------------------------------- //
		// Multi Level dropdowns
		// ------------------------------------------------------ //
			$("ul.dropdown-menu [data-toggle='dropdown']").on("click", function(event) {
				event.preventDefault();
				event.stopPropagation();

				$(this).siblings().toggleClass("show");


				if (!$(this).next().hasClass('show')) {
				$(this).parents('.dropdown-menu').first().find('.show').removeClass("show");
				}
				$(this).parents('li.nav-item.dropdown.show').on('hidden.bs.dropdown', function(e) {
				$('.dropdown-submenu .show').removeClass("show");
				});

			});
		});
	  </script>
    <!-- Active JS -->
    <script src="{{asset('frontend/js/active.js')}}"></script>
