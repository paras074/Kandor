<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Dashboard') }}
    </h2>
  </x-slot>
  <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
      @if ($message = Session::get('success'))
        <div class="font-medium text-green-600 msg_txt">
          <strong>{{ $message }}</strong>
        </div>
      @endif

      @if ($errors = Session::get('error'))
        <div class="font-medium text-red-600 ">
          <strong>{{ $errors }}</strong>
        </div>
      @endif

      @if(Auth::user()->email_verify !='1')
        <p> Please Verify your email id.</p>
        <p>If you did not recieve verification email.Please click to <a class="resend" href="{{ url('/') }}/resend_mail">Re-send</a> </p>
      @else
        <div class="nk-content">
          <div class="container-fluid">
            <div class="nk-content-inner">
              <div class="nk-content-body">
                <div class="custm_company_sct py-4">
                  <div class="row justify-content-center">
                    @if( empty(Auth::user()->Business_profile))
                    <div class="col-lg-12">
                      <div class="cards_compny bg-white p-4">
                        <div class="card_headers border custm_radius bg_light_grey1 p-3 mb-4">
                          <h4 class="title_addcust">Welcome to Partner Dashboard.</h4>
                          <p class="profile_p">Your profile is incomplete:- <a class="incomplete_p" href="{{ url('/') }}/business_profile">please set up your business profile now.</a></p>
                        </div>
                      </div>
                    </div>
                    @endif
                    @if((Auth::user()->Business_profile))
                      @if(Auth::user()->Business_profile->profile_status != 'completed')
                        <div class="col-lg-12">
                          <div class="cards_compny bg-white p-4">
                            <div class="card_headers border custm_radius bg_light_grey1 p-3 mb-4">
                              <h4 class="title_addcust">Welcome to Partner Dashboard.</h4>
                              <p>Your profile is incomplete:- <a class="incomplete_p" href="{{ url('/') }}/business_profile">please set up your business profile now.</a></p>
                            </div>
                          </div>
                        </div>
                      @else
                        <div class="nk-block">
                          <h5>Your Account</h5>
                          <div class="row g-gs">
                            <div class="col-md-12">
                              <div class="card card-bordered card-full">
                                <div class="card-inner">
                                  <div class="card-title-group align-start mb-0">
                                    <div class="card-title">
                                      <h6 class="subtitle">Pending funds </h6>
                                    </div>
                                    <div class="card-tools">
                                      <em class="card-hint icon ni ni-help-fill" data-bs-toggle="tooltip" data-bs-placement="left" aria-label="Total Deposited" data-bs-original-title="This is the balance that is pending, soon to be in your available funds."></em>
                                    </div>
                                  </div>
                                  <div class="card-amount">
                                    <span class="amount"> {{$pending_amt}} <span class="currency currency-usd">GBP</span></span>
                                  </div>
                                </div>
                              </div>
                            </div>

                          </div>
                        </div>
                        <div class="nk-block">
                          <div class="row g-gs">
                            <div class="col-xxl-12">
                              <div class="card card-bordered card-full">
                                <div class="card-inner">
                                  <div class="card-title-group">
                                    <div class="card-title">
                                      <h6 class="title">
                                        <span class="me-2">Bookings</span>
                                        <a href="{{url('/services_order_detail')}}" class="link d-none d-sm-inline">See History</a>
                                      </h6>
                                    </div>
                                  </div>
                                </div>
                                <div class="card-inner p-0 border-top">
                                  <div class="nk-tb-list nk-tb-orders">
                                    <div class="nk-tb-item nk-tb-head">
                                      <div class="nk-tb-col">
                                        <span>S No.</span>
                                      </div>
                                      <div class="nk-tb-col tb-col-sm">
                                        <span>Customer</span>
                                      </div>
                                      <div class="nk-tb-col tb-col-md">
                                        <span>Scheduled For</span>
                                      </div>
                                      <div class="nk-tb-col tb-col-lg">
                                        <span>Order Name</span>
                                      </div>
                                      <div class="nk-tb-col">
                                        <span>Amount</span>
                                      </div>
                                      <div class="nk-tb-col">
                                        <span class="d-none d-sm-inline">Status</span>
                                      </div>
                                    </div>
                                    @if(count($booking_table) > 0)
                                      @foreach($booking_table as $key=>$order)
                                        <div class="nk-tb-item">
                                          <div class="nk-tb-col">
                                            <span class="tb-lead">
                                              <a href="#">{{ ++$key }}</a>
                                            </span>
                                          </div>
                                          <div class="nk-tb-col tb-col-sm">
                                            @if($order->user)
                                            <div class="user-card">
                                              <div class="user-avatar user-avatar-sm bg-purple">
                                                <span>{{substr($order->user->firstname, 0, 1)}}{{substr($order->user->lastname, 0, 1)}}</span>
                                              </div>
                                              <div class="user-name">
                                                <span class="tb-lead">{{$order->user->firstname}} {{$order->user->lastname}}</span>
                                                <span class="sub-text">{{$order->user->email}}</span>
                                              </div>
                                            </div>
                                            @endif
                                          </div>
                                          <div class="nk-tb-col tb-col-md">
                                            <span class="tb-sub">{{ $order->booking_date }} @if($order->bookingtable){{$order->bookingtable->service_start}}@endif</span>
                                          </div>
                                          <div class="nk-tb-col tb-col-lg">
                                            <span class="tb-sub text-primary">{{ $order->service_name }}</span>
                                          </div>
                                          <div class="nk-tb-col">
                                            <span class="tb-sub tb-amount">{{ $order->price }} <span>GBP</span>
                                            </span>
                                          </div>
                                          <div class="nk-tb-col">
                                            @if($order->bookingtable)@if($order->bookingtable->is_cancelled == 1)Cancelled @else {{ $order->bookingtable->status }} @endif @endif
                                          </div>
                                        </div>
                                      @endforeach
                                    @else
                                      <div class="nk-tb-item">
                                        <div class="nk-tb-col">
                                          <span class="tb-lead">
                                            No Record Found!
                                          </span>
                                        </div>
                                      </div>
                                    @endif
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      @endif
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
</x-app-layout>