<x-guest-layout>
	<div class="confirm_pass_dashform">	
		<div class="form_bg_sec"></div>
		<div class="forget_dashcstm_inner">		
			<div class="container">			
				<div class="row login-box">	 			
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

									<div class="mb-2 text-sm text-gray-600">
										{{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
									</div>

									<!-- Validation Errors -->
									<x-auth-validation-errors class="mb-4" :errors="$errors" />
									<form class="confirm_form_cstms" method="POST" action="{{ route('password.confirm') }}">
										@csrf								
										<div class="form_reset_inr pt-2 pb-4">				
											<div class="admin_logos pb-4" style="width:100%;">	
												<a href="/">
													<x-application-logo class="w-20 h-20 fill-current text-gray-500" />
													<h2 class="logotitles">Kandor</h2> 
												</a>															
												<h3 class="formtitles uppercase"> Confirm Password</h3>	
											</div>

											<!-- Password -->
											<div class="confirm-emails">
												<x-label class="form_label_Cstm" for="password" :value="__('Password')" />
												<x-input id="password" class="block mt-1 w-full form_forget_cstm" type="password" name="password" required autocomplete="current-password" />
											</div>								
										</div>

										<div class="flex justify-end heigth_btncstn">
											<x-button class="loginforgt_btns">
												{{ __('Confirm') }}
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
