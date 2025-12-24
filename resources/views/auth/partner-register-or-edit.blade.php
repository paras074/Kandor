
<x-kandorguest-layout>

	<div class="kandor-auth-page register">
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
								<div class="admin_logos">
									<div class="auth-heading">
										<h1>Partner Registration</h1>
									</div>
								</div>

								<?php session_start();
									$firstname = "";
									$email = "";
									$business_category= '';
									$cnt= '';
									if(isset($_SESSION['partnerinfo'])){
										$firstname = $_SESSION['partnerinfo']['firstname'];
										$email = $_SESSION['partnerinfo']['email'];
										$business_category = $_SESSION['partnerinfo']['business_category'];
										$cnt = $_SESSION['partnerinfo']['country'];
									}
								?>

								<!-- form component-->
								<x-partner-register-or-edit />

								<div class="items-center justify-between heigth_btncstn">
									<span class="already-member">Already a member? <a class="alredy_registr register_btnsd text-sm" href="{{ route('sp_login') }}">
									{{ __('Login here') }}
									</a> </span>
								</div>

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
    $('select#business_category').change(function(){ 
        var categorySelect = $(this).val();
        if(categorySelect.length > 0){
            $("#business_service").multipleSelect({
                placeholder: "Select Service",	 
                filter:true,
            });
            $("#business_service").multipleSelect('enable');
        } else {
            $("#business_service").multipleSelect('uncheckAll');
            $("#business_service").multipleSelect('disable');
        }

        var form_data = new FormData();
        form_data.append("category", categorySelect);
        form_data.append("_token", '{{ csrf_token() }}');

        $.ajax({        
            url:"{{ url('get_categories') }}",
            type: "POST",
            data: form_data,    
            contentType: false,
            cache: false,
            processData: false,   
            success: function(data) {   
                $('#business_service').html(data);
                $("#business_service").multipleSelect('refresh');
            }
        });
    });



    var business_category = '{{$business_category}}';
    if(business_category){
        $("#business_service").multipleSelect({
            placeholder: "Select Service",	 
            filter:true,
        });	
    }else{
        $("#business_service").multipleSelect({
        placeholder: "Select Service",	 
            filter:true,
        });
        $("#business_service").multipleSelect('disable');
    }

</script>

