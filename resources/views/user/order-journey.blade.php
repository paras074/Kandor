<x-app-layout>
    <div class="cstm-service_book">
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
        <div class="paymnt_stripe border-gray-200 order_journey">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="div2_strip border card_box-bordered text-center p-4">
                        <h2 class="stripe_head">Order Journey</h2>
                        <p class="stripe_para">Please select your journey</p>
                        <form action="{{route('partner.order_journey')}}" method="POST" id="order_journey_form">
                            @csrf
                            <div class="grid mt-3">
                                <label class="card_box" style="pointer-events:none;">
                                    <input name="order_journey" class="radio" type="radio" value="0" @if($get_the_user_order_journey == 0) checked @endif onchange="update_order_journey()" style="pointer-events:none;">
                                    <span class="plan-details">
                                        <span class="plan-type">Option 1</span>
                                        <span class="plan-cost">Manual Operation</span>
                                        <span>This option is the Manual Operation, in which seller completes order manually</span>
                                    </span>
                                </label>
                                <label class="card_box" style="pointer-events:none;">
                                    <input name="order_journey" class="radio" type="radio" value="1" @if($get_the_user_order_journey == 1) checked @endif onchange="update_order_journey()" style="pointer-events:none;">   
                                    <span class="plan-details">
                                        <span class="plan-type">Option 2</span>
                                        <span class="plan-cost">Discount Code</span>
                                        <span>In this option, seller provides 100% discount codes to the customers</span>
                                    </span>
                                </label>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>function update_order_journey(){$('form#order_journey_form').submit();}</script>
</x-app-layout>