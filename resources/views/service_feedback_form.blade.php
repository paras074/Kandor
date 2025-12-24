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
    </style>
    <div class="admin_dashform admin_dashcstm full_dashcam">
	
        <div class="form_bg_sec"></div>
        <div class="admin_review_dashcstm_inner main-int-in">
            <div class="container">
                <div class="row">
                    <div class="offset-xxl-3 col-xxl-6 offset-xl-2 col-xl-8 offset-lg-1 col-lg-10 col-md-12 pad-0 form-info">
                        <div class="main-out">
							
							<div class="login-box bg-white">
								
                            <div class="client-logo"> 
								<img class="logo_img" src="{{url('/assets/img/body-corlogo.webp')}}" alt="Icon">
							</div>
								<div class="form_section_cstm align-self-center">
									@if (session('message'))
									<div class="alert alert-success">
										{{ session('message') }}
									</div>
									@endif
									<form action="{{route('service_feedback_submit')}}" method="POST">
										@csrf
							
                                            <input type="hidden" name="booking_id" value="{{$booking_id}}">
                                            <div class="review_form">
                                                <h1>Please Submit Query</h1>
                                            </div>
                                            <div class="input-op">

                                                <input class="form-control" name="subject"  placeholder="Subject">
                                            </div>
                                            <div class="textarea-op">

                                                <textarea class="form-control" name="comment" rows="3" placeholder="Write us"></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary mt-3">Send</button>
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
</x-guest-layout>