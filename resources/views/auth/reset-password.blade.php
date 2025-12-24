<x-guest-layout>
	<div class="reset_dashform">
		<div class="form_bg_sec"></div>  
		<div class="forget_dashcstm_inner">		
			<div class="container">			
				<div class="row">				
					<!--div class="col-xxl-4 col-xl-5 col-lg-6 col-md-6 d-none d-md-block d-lg-block d-xl-block d-xxl-block bg-color-15 pad-0 none-992 bg-img"></div-->				
					<div class="offset-xxl-3 col-xxl-6 offset-xl-2 col-xl-8 offset-lg-1 col-lg-10 col-md-12 pad-0 form-info">
						<div class="login-box">
							<div class="form_section_cstm align-self-center">
								<x-auth-card> 
									<x-slot name="logo">
										<a href="/">
											<x-application-logo class="w-20 h-20 fill-current text-gray-500" />
										</a>
									</x-slot>
									<!-- Validation Errors -->
									<x-auth-validation-errors class="mb-4" :errors="$errors" />
									<form class="resetform_cstms" method="POST" action="{{ route('password.update') }}">
										@csrf
										<div class="form_reset_inr pt-2 pb-4">									
										<div class="admin_logos pb-2" style="width:100%;">
											<a href="/"> 											
												<x-application-logo class="w-20 h-20 fill-current text-gray-500" />
												<h2 class="logotitles d-none">Kandor</h2>
												<img class="logos_login" src="../assets/img/Kandor_Logo_Red.webp" alt="Icon"/> 
											</a>										
											<h3 class="formtitles"> Reset Password</h3>									
										</div>
										<!-- Password Reset Token -->
										<input type="hidden" name="token" value="{{ $request->route('token') }}">
										<!-- Email Address -->
										<div class="forget-emails">
											<x-label class="form_label_Cstm" for="email" :value="__('Email')" />
											<x-input id="email" class="block mt-1 w-full form_forget_cstm" type="email" placeholder="Email" name="email" :value="old('email', $request->email)" required autofocus />
										</div>
										<!-- Password -->
										<div class="mt-4">
											<x-label class="form_label_Cstm" for="password" :value="__('Password')" />
											<x-input id="password" class="block mt-1 w-full form_forget_cstm" type="password" name="password" placeholder="Password" required />
										</div>
										<!-- Confirm Password -->
										<div class="mt-4">
											<x-label class="form_label_Cstm" for="password_confirmation" :value="__('Confirm Password')" />
											<x-input id="password_confirmation" class="block mt-1 w-full form_forget_cstm" type="password" placeholder="Confirm Password" name="password_confirmation" required />
										</div>								</div>
										<div class="flex items-center heigth_btncstn mt-2">
											<x-button class="loginforgt_btns">
												{{ __('Reset Password') }}
											</x-button>
										</div>
									</form>
								</x-auth-card>					
							</div>				
						</div>				
					</div>			
				</div>		
			</div>	
		</div>
	</div>
</x-guest-layout>
