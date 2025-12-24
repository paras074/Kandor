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

								@if($message = Session::get('success'))
									<div class="font-medium text-green-600 msg_txt sucess-sp-text bg-white p-2 rounded text-center mb-4">
										{{ $message }}
									</div>
								@endif

								<?php if(isset($_GET['type']) && $_GET['type'] == 'register-success') : ?>
									<div class="font-medium text-green-600 msg_txt sucess-sp-text bg-white p-2 rounded text-center mb-4">
										We have sent you a verification email, please verify your email address. Once complete, please log in and complete your business profile.
									</div>
								<?php endif; ?>	

								@if($reactivate_success_msg = Session::get('reactivate_success'))
									<div class="font-medium text-green-600 msg_txt sucess-sp-text bg-white p-2 rounded text-center mb-4">
										{{ $reactivate_success_msg }}
									</div>
								@endif

								@if($message = Session::get('error'))
									<div class="font-medium text-red-600 error-sp-logo bg-white p-2 rounded text-center mb-4">
										{{ Session::get('error') }}
									</div>
								@endif

								@if($reactivate_message = Session::get('reactivate'))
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
											Resend Email
										</button>
									</div>
								@endif

								<p id="resend_message" class="text-success"></p>

								<form class="loginform_cstms" method="POST" action="{{ route('advocate-login') }}">
									
									<div class="auth-heading">
										<h1 class="title_addcust">Advocate Sign in</h1>
										<p>Enter your details below</p>
									</div>
									@csrf
									<div class="form_admin_inr">
									
										<div class="form-group">
											<div class="input-group">
												<x-label class="form_label_Cstm" for="email" value="Email" />
												<x-input id="email" class="block mt-1 w-full form_control_cstm" placeholder="Email" type="email" name="email" required autofocus />
											</div>
										</div>

										<!-- Password -->
										<div class="form-group password">
											<div class="input-group">
												<div class="form-input-label">
													<x-label class="form_label_Cstm" for="password" value="Password" />
												
														<a class="forget_txt cstmundeline text-sm " href="{{ route('password.request') }}">
															Forgot your password?
														</a>
												
												</div>
												<div class="form-input">
													<x-input id="password" class="block mt-1 w-full form_control_cstm" type="password" name="password" placeholder="Password" required autocomplete="current-password" />
													<i class="fa fa-eye errspan" onclick="eyeFunction()"></i>
												</div>
											</div>
										</div>
										
										
										<div class="form-group">
											<div class="auth-button">
												<x-button class="kandor-login-btn cmnbtn primary-btn">
													Sign in 
													<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
														<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
													</svg>
												</x-button>
											</div>
										</div>
								
									</div>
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




<script>
	function eyeFunction() {
		var x = document.getElementById("password");
		if (x.type === "password") {
			x.type = "text";
		} else {
			x.type = "password";
		}
	}
 </script>