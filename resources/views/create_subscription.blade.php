<x-guest-layout>

    <article class="card_pay_cart" style="margin: 300px">
        <div class="card_body_cart">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="nav-tab-card">
                    <form role="form" method="POST" id="paymentForm" action="{{ url('/handle_subscription')}}">
                        @csrf
                        <div class="formcart_detail">
                            <p class="mb-3 text-danger" id="stripe_token_error"></p>
                            <input type='hidden' name='stripeToken' id='stripe-token-id'>
                            <label for="username">Full name (on the card)</label>
                            <input type="text" class="form-control fullName" name="fullName" placeholder="Full Name" value="Test">
                        </div>

                        <div class="formcart_detail">
                            <label for="cardNumber">Card number</label>
                            <div class="card_section">
                                <div class="">
                                    <input type="text" class="form-control cardNumber" name="cardNumber" id="cardNumber" placeholder="Card Number" value="4242424242424242">
                                </div>
                                <div class="input-group-append">
                                    <span class="input-group-text text-muted">
                                        <i class="fa fa-cc-visa fa-lg pr-1"></i>
                                        <i class="fa fa-cc-amex fa-lg pr-1"></i>
                                        <i class="fa fa-cc-mastercard fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="detailcart_form">
                            <div class="row m-0">
                                <div class="col-md-8 col-sm-8 col-8 p-0">
                                    <div class="cart_group">
                                        <label><span class="hidden-xs">Expiration</span> </label>
                                        <div class="year_month" style="display:flex;">
                                            <div class="col-md-6 year-class">
                                                <select class="form-control" name="month" id="card__month">
                                                    <option value="">MM</option>
                                                    @foreach(range(1, 12) as $month)
                                                        <option value="{{$month}}">{{$month}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6 year-class">
                                                <select class="form-control" name="year" id="card__year">
                                                    <option value="">YYYY</option>
                                                    @foreach(range(date('Y'), date('Y') + 10) as $year)
                                                        <option value="{{$year}}">{{$year}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-4 col-sm-4 col-4 p-0">
                                    <div class="cart_group">
                                        <label data-toggle="tooltip" title="" data-original-title="3 digits code on back side of the card">CVV 
                                            <i class="fa fa-question-circle"></i>
                                        </label>
                                        <input id="uk_cvv" type="text" class="form-control cvv" placeholder="CVV" name="cvv" value="123">
                                    </div>
                                </div>


                                <button class="subscribe btn btn-confirm_pay" type="button" onclick="card_payment_btn()"> Confirm </button>

                                
                            </div>
                        </div> 
                    </form>
                </div>
            </div>
        </div>
    </article>



    <script src="https://js.stripe.com/v2/"></script>    
    
    <script>
        function card_payment_btn(){
            var card__number = $("#cardNumber").val();
            var card__month = $("#card__month").val();
            var card__year = $("#card__year").val();
            var uk_cvv = $("#uk_cvv").val();
            if(card__number != '' && card__month != '' && card__year != '' && uk_cvv != ''){
                createToken()
            }else{
                alert("Please enter card details");
            }
        }

        function createToken(){
            // paras stripe key 
            Stripe.setPublishableKey("pk_test_51InIeRKjlJJl1IgeSVUgphrKbU6z6gquvFIJZtyGFjfI0Dz8GQPsAQYeaE4vTAhcAIokV6hSRAc8lBQ1mxnPSHDV00k7DEOM03");
            Stripe.createToken({
                number: document.getElementById('cardNumber').value,
                exp_month: document.getElementById('card__month').value,
                exp_year: document.getElementById('card__year').value,
                cvc: document.getElementById('uk_cvv').value
            }, stripeResponseHandler);
        }

        function stripeResponseHandler(status, response) {
            if (response.error) {
                $('#stripe_token_error').text(response.error.message);
                $('#stripe-token-id').val('');
            } else {
                var token = response['id'];
                $('#stripe-token-id').val(token);
                $("#paymentForm").submit();
            }
        }
    </script>

</x-guest-layout>