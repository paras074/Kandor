<x-guest-layout><div class="forget_dashform">		<div class="form_bg_sec"></div>		<div class="forget_dashcstm_inner">					<div class="container">							<div class="row">									<!--div class="col-xxl-4 col-xl-5 col-lg-6 col-md-6 d-none d-md-block d-lg-block d-xl-block d-xxl-block bg-color-15 pad-0 none-992 bg-img"></div-->									<div class="offset-xxl-3 col-xxl-6 offset-xl-2 col-xl-8 offset-lg-1 col-lg-10 col-md-12 pad-0 form-info">	 <div class="login-box">							<div class="form_section_cstm align-self-center">
								<x-auth-card>
									<x-slot name="logo">
										<a href="/">
											<x-application-logo class="w-20 h-20 fill-current text-gray-500" />
										</a>
									</x-slot>
									<div class="mb-4 text-sm text-gray-600">
										{{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
									</div>
									@if (session('status') == 'verification-link-sent')
										<div class="mb-4 font-medium text-sm text-green-600">
											{{ __('A new verification link has been sent to the email address you provided during registration.') }}
										</div>
									@endif
									<div class="mt-4 flex items-center justify-between">
										<form class="verificationforms" method="POST" action="{{ route('verification.send') }}">
											@csrf
											<div class="verify_cstm_Div">
												<x-button class="loginforgt_btns">
													{{ __('Resend Verification Email') }}
												</x-button>
											</div>
										</form>										
										<form class="logout_cstmform" method="POST" action="{{ route('logout') }}">
											@csrf
											<button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900">
												{{ __('Log Out') }}
											</button>
										</form>
									</div>
								</x-auth-card>							</div>						</div>					</div>				</div>			</div>		</div>	</div>
</x-guest-layout>
