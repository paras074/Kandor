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
			<?php $user=Auth::user(); ?>
			<div class="row">
				<div class="col-lg-12">
					<div class="addpabel-image">
						<x-slot name="header">
							<h2 class="font-semibold text-xl text-gray-800 leading-tight">
							 	{{ __('Edit Accreditation') }}
							</h2>
						</x-slot>
						<div class="py-4">
							<div class="custm_boxshadow border-gray-200 cstm-img_Add">
								
								<div class="cstmtable_img mx-auto">
									<div class="cstm_boxcstm">
                                    <form action="{{ route('update_accreditation', $accreditation->id) }}" method="POST" enctype="multipart/form-data" class="nk-wizard nk-wizard-simple is-alter">
                                        @csrf
                                        <div class="card_cstm_Gall card-bordered custm_radius_spr">
                                            <div class="row gy-3">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label class="form-label">Accreditation Text</label>
                                                        <div class="form-control-wrap">
                                                            <input type="text" name="accreditation_text" class="form-control" value="{{ $accreditation->accreditation_text }}">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="form-label">Change Image</label>
                                                        <div class="form-control-wrap">
                                                            <input type="file" name="accreditation_image" class="form-control">
                                                        </div>
                                                        @if($accreditation->img_name)
                                                            <img src="{{ asset('image/accreditation/' . $accreditation->img_name) }}" alt="Current Image" style="width: 100px; margin-top: 10px;">
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <button class="mt-2 px-4 py-2 rounded text-white inline-block shadow-lg bg-blue-500 hover:bg-blue-600 focus:bg-blue-700 AddGall_cstmBtn" type="submit">Update Accreditation</button>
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