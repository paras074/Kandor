<x-guest-layout>
    <style>
        .star-rating {
            direction: rtl;
            display: inline-block;
            cursor: default;
        }

        .star-rating input[type=radio] {
            display: none;
        }

        .star-rating label {
            color: #bbb;
            font-size: 2rem;
            padding: 0;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
        }

        .star-rating label:hover,
        .star-rating label:hover~label,
        .star-rating input[type=radio]:checked~label {
            color: #3f5c3d;
        }

        .review_box td {
            padding: 30px 0;
            background-color: #e9ffe8;
        }
		.admin_review_dashcstm_inner:before{
			background: none !important;
		}
    </style>
    <div class="admin_dashform admin_dashcstm full_dashcam">
	
        <div class="form_bg_sec"></div>
        <div class="admin_review_dashcstm_inner" style="background: #FF284B !important">
            <div class="container">
                <div class="row">
                    <div class="offset-xxl-3 col-xxl-6 offset-xl-2 col-xl-8 offset-lg-1 col-lg-10 col-md-12 pad-0 form-info">
                        <div class="main-out">
							 <div class="client-logo"> 
								<img class="logo_img" src="{{url('/assets/Kandor_images/kandor-main-logo.png')}}" alt="Icon">
							</div>
							<div class="login-box bg-white" style="background: #fff !important;">
								
								<?php if($re_count == 0):?>

								<div class="form_section_cstm align-self-center">
									@if (session('message'))
									<div class="alert alert-success">
										{{ session('message') }}
									</div>
									@endif
									<form action="{{route('front.submit_cus_review')}}" method="POST">
										@csrf
										<input type="hidden" name="user_id" value="{{$user_id}}">
										<input type="hidden" name="partner_id" value="{{$partner_id}}">
										<input type="hidden" name="booking_id" value="{{$booking_id}}">
										<div class="review_form">
											<div class="star-rating">
												<input id="star-5" type="radio" name="rating" value="5" />
												<label for="star-5" title="5 Stars">
													<i class="active fa fa-star" aria-hidden="true"></i>
												</label>
												<input id="star-4" type="radio" name="rating" value="4" />
												<label for="star-4" title="4 Stars">
													<i class="active fa fa-star" aria-hidden="true"></i>
												</label>
												<input id="star-3" type="radio" name="rating" value="3" />
												<label for="star-3" title="3 Stars">
													<i class="active fa fa-star" aria-hidden="true"></i>
												</label>
												<input id="star-2" type="radio" name="rating" value="2" />
												<label for="star-2" title="2 Stars">
													<i class="active fa fa-star" aria-hidden="true"></i>
												</label>
												<input id="star-1" type="radio" name="rating" value="1" />
												<label for="star-1" title="1 Star">
													<i class="active fa fa-star" aria-hidden="true"></i>
												</label>
											</div>
											<div class="my-2">
												<span><strong>Write Comment Below:</strong></span>
											</div>
											<textarea class="form-control" name="comment" rows="3" required style="color: #000000;"></textarea>

											<input type="hidden" name="review_type" value="{{ $review_type }}" />
											
											<button type="submit" class="btn btn-primary mt-3">Submit Review</button>
										</div>
									</form>
								</div>

								<?php else: ?>
									<div class="alert alert-success">Review Submitted! Thank you for your feedback / review.</div>
								<?php endif; ?>

							</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>