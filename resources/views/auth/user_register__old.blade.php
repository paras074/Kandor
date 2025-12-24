<x-guest-layout>
<style type="text/css">
	input.is-invalid {border-color: #dc3545; }
    .errspan {float: right;margin-right: 15px;margin-top: -34px;position: relative;z-index: 2;}	
	.st-heading {line-height: 28px;font-weight: 600;font-size: 18px;}
	.sction-div {margin: auto 18px;text-align: center;}
	.sp-sec-div{line-height: 23px;font-size: 14px;}	
	.email_cst_class {float: left;width: 67%;display: table-cell;padding: 6px 12px;border: 1px solid #ccc;margin: 0;}
	span.input-group-addon {top: 4px;position: relative;padding: 19px;font-size: 14px;font-weight: 400;line-height: 1;color: #555;text-align: center;background-color: #eee;border: 1px solid #ccc;white-space: nowrap;vertical-align: middle;display: table-cell;}
	span.user_note {font-family: 'Inter' !important;color: #000000a3;font-size: 11px;letter-spacing: 2px;font-style: italic;}
	.errspan {float: right;margin-right: 15px;margin-top: -34px;position: relative;z-index: 2;}
	.ms-drop ul li span {margin-left: 4px;}
	.ms-choice{max-width:100% !important;width: 100% !important;}
	.ms-parent.block.mt-1.forms_control {width: 100% !important;}
	input.is-invalid { border-color: #dc3545;}
	button.ms-choice {line-height: 36px !important;border: none !important;}
	span.placeholder {cursor: inherit;color: #000000 !important;}
	.ms-choice > div{top: 5px !important;right: 7px !important;width: 19px !important;height: 25px !important;}
	@media only screen and (max-width: 767px) {
		.st-heading {line-height: 24px;font-size: 14px;}
		.email_cst_class {width: 100%;}
		.work_mail .col-lg-12 {flex-wrap: wrap;}
		 span#domain {top: 0px;width: 100%;}
	}
</style>

<div class="register_dashform reguser_dashform_cstm">
<div class="form_bg_sec"></div>
	<div class="user_dashcstm_inner">
		<div class="container">
			<div class="row">
				<!--div class="col-xxl-4 col-xl-5 col-lg-6 col-md-6 d-none d-md-block d-lg-block d-xl-block d-xxl-block bg-color-15 pad-0 none-992 bg-img"></div-->
				<div class="offset-xxl-2 col-xxl-8 offset-xl-2 col-xl-8 offset-lg-1 col-lg-10 col-md-12 pad-0 form-info">
					<div class="login-box"> 
					<div class="form_section_cstm align-self-center">
						<x-auth-card> 
							<x-slot name="logo">
								<div class="login-triangle"></div>
								<div class="admin_logos">
									<a href="/">
										<x-application-logo class="w-20 h-20 fill-current text-gray-500" />
									</a>
								</div>
							</x-slot>

							<!-- Validation Errors -->
							<x-auth-validation-errors class="mb-4" :errors="$errors" />
							<form class="regstform_cstms" enctype="multipart/form-data" method="post" action="{{ route('user_register') }}">
								@csrf
								<div class="form_admin_inr pt-2 pb-10">
								<div class="admin_logos" style="width:100%;text-align:center;">
									<a class="cstm_form_logo" href="/">
										<x-application-logo class="w-20 h-20 fill-current text-gray-500" />
										<h2 class="logotitles d-none">Kandor</h2>
										<img class="logos_login" src="../assets/img/corporate-logo.webp" alt="Icon"/>  
									</a>
									<h3 class="formtitles"> User Registeration</h3>
									<h2 class="st-heading">A Wellness Platform that connects you with the best businesses, experiences and people to keep you healthy and happy.</h2>
								</div>
								<!--<div class="sction-div"><span class="sp-sec-div">Kandor connects you with the best freelancers and small businesses in wellness, beauty and fitness.</span></div>-->
								<!-- Name -->
								<div class="row">
									<div class="col-lg-6">
										<div class="cstm_regs_form">
										<div class="mt-4">
										<x-label class="form_label_Cstm" for="lastname" :value="__('Name')" />
										<?php 
										 if(isset($_GET['comp']))
										 {
											$referrelUrl = Request::get('comp');
											
										 }
										 else
										 {
											$referrelUrl = "";
											
										 }
										?>
										<input id="firstname" class="block mt-1 w-full form_control_cstm @error('firstname') is-invalid @enderror" type="text" placeholder="First Name" name="firstname" value="{{old('firstname')}}" required autofocus />
										<input type="hidden" value="<?php echo $referrelUrl;?>" name="companyreferrel">
									</div>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="cstm_regs_form">
											<div class="mt-4">
												<x-label class="form_label_Cstm" for="lastname" :value="__('Last Name')" />
												<input id="lastname" class="block mt-1 w-full form_control_cstm @error('lastname') is-invalid @enderror" type="text" placeholder="Last Name" name="lastname" value="{{old('lastname')}}" required autofocus />
											</div>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="cstm_regs_form">
											<div class="mt-4">
												<label class="form_label_Cstm" class="form-label" for="phone-no-1">Mobile Phone</label>
												<input type="number" name="phone_number" placeholder="Mobile Phone" class="block mt-1 w-full form_control_cstm @error('phone_number') is-invalid @enderror" value="{{old('phone_number')}}" id="" />
											</div>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="cstm_regs_form">
											<div class="mt-4">
												<label class="form_label form_label_Cstm" for="phone-no-1">Company Name</label>
												
										<?php
											 $readonly = '';

											 if(isset($_REQUEST['comp']))
											 {
												$companyname = Request::get('comp');
												$readonly = "readonly";
												?>
												 <input type="text" value="{{$companies->companyname}}" placeholder="Company Name" name="companyname" class="block mt-1 w-full form_control_cstm" id="companyname" <?php echo $readonly  ?> />
											 
											 <input type="hidden" value="{{$companyname}}" name="companyreferrel" class="block mt-1 w-full form_control_cstm" id="companyreferrel" <?php echo $readonly  ?> />

											 <input type="hidden" value="{{$companies->company_credit_type}}" name="companytype" class="block mt-1 w-full form_control_cstm" id="companytype" <?php echo $readonly  ?> />


											 <input type="hidden" value="{{$companies->company_credit_amount}}" name="companyamt" class="block mt-1 w-full form_control_cstm" id="companyamt" <?php echo $readonly  ?> />
												<?php
											 }
											 else
											 {
												?>
												<input type="text" name="companyname" placeholder="Company Name" class="block mt-1 w-full form_control_cstm" value="{{ old('companyname') }}" id="companyname" />

												<input type="hidden"  name="companyamt" class="block mt-1 w-full form_control_cstm" id="companyamt"  />

												 <input type="hidden"  name="companytype" class="block mt-1 w-full form_control_cstm" id="companytype"  />
												 
												 <input type="hidden"  name="companyreferrel" class="block mt-1 w-full" id="companyreferrel" />
												 <?php
											 }
											?>  

											
										</div>
										</div>
									</div>
									
								</div>
								<!-- Email Address -->
								<?php
								 $readonly = '';
								 $company_email_domain = '';
								 if(isset($_REQUEST['comp']))
								 {
								 	$company_email_domain = $companies->company_email_domain;
									$companyname = Request::get('comp');
									$readonly = "readonly";
									?>

								<div class="row work_mail">
								<div class="col-lg-12 mt-4">
									<x-label class="form_label_Cstm" for="email" :value="__('Email')" />
									<input id="email_name" class="block mt-1 w-full form_control_cstm email_cst_class @error('email') is-invalid @enderror"  type="text" placeholder="Work Email" name="email_name" value="{{ old('email_name') }} " required />
									<x-label class="form_label_Cstm" for="domain" :value="__('domain')" />
									<span id="domain" class="input-group-addon" value="<?php echo "@".$companies->company_email_domain; ?>"><?php echo "@".$companies->company_email_domain; ?></span>
									<x-input type="hidden" name="email" id="hidden_email" :value="old('email')" />
								</div>
								<!--<div class="col-lg-6">
									<x-label class="form_label_Cstm" for="domain" :value="__('domain')" />
									<input id="domain" class="block mt-1 w-full form_control_cstm"  type="text" placeholder="Company Email Domain" name="email_domain" value="<?php echo "@".$companies->company_email_domain; ?>" readonly />
									<x-input type="hidden" name="email" id="hidden_email" :value="old('email')" />
								</div>-->
                                <span class="user_note">Ex:name<?php echo "@".$companies->company_email_domain; ?> </span>
							</div>
						<?php }else{?>
							<div class="mt-4">
									<x-label class="form_label_Cstm" for="email" :value="__('Email')" />
									<input id="email" class="block mt-1 w-full form_control_cstm @error('email') is-invalid @enderror"  type="email" placeholder="Work Email" name="email" value="{{ old('email') }}" required />
									

								</div>
							<?php } ?>
								<!-- Password -->


								<div class="mt-4">
									<label class="form_label_Cstm d-block mb-1" for="business_category">Interested in</label>
									<div class="form-control-wrap">
										<select class="block mt-1 forms_control" id="business_category" name="business_category[]" multiple="multiple">
											@foreach($categories as $category)
											<option value="{{$category->id}}">{{$category->category_name}}</option>
											@endforeach   
										</select>
									</div>
								</div>


								<div class="mt-4">
										<x-label class="form_label_Cstm" for="password" :value="__('Password')" />
										
										<input id="password" placeholder="Password"  class="block mt-1 w-full form_control_cstm @error('password') is-invalid @enderror"
													type="password"
													name="password" value="{{ old('password') }}"
													required autocomplete="new-password" />
													<i class="fa fa-eye errspan" onclick="eyeFunction()"></i>
													
								</div>
								  
								 <input id="userrole" type="hidden" value="guest" name="userrole">
								  
								<!-- Confirm Password -->
								<div class="mt-4">
									<x-label class="form_label_Cstm" for="password_confirmation" :value="__('Confirm Password')" />
									<input id="password_confirmation" placeholder="Confirm Password" class="block mt-1 w-full form_control_cstm @error('password_confirmation') is-invalid @enderror"
									 type="password"
									 name="password_confirmation" required />
								</div>  
								<div class="mt-4">
                    <div class="form_labl_check">
                     <div class="form-control-wrap"><input type="checkbox" id="termncon" value="true" checked="" name="term"> I agree to the Kandor user <a href="{{url('users-terms-and-conditions')}}" target="_blank" required>
					 <strong style="text-decoration: underline;">terms and conditions</a></strong></div>
                  </div>
                  </div>
								</div>
								<div class="items-center justify-between heigth_btncstn">
									<x-button class="loginsbmt_btns mb-4">
										{{ __('Register') }}
									</x-button>
									
									<span class="cstmst_reg">Already a member?  <a class="already_registr register_btnsd text-sm" href="{{ route('login') }}">
										{{ __('Login here') }}
									</a></span>
									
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
</div>
</x-guest-layout>




<link rel="stylesheet" type="text/css" href="https://cdn.rawgit.com/wenzhixin/multiple-select/e14b36de/multiple-select.css">
<!-- Include plugin -->
<script src="https://cdn.rawgit.com/wenzhixin/multiple-select/e14b36de/multiple-select.js"></script>
<script type="text/javascript">
	function eyeFunction() {
  var x = document.getElementById("password");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}

$("#email_name").blur(function(){
	var name = $(this).val();
	var email = `{{$company_email_domain}}`;
	var company_mail = name+"@"+email;
  	$("#hidden_email").val(company_mail);
});

$("#business_category").multipleSelect({
	placeholder: "Select Category",	 
	filter:true,
});

</script>