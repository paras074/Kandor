<x-app-layout>
    <div class="cstm-service_book">
        <div class="innerboking_serv cstm_boxshadow border-gray-200">
            <div class="card-bordered custm_radius_spr p-3 mb-4">
                <div class="card_header mb-0 pb-0">  
                    <div class="row align-items-center">
                        <div class="col-lg-12 col-md-12 col-sm-12 top_div">
                            <div class="business_Div">
                                <h3 class="dasbord_titles">Add Review</h3>
                            </div>
                        </div>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-lg-12 py-4">
                            <div class="border-gray-200">
                                <form class="" action="{{url('partneraddreview_save')}}" method ="POST">
                                    @csrf
                                    <input type="hidden" name="partner_id" value="{{Auth::user()->id}}">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">    
                                                <label class="form-label">Customer Name</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="customer_name" class="form-control form_control_addsp " id="customer_name" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-3 mb-2">
                                        <div class="col-lg-12">
                                            <div class="star-rating">
                                                <input id="star-5" type="radio" name="rating" value="5" />
                                                <label for="star-5" title="5 Stars">
                                                    <i class="active icon ni ni-star-fill" aria-hidden="true"></i>
                                                </label>
                                                <input id="star-4" type="radio" name="rating" value="4" />
                                                <label for="star-4" title="4 Stars">
                                                    <i class="active icon ni ni-star-fill" aria-hidden="true"></i>
                                                </label>
                                                <input id="star-3" type="radio" name="rating" value="3" />
                                                <label for="star-3" title="3 Stars">
                                                    <i class="active icon ni ni-star-fill" aria-hidden="true"></i>
                                                </label>
                                                <input id="star-2" type="radio" name="rating" value="2" />
                                                <label for="star-2" title="2 Stars">
                                                    <i class="active icon ni ni-star-fill" aria-hidden="true"></i>
                                                </label>
                                                <input id="star-1" type="radio" name="rating" value="1" />
                                                <label for="star-1" title="1 Star">
                                                    <i class="active icon ni ni-star-fill" aria-hidden="true"></i>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Comment</label>
                                                <div class="form-control-wrap">
                                                    <textarea class="form-control form_textarea_addsp" name="comment" id="comment"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group mt-2">
                                                <button type="submit" name="submit"  class="btn bstm_stripe_btns">Save</button>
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

    
</x-app-layout>
<script>
  $(document).ready(function() {
    $('#datatable').DataTable();
} );
 </script>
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

	.modal-backdrop.show{
		z-index: -1;
	}
	.modal-backdrop.fade{
		z-index: -1;
	}
	.fade.show{
		opacity: 1;
	}
</style>
