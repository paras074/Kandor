<x-kandorguest-layout>

	<div class="kandor-auth-page">
		<section class="kandor-auth">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-md-6 col-12">
						<div class="auth-image">
							<img src="/assets/Kandor_images/platform-column-image.webp" alt="auth image">
						</div>
					</div>
					<div class="col-md-6 col-12">
						<div class="kandor-form">
							<x-auth-card> 
								<x-slot name="logo">
									
								</x-slot> 
								
								<!-- Session Status -->
								<x-auth-session-status class="mb-4 bg-white p-2 rounded text-center" :status="session('status')" />

								<!-- Validation Errors -->
								<x-auth-validation-errors class="mb-4 bg-white p-2 rounded text-center" :errors="$errors" />

								@if ($message = Session::get('success'))
									<div class="font-medium text-green-600 msg_txt sucess-sp-text bg-white p-2 rounded text-center mb-4">
										{{ $message }}
									</div>
								@endif


								

								<?php if(isset($_GET['type']) && $_GET['type'] == 'register-success') : ?>
									<div class="font-medium text-green-600 msg_txt sucess-sp-text bg-white p-2 rounded text-center mb-4">
										We have sent you a verification email, please verify your email address. Once complete, please log in and complete your business profile.
									</div>
								<?php endif; ?>	

								@if ($reactivate_success_msg = Session::get('reactivate_success'))
									<div class="font-medium text-green-600 msg_txt sucess-sp-text bg-white p-2 rounded text-center mb-4">
										{{ $reactivate_success_msg }}
									</div>
								@endif

								@if ($message = Session::get('error'))
									<div class="font-medium text-red-600 error-sp-logo bg-white p-2 rounded text-center mb-4">
										{{ Session::get('error') }}
									</div>
								@endif

								@if ($reactivate_message = Session::get('reactivate'))
									<div class="font-medium text-red-600 error-sp-logo bg-white p-2 rounded text-center mb-4">
										{!! $reactivate_message !!}
									</div>
								@endif

								@if(Session::get('email'))
									@php
										$email = Session::get('email');
										$user_id = Session::get('user_id');
									@endphp
									<div class="resend-email-div" style="margin-top: 20px;">
										<button id="resend-email-btn" data-id="<?= $user_id->id ?>" data-name="<?= $user_id->firstname ?>" data-last="<?= $user_id->lastname ?>" data-email="<?= $email ?>" class="items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150 loginsbmt_btns mb-4">
											Resend Verification Email
										</button>
									</div>
								@endif
								
								<div id="resend_message" class="bg-white p-2 rounded text-center mb-4" style="display: none;"></div>

								<form class="superloginform" method="POST" action="{{ route('sp_login') }}">
								
									<div class="auth-heading">
										<h1>Partner Log In</h1>
										<p>Enter your details below</p>
									</div>
									@csrf
									
									<div class="form_admin_inr"> 
										<input id="serviceprovider" type="hidden" class="inline-flex items-center cstm_radio1" value="sprovider" name="userrole[]">
										<div class="form-group">
											<div class="input-group">
												<x-label class="form_label_Cstm" for="email" :value="__('Email')" />
												<x-input id="email" class="block mt-1 w-full form_control_cstm" type="email" placeholder="Email" name="email" :value="old('email')" required autofocus />
											</div>
										</div>
										<div class="form-group password">
											<div class="input-group">
												<div class="form-input-label">
													<x-label class="form_label_Cstm" for="password" :value="__('Password')" />
													@if (Route::has('password.request'))
														<a class="forget_txt text-sm cstmundeline" href="{{ route('password.request') }}">
															{{ __('Forgot your password?') }}
														</a>
													@endif
												</div>
												<div class="form-input">
													<x-input id="password" class="block mt-1 w-full form_control_cstm" placeholder="Password" type="password" name="password" required autocomplete="current-password" />
												</div>
											</div>
										</div>
										<div class="form-group">
											<div class="auth-button">
												<x-button class="kandor-login-btn  cmnbtn primary-btn">
													{{ __('Log in') }}
													<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 	3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
													</svg>
												</x-button>

												@if (Route::has('register'))
													<!-- <span class="cstmst_reg">Don't have an account? <a style="" class="register_btnsd" href="{{url('register')}}">Register</a></span> -->
												@endif
											</div>
										</div>

										<!-- Remember Me 
										<div class="flex items-center justify-between mt-4">
											<label for="remember_me" class="inline-flex topcstmrel items-center">
												<input id="remember_me" type="checkbox" class="rounded border-gray-300 cstm_radio" name="remember">
												<span class="cstmlabel_re ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
											</label>
											
										</div>-->
									</div> 

									<!--<div class="spcstmh_btncstn">
										<div class="looking-section" style="border-top: 0px solid #ddd;text-align: center;padding: 20px 0 0;width: auto;float: none;margin: 20px auto;display: table;">
											<p>Looking for user login instead? <a href=" <?php echo url('login') ?>">Click here</a></p>
										</div>
									</div>-->
								</form>
							</x-auth-card>
						</div>
					</div>
				</div>
			</div>
			<div class="category-pink-bg auth">
				<img src="/assets/Kandor_images/category-pinkc.webp" alt="category-image">
			</div>
		</section>

	</div>
</x-kandorguest-layout>


<script src="https://code.jquery.com/jquery-3.6.1.js"></script>
<script>
	function ajax_function(email,user_id,first,last){
		// $("#resend_message").html("We have sent a new verification link to your email address.")
		$("#resend-email-btn").hide();

		var form_data = new FormData();
		form_data.append("email",email );
		form_data.append("user_id",user_id );
		form_data.append("first",first );
		form_data.append("last",last );
		form_data.append("_token", '{{ csrf_token() }}');
		$.ajax({        
			url:"{{ url('resend_mail_partner') }}",
			type: "POST",
			data : form_data,
			contentType: false,
			cache: false,
			processData: false,   
			success: function(response) {
				$("#resend-email-btn").hide();
				$("#resend_message").show();
                $("#resend_message").html(response.message);
            },
            error: function(xhr, status, error) {
				$("#resend-email-btn").show();
                console.error(xhr.responseText);
            }
		}); 
	}
	$(document).on("click","#resend-email-btn",function() {
		var email = $("#resend-email-btn").attr("data-email");
		var user_id = $("#resend-email-btn").attr("data-id");
		var first = $("#resend-email-btn").attr("data-name");
		var last = $("#resend-email-btn").attr("data-last");
		ajax_function(email,user_id,first,last);  
	});
</script>

