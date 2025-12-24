

<x-app-layout>
<?php 
	$get_integrate_google_review = \App\Models\Business_profile::where('user_id', Auth::user()->id)->first()->integrate_google_review;
    
    $enable_google_inti_checkbox = 0; // replace with 0
    $get_enable_reviews = \App\Models\Business_profile::where('user_id', Auth::user()->id)->first()->integrate_normal_review;
    $enable_normal_inti_checkbox = 1; // replace with 1
    // $comment_remove = 0; // remove this
?>	
    <div class="cstm-service_book">
        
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
            @if(session()->get('success'))
            <div class="alert alert-success" role="alert">
                <strong>Success: </strong>{{session()->get('success')}}
            </div>
            @endif
            @if(session()->get('error'))
                <div class="alert alert-danger" role="alert">
                    <strong>{{session()->get('error')}}</strong>
                </div>
            @endif
        
        <div class="custm_boxshadow border-gray-200 cstm-img_Add">



            <?php if($enable_google_inti_checkbox == 1) : ?>
                <div class="integration_req pt-1 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="google_review_integration_not" onchange="google_review_integration_not()" @if($get_integrate_google_review == 1) checked @endif>
                        <label class="form-check-label" for="google_review_integration_not">
                            Enable Google Review 
                        </label>
                    </div>
                </div>
            <?php endif; ?>



            <!-- make it 1 instead of "not" if want show -->
            <?php if($enable_normal_inti_checkbox == "not") : ?>
                <div class="integration_req pt-1 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="normal_review_integration_not" onchange="normal_review_integration_not()" @if($get_enable_reviews == 1) checked @endif>
                        <label class="form-check-label" for="normal_review_integration_not">
                            I do not require this integration, I will manually add my reviews
                        </label>
                    </div>
                </div>
            <?php endif; ?>


            <!-- make it 1 instead of "not" if want to show -->
            <?php //if($get_integrate_google_review == 1) : ?>

                <?php if($get_place_id != '') : ?>
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="div2_strip border card-bordered text-center p-4">    
                                <h2 class="stripe_head">Google Reviews</h2>     
                                <p class="stripe_para">Please manage your google reviews</p>
                                <div class="flex-col py-3">
                                    <a onclick="change_status(`<?= $get_status == 0 ? 'con' : 'dis' ?>`)" class="btn btn-cstm-blue"> <?= $get_status == 0 ? 'Connect' : 'Disconnect' ?> </a>        
                                </div>
                            </div>
                        </div>
                    <div class="col-lg-6 col-md-6">
                            <div class="div2_strip border card-bordered text-center p-4 mail_sec">
                                <p>Google Reviews are shown with the Place ID</p>
                                <h6>{{$get_place_id}}</h6>
                                <a class="google_edit" href="{{url('google_review_edit')}}/{{$get_id}}">Edit <i class="fa fa-edit" aria-hidden="true"></i> </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row boco-google-review">
                        <?php if($get_all_google_reviews && count($get_all_google_reviews['reviews']) > 0 && $get_status == 1) : ?>
                            <h5 class="mt-5 text-center">All Google Reviews</h5>
                            <div class="ggg_rev text-center mb-5">
                                <span>{{$get_all_google_reviews['rating']}}</span>
                                <span><i data-star="{{$get_all_google_reviews['rating']}}"></i></span>
                                <span>{{$get_all_google_reviews['user_ratings_total'] }} Reviews</span>
                            </div>
                            <div class="g_review_section">
                                <?php foreach ($get_all_google_reviews['reviews'] as $review) : ?>
                                    <div class="rr_box">
                                        <div class="review_r d-flex mb-4">
                                            <div class="cus_image me-3">
                                                <img src="<?= $review['profile_photo_url'] ?>" alt="">
                                            </div>
                                            <div class="msg">
                                                <h4><?= $review['author_name'] ?></h4>
                                                <i data-star="{{$review['rating']}}"></i>
                                                <p><?= $review['text'] ?></p>         
                                            </div>
                                        </div>  
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else : ?>
                            <?php if($get_all_google_reviews['error_msg'] != '') : ?>
                                <div class="col-lg-12 text-center">
                                    <p>No Reviews Found</p>
                                    <p class="text-danger"><b>Error Occured: </b>{{$get_all_google_reviews['error_msg']}}</p>
                                </div>
                            <?php else : ?>    
                                <div class="col-lg-12 text-center">
                                    <p>No Reviews Found</p>
                                </div>
                            <?php endif; ?> 

                        <?php endif ; ?>
                    </div>
                <?php else: ?>
                    
                    <div class="card-bordered custm_radius_spr p-3 mb-4 img_validation">
                        <h2 class="payment_title">Connect Google Reviews</h2>
                        <a href="{{route('google_review_doc')}}" target="_blank" class="btn addimage_btn">
                            <span>How to get the details</span>
                            <em class="icon ni ni-arrow-right"></em>
                        </a>
                    </div>
                    <form class="stripe_seting_Cstm" action="{{route('google_review')}}" method="POST">
                        @csrf
                        <div class="iner_stripe_cstm">
                            <input type="hidden" name="partner_id" value="{{Auth::user()->id}}">
                            <div class="form-group">
                                <label class="form_label_strip" for="default-01">Enter Google API Key:</label>
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control cstm_input_form " name="api_key" id="api_key" placeholder="" value="" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form_label_strip" for="default-01">Enter your Place ID:</label>
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control cstm_input_form " name="place_id" id="place_id" placeholder="" value="" required>
                                </div>
                            </div>
                            <div class="row inercstm">
                                <div class="col-md-6 col-sm-6">
                                    <div class="cstmcontect_btns">
                                        <button type="submit" name="submit" id="mybutton" class="btn bstm_stripe_btns" value="submit">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                <?php endif; ?>   
                
            <?php //endif; ?>



            <!-- remove condition '&& $comment_remove == 1' comment_remove -->
             <!-- make it 1 instead of "not" if want show -->
            <?php if($get_enable_reviews == "not") : ?>

                <div class="service_booking_Sct">
                    <div class="card-bordered custm_radius_spr p-3 mb-4">
                        <div class="card_header mb-0 pb-0">  
                            <div class="row align-items-center">
                                <div class="col-lg-12 col-md-12 col-sm-12 top_div">
                                    <div class="business_Div">
                                        <h3 class="dasbord_titles">All Reviews</h3>
                                    </div>
                                    <div class="review_Div">
                                        <a href="{{url('partneraddreview')}}" class="btn addimage_btn"><span>Add Reviews</span><em class="icon ni ni-plus"></em></a>
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </div> 	
                    <div class="card-bordered custm_radius_spr">
                        <div class="table-responsive">
                            <table class="min-w-full border-collapse min-w-full" id="datatable">
                                <thead class="table-header-group">
                                    <tr class="t_head_row">
                                        <th class="p-2 border t-head bg-blue-600 text-white">S.No</th>
                                        <th class="p-2 border t-head bg-blue-600 text-white">Customer Name</th>
                                        <th class="p-2 border t-head bg-blue-600 text-white">Service</th>
                                        <th class="p-2 border t-head bg-blue-600 text-white">Rating</th>
                                        <th class="p-2 border t-head bg-blue-600 text-white">Comment</th>
                                        <th class="p-2 border t-head bg-blue-600 text-white">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="md:table-row-group">
                                    @if (count($review) > 0 ) 
                                        @foreach($review as $key =>$listview)
                                            <tr class="t_body_row">
                                                <td class="p-2 border t_body_cstm"><b></b>{{ ++$key }}</td>
                                                @if($listview->firstname)
                                                <td class="p-2 border t_body_cstm"><b>{{$listview->firstname}} {{$listview->lastname}}</b> <br>
                                                    <b>{{$listview->email}}</b>
                                                </td>
                                                @else
                                                <td class="p-2 border t_body_cstm"><b>@if($listview->customer_name){{ $listview->customer_name }}@else -- @endif</b></td>
                                                @endif
                                                <td class="p-2 border t_body_cstm"><b>@if($listview->service_name){{$listview->service_name}}@else -- @endif</b></td>
                                                <td class="p-2 border t_body_cstm"><b>@if($listview->rating){{ $listview->rating }}@endif</b></td>
                                                <td class="p-2 border t_body_cstm"><b></b><p class="add-read-more show-less-content">@if($listview->comment){{ $listview->comment }}@endif</p></td>
                                                <td class="p-2 border t_body_cstm"><b><?= date('M d, Y', strtotime($listview->created_at)) ?></b></td>
                                            </tr>
                                        @endforeach
                                    @else
                                    <tr><td colspan="9" class="p-2 border t_body_cstm ">No Record Found!</td></tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php endif; ?>



        </div>
    </div>
