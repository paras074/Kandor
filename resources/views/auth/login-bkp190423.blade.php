<x-guest-layout>
<div class="admin_dashform admin_dashcstm">
<div class="admin_dashcstm_inner">
	<div class="container">
		<div class="row login-box">
			<div class="col-xxl-4 col-xl-5 col-lg-6 col-md-6 d-none d-md-block d-lg-block d-xl-block d-xxl-block bg-color-15 pad-0 none-992 bg-img"></div>
			<div class="col-xxl-8 col-xl-7 col-lg-6 col-md-6 pad-0 form-info">
				<div class="form_section_cstm align-self-center">
					<x-auth-card> 
        <x-slot name="logo">
            <div class="login-triangle"></div>
			
        </x-slot>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />
		@if ($message = Session::get('success'))
<div class="font-medium text-green-600">
	
        <strong>{{ $message }}</strong>
</div>
@endif

        <form class="loginform_cstms" method="POST" action="{{ route('login') }}">
            @csrf
			<div class="form_admin_inr pt-2 pb-4">
                <div class="admin_logos" style="width:100%;">
                <a href="/">
             <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
                <h3 class="formtitles uppercase"> User Login By Role</h3>
            </div>
            
            <div class="cstmflex items-center justify-between mt-3 mb-4">
                     <!--x-label for="role" :value="__('Role')" /-->
                    <label for="simpleuser" class="inline-flex topcstmrel1 items-center">
                    <input id="userrole" type="checkbox" class="inline-flex cstm_radio1 items-center " checked value="guest" name="userrole[]">
                    <span class="ml-2 cstmlabel_re1 text-sm text-gray-600">{{ __('User') }}</span> 
                    &nbsp&nbsp&nbsp
                     <label style="" for="simpleuser" class="inline-flex topcstmrel1 items-center">
                    <input id="serviceprovider" type="checkbox" class="inline-flex items-center cstm_radio1" value="sprovider" name="userrole[]">
                    <span class="ml-2 cstmlabel_re1 text-sm text-gray-600">{{ __('Service Provider') }}</span>
                   
            </div>
            <!-- Email Address -->
            <div class="userlogin">
                <x-label class="form_label_Cstm" for="email" :value="__('Email')" />
                <x-input id="email" class="block mt-1 w-full form_control_cstm" type="email" name="email" :value="old('email')" required autofocus />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-label class="form_label_Cstm" for="password" :value="__('Password')" />

                <x-input id="password" class="block mt-1 w-full form_control_cstm"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between mt-4">
                <label for="remember_me" class="inline-flex topcstmrel items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 cstm_radio" name="remember">
                    <span class="cstmlabel_re ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
				@if (Route::has('password.request'))
                    <a class="forget_txt cstmundeline text-sm " href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div> 
       
		</div>
            <div class="height_sctrd heigth_btncstn">
				<x-button class="loginsbmt_btns mb-4">
                    {{ __('Log in') }}
                </x-button>
				
                 @if (Route::has('register'))
					 <span class="cstmst_reg">Don't have an account? <a style="" class="register_btnsd text-sm text-xs" href="{{ route('register') }}">Register</a></span>
				@endif
                
            </div>
        </form>
    </x-auth-card>
					<div class="social_list px-6 pb-4">
						<a href="#">
							<i class="fa fa-facebook"></i>
						</a>
						<a href="#">
							<i class="fa fa-twitter"></i>
						</a>
						<a href="#">
							<i class="fa fa-linkedin"></i>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
	</div>
</x-guest-layout>
<script>
    jQuery("#serviceprovider").click(function(){
     $("#userrole").prop("checked", false);
     $('.register_btnsd').attr('href','register');
});
    jQuery("#userrole").click(function(){
     $("#serviceprovider").prop("checked", false);
     $('.register_btnsd').attr('href','user_register');
});

if ($('input#userrole').is(':checked')) {
   $('.register_btnsd').attr('href','user_register');
}
 </script>