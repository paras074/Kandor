<x-kandorguest-layout>

	<div class="kandor-auth-page user-register">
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
									<div class="admin_logos">
										<a href="/">
											<x-application-logo class="w-20 h-20 fill-current text-gray-500" />
										</a>
									</div>
								</x-slot>

								<!-- Validation Errors -->
								<x-auth-validation-errors class="mb-4 bg-white p-2 rounded text-center" :errors="$errors" />

								<div class="font-medium text-green-600 msg_txt sucess-sp-text bg-white p-2 rounded text-center mb-4 category_required_field" style="display: none;">
									Please select the any category 
								</div>

								<form class="regstform_cstms user_register_form" enctype="multipart/form-data" method="post" action="{{ route('user_register') }}">
									@csrf
									<div class="form_admin_inr">
										<div class="admin_logos">
											<div class="auth-heading">
												<h1>Request Information</h1>
												<p>Kandor is a wellness activation platform that replaces 'perks' with progress, driving MEASURABLE improvements in wellbeing for all employees, reducing sick days and boosting your bottom line.</p>
											</div>
										</div>

										<div class="w-full-width">
											<div class="form-group">
												<div class="input-group">
													<x-label class="form_label_Cstm" for="lastname" :value="__('Name')" />
													<?php 
														if(isset($_GET['comp'])){
															$referrelUrl = Request::get('comp');
														}
														else{
															$referrelUrl = "";
														}
													?>
													<input id="firstname" class="block mt-1 w-full form_control_cstm @error('firstname') is-invalid @enderror" type="text" placeholder="First Name" name="firstname" value="{{old('firstname')}}" required autofocus />
													<input type="hidden" value="<?php echo $referrelUrl;?>" name="companyreferrel">
												</div>
											</div>

											<div class="form-group">
												<div class="input-group">
													<x-label class="form_label_Cstm" for="lastname" :value="__('Last Name')" />
													<input id="lastname" class="block mt-1 w-full form_control_cstm @error('lastname') is-invalid @enderror" type="text" placeholder="Last Name" name="lastname" value="{{old('lastname')}}" required autofocus />
												</div>
											</div>

											<div class="form-group">
												<div class="input-group">
													<label class="form_label_Cstm" class="form-label" for="phone-no-1">Mobile Phone</label>
													<input type="text" name="phone_number" placeholder="Mobile Phone" class="block mt-1 w-full form_control_cstm @error('phone_number') is-invalid @enderror" value="{{old('phone_number')}}" id="" <?php echo isset($_REQUEST['comp']) && $_REQUEST['comp'] == 'coppermakersquare' ? 'required' : '' ?> />
												</div>
											</div>

											<div class="form-group">
												<div class="input-group">
													<label class="form_label form_label_Cstm" for="phone-no-1">Company Name</label>	
													<?php
														$readonly = '';
														$get_company = '';
														if(isset($_REQUEST['comp'])){
															$get_company = \App\Models\Ad_company::select('*')->where('companyslug', $_REQUEST['comp'])->first();
														}
														if(isset($_REQUEST['comp']) && $get_company && $get_company != ''){
															$companyname = Request::get('comp');
															$readonly = "readonly";
													?>
														<input type="text" value="{{$companies->companyname}}" placeholder="Company Name" name="companyname" class="block mt-1 w-full form_control_cstm" id="companyname" <?php echo $readonly  ?> />

													 	<input type="hidden" value="{{$companyname}}" name="companyreferrel" class="block mt-1 w-full form_control_cstm" id="companyreferrel" <?php echo $readonly  ?> />

													 	<input type="hidden" value="{{$companies->company_credit_type}}" name="companytype" class="block mt-1 w-full form_control_cstm" id="companytype" <?php echo $readonly  ?> />

													 	<input type="hidden" value="{{$companies->company_credit_amount}}" name="companyamt" class="block mt-1 w-full form_control_cstm" id="companyamt" <?php echo $readonly  ?> />
													<?php
														} else {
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
											
										
											<!-- Email Address -->
											<?php
											$readonly = '';
											$company_email_domain = '';
											$get_company = '';
											if(isset($_REQUEST['comp'])){
												$get_company = \App\Models\Ad_company::select('*')->where('companyslug', $_REQUEST['comp'])->first();
											}
											if(isset($_REQUEST['comp']) && $_REQUEST['comp'] != 'coppermakersquare' && $get_company && $get_company != ''){
												$company_email_domain = $companies->company_email_domain;
												$companyname = Request::get('comp');
												$readonly = "readonly";
											?>
												<div class="form-group full-domain"> 
													<div class="input-group">
														<x-label class="form_label_Cstm" for="email" :value="__('Email')" />
														<div class="kandor-domain-flex">
															<div class="domain-main">
																<input id="email_name" class="block mt-1 w-full form_control_cstm email_cst_class @error('email') is-invalid @enderror"  type="text" placeholder="Work Email" name="email_name" value="{{ old('email_name') }}" required />
																<x-label class="form_label_Cstm" style="display: none" for="domain" :value="__('domain')" />
															</div>
															<div class="domain-exmaple">
																<span id="domain" class="input-group-addon" value="<?php echo "@".$companies->company_email_domain; ?>"><?php echo "@".$companies->company_email_domain; ?></span>
															</div>
															<x-input type="hidden" name="email" id="hidden_email" :value="old('email')" />
														</div>
														
														<span class="user_note">Ex:name<?php echo "@".$companies->company_email_domain; ?> </span>

														<!--<div class="col-lg-6">
															<x-label class="form_label_Cstm" for="domain" :value="__('domain')" />
															<input id="domain" class="block mt-1 w-full form_control_cstm"  type="text" placeholder="Company Email Domain" name="email_domain" value="<?php // echo "@".$companies->company_email_domain; ?>" readonly />
															<x-input type="hidden" name="email" id="hidden_email" :value="old('email')" />
														</div>-->
													
													</div>
												</div>

											<?php } else { ?>
												<div class="form-group">
													<div class="input-group">
														<x-label class="form_label_Cstm" for="email" :value="__('Email')" />
														<input id="email" class="block mt-1 w-full form_control_cstm @error('email') is-invalid @enderror"  type="email" placeholder="Work Email" name="email" value="{{ old('email') }}" required />
													</div>
												</div>
											<?php } ?>
											<!-- Password -->


											<div class="form-group">
												<div class="input-group">
													<label class="form_label_Cstm d-block" for="business_category">Interested in</label>
													<div class="form-control-wrap">
														<select class="block mt-1 forms_control" id="business_category" name="business_category[]" multiple="multiple" >
															@foreach($categories as $category)
															<option {{ in_array($category->id, old('business_category', [])) ? 'selected' : '' }} value="{{$category->id}}">{{$category->category_name}}</option>
															@endforeach   
														</select>
													</div>
												</div>
											</div>

											<!-- Password -->
											<div class="form-group">
												<div class="input-group">
													<x-label class="form_label_Cstm" for="pass_word" :value="__('Password')" />
													<div class="form-input">
														<input id="pass_word" placeholder="Password"  class="block mt-1 w-full form_control_cstm @error('pass_word') is-invalid @enderror"
															type="password"
															name="pass_word" value="{{ old('pass_word') }}"
															required autocomplete="new-password" />
															<i class="fa fa-eye errspan" onclick="eyeFunction()"></i>
													</div>	
												</div>
										  	</div>
											<input id="userrole" type="hidden" value="guest" name="userrole">
										  
										
											<div class="form-group">
												<div class="input-group">
													<x-label class="form_label_Cstm" for="pass_word_confirmation" :value="__('Confirm Password')" />
													<div class="form-input">
														<input id="pass_word_confirmation" placeholder="Confirm Password" class="block mt-1 w-full form_control_cstm @error('pass_word_confirmation') is-invalid @enderror"
														type="password"
														name="pass_word_confirmation" value="{{ old('pass_word_confirmation') }}" required />
														<i class="fa fa-eye errspan" onclick="eyePwdFunction()"></i>
													</div>
												</div>
											</div>
										
                                            <!-- Math Captcha -->
											<div class="form-group-captcha">
												<div class="input-group">
													<label class="form_label_Cstm" for="captcha_answer">
													  What is {{ $a }} + {{ $b }}?
													</label>
													<input type="text" name="captcha_answer" id="captcha_answer"
													  class="block mt-1 w-full form_control_cstm @error('captcha_answer') is-invalid @enderror"
													  placeholder="Enter your answer" required>
												</div>
											</div>
																				
											<div class="form-group w-100">
												<div class="form_labl_check">
													<div class="form-control-wrap"><input type="checkbox" id="termncon" value="true" checked="" name="term"> I agree to the Kandor user <a href="{{url('users-terms-and-conditions')}}" target="_blank" required>
													<strong style="text-decoration: underline;">terms and conditions</a></strong></div>
												</div>
											</div>
										</div>

										<div class="form-group">
											<div class="auth-button">
												<x-button class="loginsbmt_btns cmnbtn primary-btn ">
													{{ __('Submit') }}
												</x-button>
											</div>
											
											<span class="already-member"> Already a member?  <a class="already_registr register_btnsd text-sm" href="{{ route('login') }}">
												{{ __('Login here') }}
											</a></span>
											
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



<link rel="stylesheet" type="text/css" href="https://cdn.rawgit.com/wenzhixin/multiple-select/e14b36de/multiple-select.css">
<!-- Include plugin -->
<script src="https://cdn.rawgit.com/wenzhixin/multiple-select/e14b36de/multiple-select.js"></script>
<script type="text/javascript">
	function eyeFunction() {
  var x = document.getElementById("pass_word");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}

function eyePwdFunction() {
	  var x = document.getElementById("pass_word_confirmation");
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

$('.user_register_form').on('submit', function(e) {
  var selected = $('#business_category').multipleSelect('getSelects');
  if (selected.length === 0) {
	$('.category_required_field').show();
    e.preventDefault();
	$('html, body').animate({ scrollTop: 0 }, 'fast');
  }else{
	$('.category_required_field').hide();
	$('.user_register_form').submit();
  }
});

</script>