</x-app-layout>


<style>
    /**Google Reviews***/

    .google_edit{
        color: #364a63;
        font-weight: 600 !important;
        margin-top: 10px;
    }

    .boco-google-review  h5 {
        color: #000;
        margin: 0 0 4px 0;
        font-size: 30px;
    }
    .boco-google-review  h4 {
        color: #000;
    }

    .boco-google-review {
        padding: 10px 0 0 0;
        border-top: 2px solid #3f5c3d;
        margin: 50px 0 0 0;
    }
    .boco-google-review .cus_image .fa-regular {
        padding: 0;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .boco-google-review .fa-regular::before {
        font: normal normal normal 14px/1 FontAwesome;
        color: #3f5c3d;
    }
    .fa-star:before {
        content: "\f005";
        font: normal normal normal 14px/1 FontAwesome;
    }
    .fa-edit:before {
        content: "\f044";
        font: normal normal normal 14px/1 FontAwesome;
    }
    .boco-google-review .rr_box .msg {
        width: 100%;
    }
    .boco-google-review img {
        width: 100%;
    }
    .boco-google-review  .cus_image {
        width: 42px;
        height: 40px;
        float: left;
    }

    [data-star] {
        text-align:left;
        font-style:normal;
        display:inline-block;
        position: relative;
        unicode-bidi: bidi-override;
    }
    [data-star]::before { 
        display:block;
        content: '★★★★★';
        color: #ddd;
        font-size: 22px;
    }
    [data-star]::after {
        white-space:nowrap;
        position:absolute;
        top:0;
        left:0;
        content: '★★★★★';
        width: 0;
        color: #eab11f;
        overflow:hidden;
        height:100%;
        font-size: 22px;
    }
    [data-star^="0.1"]::after{width:2%}
    [data-star^="0.2"]::after{width:4%}
    [data-star^="0.3"]::after{width:6%}
    [data-star^="0.4"]::after{width:8%}
    [data-star^="0.5"]::after{width:10%}
    [data-star^="0.6"]::after{width:12%}
    [data-star^="0.7"]::after{width:14%}
    [data-star^="0.8"]::after{width:16%}
    [data-star^="0.9"]::after{width:18%}
    [data-star^="1"]::after{width:20%}
    [data-star^="1.1"]::after{width:22%}
    [data-star^="1.2"]::after{width:24%}
    [data-star^="1.3"]::after{width:26%}
    [data-star^="1.4"]::after{width:28%}
    [data-star^="1.5"]::after{width:30%}
    [data-star^="1.6"]::after{width:32%}
    [data-star^="1.7"]::after{width:34%}
    [data-star^="1.8"]::after{width:36%}
    [data-star^="1.9"]::after{width:38%}
    [data-star^="2"]::after{width:40%}
    [data-star^="2.1"]::after{width:42%}
    [data-star^="2.2"]::after{width:44%}
    [data-star^="2.3"]::after{width:46%}
    [data-star^="2.4"]::after{width:48%}
    [data-star^="2.5"]::after{width:50%}
    [data-star^="2.6"]::after{width:52%}
    [data-star^="2.7"]::after{width:54%}
    [data-star^="2.8"]::after{width:56%}
    [data-star^="2.9"]::after{width:58%}
    [data-star^="3"]::after{width:60%}
    [data-star^="3.1"]::after{width:62%}
    [data-star^="3.2"]::after{width:64%}
    [data-star^="3.3"]::after{width:66%}
    [data-star^="3.4"]::after{width:68%}
    [data-star^="3.5"]::after{width:70%}
    [data-star^="3.6"]::after{width:72%}
    [data-star^="3.7"]::after{width:74%}
    [data-star^="3.8"]::after{width:76%}
    [data-star^="3.9"]::after{width:78%}
    [data-star^="4"]::after{width:80%}
    [data-star^="4.1"]::after{width:82%}
    [data-star^="4.2"]::after{width:84%}
    [data-star^="4.3"]::after{width:86%}
    [data-star^="4.4"]::after{width:88%}
    [data-star^="4.5"]::after{width:90%}
    [data-star^="4.6"]::after{width:92%}
    [data-star^="4.7"]::after{width:94%}
    [data-star^="4.8"]::after{width:96%}
    [data-star^="4.9"]::after{width:98%}
    [data-star^="5"]::after{width:100%}

    @media only screen and (max-width:767px)
    { 
        .boco-google-review .g_review_section {
            padding: 0;
        }
        .boco-google-review  .cus_image {
        height: 32px;
        }
    }

    .add-read-more.show-less-content .second-section,
   .add-read-more.show-less-content .read-less {
   display: none;
   }
   .add-read-more.show-more-content .read-more {
   display: none;
   }
   .add-read-more .read-more, 
   .add-read-more .read-less {
    font-weight: bold !important;
    margin-left: 2px;
    color: #5F8670;
    font-size: 12px;
    cursor: pointer;
}
   .add-read-more{
   max-width: 600px;
   width: 100%;
   margin: 0 auto;
   }
   .service_booking_Sct .table-responsive table#datatable th, .service_booking_Sct .table-responsive table#datatable td {
    min-width: 135px;
}
</style>
<script>
   $(document).ready(function(){
      function AddReadMore() {
       var carLmt = 80;
       var readMoreTxt = " ...Read More";
       var readLessTxt = " ...Read Less";
       $(".add-read-more").each(function () {
          if ($(this).find(".first-section").length)
             return;
   
          var allstr = $(this).text();
          if (allstr.length > carLmt) {
             var firstSet = allstr.substring(0, carLmt);
             var secdHalf = allstr.substring(carLmt, allstr.length);
             var strtoadd = firstSet + "<span class='second-section'>" + secdHalf + "</span><span class='read-more'  title='Click to Show More'>" + readMoreTxt + "</span><span class='read-less' title='Click to Show Less'>" + readLessTxt + "</span>";
             $(this).html(strtoadd);
          }
       });
       $(document).on("click", ".read-more,.read-less", function () {
          $(this).closest(".add-read-more").toggleClass("show-less-content show-more-content");
       });
    }
   
    AddReadMore();
   });
