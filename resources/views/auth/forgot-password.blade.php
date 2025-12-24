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
									<div class="login-triangle"></div>
								</x-slot>
								
								<!-- Session Status -->
								<x-auth-session-status class="mt-4 px-6 mb-3" :status="session('status')" />
								<!-- Validation Errors -->
								<x-auth-validation-errors class="mt-4 px-6" :errors="$errors" />

								@if ($message = Session::get('error'))
									<div class="font-medium text-red-600 bg-white p-2 rounded text-center mb-4">
										{{ $message }}
									</div>
								@endif

								<form class="forgetform_cstms" method="POST" action="{{ route('password.email') }}">
									<div class="auth-heading">
										<h1>Forgot Password</h1>
									</div>
									@csrf
									<div class="form_admin_inr">
										<div class="form-group">
											<div class="input-group">
												<p>{{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}</p>
											</div>
										</div>
										<div class="form-group">
											<div class="input-group">
												<x-label class="form_label_Cstm" for="email" :value="__('Email')" />
												<x-input id="email" class="block mt-1 w-full form_forget_cstm" placeholder="Email" type="email" name="email" :value="old('email')" required autofocus />
											</div>
										</div>
										<div class="form-group">
											<div class="auth-button">
												<x-button class="kandor-login-btn  cmnbtn primary-btn">
												{{ __('Email Password Reset Link') }}
												<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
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

