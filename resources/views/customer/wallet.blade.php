<x-customer-layout>
    <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Dashboard') }}
    </h2>
  </x-slot>
  <div class="py-12 dff">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
    @if(Auth::user()->email_verify !='1')
      Please Verify your email id.
    @else
      @if(Auth::user()->user_status =='unapproved')
        Please wait For your account Active .
      @elseif(Auth::user()->user_status =='Wait')
      Your Account is not active . <p>
      {{Auth::user()->accountverify_message}}</p>
          <p>
            <a href="{{ url('/') }}/updateprofile">Click Hear</a> to update profile.
          </p> 
      @else
        <div class="nk-content ">
            <div class="container-fluid">
              <div class="nk-content-inner">
                <div class="nk-content-body">
                  
                  <div class="nk-block">
                    <div class="row g-gs">
                      <div class="col-xxl-8">
                        <div class="card card-bordered card-full">
                          <div class="card-inner">
                            <div class="card-title-group">
                              <div class="card-title">
                                <h6 class="title">
                                  <span class="me-2">Transaction</span>
                                  <a href="#" class="link d-none d-sm-inline">See History</a>
                                </h6>
                              </div>
                              <div class="card-tools">
                                <ul class="card-tools-nav">
                                  <li>
                                    <a href="#">
                                      <span>Paid</span>
                                    </a>
                                  </li>
                                  <li>
                                    <a href="#">
                                      <span>Pending</span>
                                    </a>
                                  </li>
                                  <li class="active">
                                    <a href="#">
                                      <span>All</span>
                                    </a>
                                  </li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="card-inner p-0 border-top">
                            <div class="nk-tb-list nk-tb-orders">
                              <div class="nk-tb-item nk-tb-head">
                                <div class="nk-tb-col">
                                  <span>No.</span>
                                </div>
                                
                                <div class="nk-tb-col tb-col-md">
                                  <span>Date</span>
                                </div>
                                <div class="nk-tb-col tb-col-lg">
                                  <span>Company Ref</span>
                                </div>
                                <div class="nk-tb-col">
                                  <span>Amount</span>
                                </div>
                                <div class="nk-tb-col">
                                  <span class="d-none d-sm-inline">Status</span>
                                </div>
                                <div class="nk-tb-col">
                                  <span>&nbsp;</span>
                                </div>
                              </div>
                              <div class="nk-tb-item">
                                <div class="nk-tb-col">
                                  <span class="tb-lead">
                                    <a href="#">#1</a>
                                  </span>
                                </div>
                                
                                <div class="nk-tb-col tb-col-md">
                                  <span class="tb-sub"></span>
                                </div>
                                <div class="nk-tb-col tb-col-lg">
                                  <span class="tb-sub text-primary"></span>
                                </div>
                                <div class="nk-tb-col">
                                  <span class="tb-sub tb-amount"> <span>USD</span>
                                  </span>
                                </div>
                                <div class="nk-tb-col">
                                  <span class="badge badge-dot badge-dot-xs bg-success">Paid</span>
                                </div>
                                <div class="nk-tb-col nk-tb-col-action">
                                  <div class="dropdown">
                                    <a class="text-soft dropdown-toggle btn btn-icon btn-trigger" data-bs-toggle="dropdown">
                                      <em class="icon ni ni-more-h"></em>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-xs">
                                      <ul class="link-list-plain">
                                        <li>
                                          <a href="#">View</a>
                                        </li>
                                        <li>
                                          <a href="#">Invoice</a>
                                        </li>
                                        <li>
                                          <a href="#">Print</a>
                                        </li>
                                      </ul>
                                    </div>
                                  </div>
                                </div>
                              </div>
                             
                            </div>
                          </div>
                          <div class="card-inner-sm border-top text-center d-sm-none">
                            <a href="#" class="btn btn-link btn-block">See History</a>
                          </div>
                        </div>
                      </div>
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
</x-customer-layout>