</script>



<script>
	function google_review_integration_not(){
		var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
		var google_review_integration_not = '';
		if($('#google_review_integration_not').is(":checked")){
			google_review_integration_not = 1;
		}else{
			google_review_integration_not = 0;
		}
		$.ajax({
			url: "{{ url('google_review_integration_not') }}",
			type: 'POST',
			data: {
            _token: CSRF_TOKEN, 
            google_review_integration_not: google_review_integration_not,
            user_id: '{{Auth::user()->id}}',
		},
		success: function (data) {
			location.reload();
		},
		error: function (error) {

		}
      });
	}
</script>


<script>
	function change_status(status){
		var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
		var status_changed_to = '';

		if(status == 'con'){
			status_changed_to = 1;
		}else{
			status_changed_to = 0;
		}
		$.ajax({
			url: "{{ url('google_review_status_changed') }}",
			type: 'POST',
			data: {
            _token: CSRF_TOKEN, 
            status_changed_to: status_changed_to,
            user_id: '{{Auth::user()->id}}',
		},
		success: function (data) {
			location.reload();
		},
		error: function (error) {

		}
      });
	}
</script>


<script>
  $(document).ready(function() {
    $('#datatable').DataTable();
} );
 </script>

<script>
	function normal_review_integration_not(){
		var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
		var normal_review_integration_not = '';
		if($('#normal_review_integration_not').is(":checked")){
			normal_review_integration_not = 1;
		}else{
			normal_review_integration_not = 0;
		}
		$.ajax({
			url: "{{ url('normal_review_integration_not') }}",
			type: 'POST',
			data: {
            _token: CSRF_TOKEN, 
            normal_review_integration_not: normal_review_integration_not,
            user_id: '{{Auth::user()->id}}',
		},
		success: function (data) {
			location.reload();
		},
		error: function (error) {

		}
      });
	}
</script>