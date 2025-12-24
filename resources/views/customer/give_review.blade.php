<x-customer-layout>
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
    </style>
    @if(session()->has('message'))
		<div class="alert alert-success">
			{{ session()->get('message') }}
		</div>
	@endif
    <div class="cus_history_sect py-4 service_booking_Sct">
        <x-slot name="header1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Give Reviews
            </h2>
        </x-slot>
        <div class="histry_Wallt_cstm cstm_shadow_boxes border-gray-200">
            <div class="row">
                <div class="col-lg-12">
                    <div class="tablhistry_inner card-bordered custm_radius_spr">
                        <div class="table-responsive">
                            <table class="bookhistry_tbl min-w-full border-collapse block min-w-full" id="datatable">
                                <thead class="book_histry_thead">
                                    <tr class="t_head_row">
                                        <th class="p-2 border t-head bg-blue-600 text-white">S.No</th>
                                        <th class="p-2 border t-head bg-blue-600 text-white">Partner</th>
                                        <th class="p-2 border t-head bg-blue-600 text-white">Service/Product Name</th>
                                        <th class="p-2 border t-head bg-blue-600 text-white">Date/Time</th>
                                        <th class="p-2 border t-head bg-blue-600 text-white">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="book_histry_body">
                                    @if (count($orders) > 0)
                                        @foreach($orders as $key =>$order)
                                            <?php
                                                $booking_date = \Carbon\Carbon::parse($order->booking_date);
                                                $today = \Carbon\Carbon::now();
                                                $difference_in_days = $booking_date->diffInDays($today, false);
                                            ?>
                                            <?php if($difference_in_days >= 14): ?>
                                                <tr class="t_body_row">
                                                    <td class="p-2 border t_body_cstm">
                                                        <b></b>{{ ++$key }}
                                                    </td>
                                                    <td class="p-2 border t_body_cstm">
                                                        <b>@if($order->supplier){{$order->supplier->firstname}} {{$order->supplier->lastname}}@endif</b>
                                                        <br>
                                                        @if($order->supplier){{$order->supplier->email}}@endif
                                                    </td>
                                                    <td class="p-2 border t_body_cstm"> <b>{{ $order->service_name }}</b></td>
                                                    <td class="p-2 border t_body_cstm">
                                                        <b>@if($order->user_slot) ({{$order->user_slot->day}}) @endif</b>
                                                        <b>@if($order->booking_date)<?= date('M d, Y', strtotime($order->booking_date)) ?> @endif</b>
                                                        <br>
                                                        @if($order->user_slot){{$order->user_slot->start_time}}-{{$order->user_slot->end_time}}@endif
                                                    </td>
                                                    <td class="p-2 border t_body_cstm">
                                                    <?php
                                                    if($order->review_rating == NULL){
                                                    ?>
                                                        <!-- <button type="button" class="btn btn-primary accept_order" onclick="openReviewBox('{{$order->id}}')">Give Review</button> -->
                                                        <button type="button" class="btn btn-primary accept_order" data-bs-toggle="modal" data-bs-target="#exampleModal{{$order->id}}">
                                                            Give Review
                                                        </button>
                                                        <div class="modal fade" id="exampleModal{{$order->id}}" tabindex="-1" aria-labelledby="exampleModalLabel{{$order->id}}" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="exampleModalLabel{{$order->id}}">Submit Your Review</h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <form action="{{route('customer.submit_review')}}" method="POST">
                                                                            @csrf
                                                                            <input type="hidden" name="user_id" value="{{$order->user_id}}">
                                                                            <input type="hidden" name="partner_id" value="{{$order->profile_id}}">
                                                                            <input type="hidden" name="booking_id" value="{{$order->id}}">
                                                                            <div class="review_form">
                                                                                <div class="star-rating">
                                                                                    <input id="star-5{{$order->id}}" type="radio" name="rating" value="5" />
                                                                                    <label for="star-5{{$order->id}}" title="5 Stars">
                                                                                        <i class="active icon ni ni-star-fill" aria-hidden="true"></i>
                                                                                    </label>
                                                                                    <input id="star-4{{$order->id}}" type="radio" name="rating" value="4" />
                                                                                    <label for="star-4{{$order->id}}" title="4 Stars">
                                                                                        <i class="active icon ni ni-star-fill" aria-hidden="true"></i>
                                                                                    </label>
                                                                                    <input id="star-3{{$order->id}}" type="radio" name="rating" value="3" />
                                                                                    <label for="star-3{{$order->id}}" title="3 Stars">
                                                                                        <i class="active icon ni ni-star-fill" aria-hidden="true"></i>
                                                                                    </label>
                                                                                    <input id="star-2{{$order->id}}" type="radio" name="rating" value="2" />
                                                                                    <label for="star-2{{$order->id}}" title="2 Stars">
                                                                                        <i class="active icon ni ni-star-fill" aria-hidden="true"></i>
                                                                                    </label>
                                                                                    <input id="star-1{{$order->id}}" type="radio" name="rating" value="1" />
                                                                                    <label for="star-1{{$order->id}}" title="1 Star">
                                                                                        <i class="active icon ni ni-star-fill" aria-hidden="true"></i>
                                                                                    </label>
                                                                                </div>
                                                                                <textarea class="form-control" name="comment" rows="3" placeholder="Write Comment..."></textarea>
                                                                                <button type="submit" class="btn btn-primary mt-3 accept_order">Submit Review</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php 
                                                        } 
                                                        ?>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        @endforeach
                                    @else
									    <tr class="t_body_row">
                                            <td colspan="15" class="p-2 border t_body_cstm no-record-found">No Record Found!</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function openReviewBox(box) {
            $('.review_box').css('display', 'none');
            $("#review_box_" + box).slideToggle();
        }
    </script>
</x-customer-layout>
<script>
  $(document).ready(function() {
    $('#datatable').DataTable();
  });
</script>
 