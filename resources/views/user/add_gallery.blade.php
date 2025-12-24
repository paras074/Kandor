<x-app-layout>
	<div class="cstm-image-addpanel service_booking_Sct">
		<div class="container">
				  @if ($errors->any())
				<div class="alert alert-danger">
					<ul>
					  @foreach($errors->all() as $error)
					  <li>
						{{$error}}
					  </li>
					  @endforeach
					</ul>
			    </div>
			  @endif
			  @if(session()->get('message'))
				<div class="alert alert-success" role="alert">
					<strong>Success: </strong>{{session()->get('message')}}
				</div>
			  @endif
			  <?php
			  $user=Auth::user();
			  ?>
			<div class="row">
				<div class="col-lg-12">
					<div class="addpabel-image">
						<x-slot name="header">
							<h2 class="font-semibold text-xl text-gray-800 leading-tight">
							 {{ __('Add Gallery Images') }}
							</h2>
						</x-slot>
						<div class="py-4">
							<div class="custm_boxshadow border-gray-200 cstm-img_Add">
							<div class="card-bordered custm_radius_spr p-3 mb-4 img_validation">
								<!-- <a class="btn addimage_btn"><span>Gallery</span><em class="icon ni ni-arrow-right"></em></a> -->
								<p class="err_msg">
								<em class="icon ni ni-upload"></em>
								<span>Maximum upload file size is 5MB</span>
								</p>
							</div>

								<div class="cstmtable_img mx-auto">
									<div class="cstm_boxcstm">
									
									<form action="{{route('add_gallery')}}" enctype="multipart/form-data" method="POST" class="nk-wizard nk-wizard-simple is-alter" id="wizard-01">
							@csrf
							
								<div class="card_cstm_Gall card-bordered custm_radius_spr">
									<div class="row gy-3">
										<div class="col-md-12">
											<div class="form-group">
												<div class="CstmAddGall">
													<!--label class="form-label" for="facilities_icon">Icon</label-->
													<div class="form-control-wrap">
														<div class="input-images"></div>
													</div> 
												</div>  
											</div>
										</div>
										<div class="col-md-12">
											<button class="px-4 py-2 rounded text-white inline-block shadow-lg bg-blue-500 hover:bg-blue-600 focus:bg-blue-700 AddGall_cstmBtn" type="submit">Add Gallery</button> 
										</div>
									</div>
								</div> 
							</form>
									
									
									</div>
								</div>
							
	
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout>
<script type="text/javascript">
$(document).ready(function(){
	$('.input-images').imageUploader({
		imagesInputName: 'gallery_images',
  extensions: ['.jpg', '.jpeg', '.png', '.gif', '.svg'],
  mimes: ['image/jpeg', 'image/jpg' , 'image/png', 'image/gif', 'image/svg+xml'],
  maxSize: 5 * 1024 * 1024,
 
	});

});

</script>