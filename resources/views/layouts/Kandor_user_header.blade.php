<?php
   $get_user = Auth::user();
   $user = Auth::user();
   if($get_user){
      $user_id = $get_user->id;
      $current_month = \Carbon\Carbon::now()->format('m-Y');
      $default_flows = [
         'stage_one_assessment_opened',
         'stage_one_assessment_done'
      ];
      $expected_flow_map = [];
      $pending_pillar_id = [];
      $health_pillars = \App\Models\Health_pillar::where('have_stage_1_assessment', 1)->orderBy('order_by', 'ASC')->get();
      $health_pillars = $health_pillars->toArray();
      foreach ($health_pillars as $pillar) {
         $name = $pillar['name'];
         $expected_flow_map[$pillar['id']] = $default_flows;
      }
      $main_status = 'completed';
      foreach ($health_pillars as $pillar) {
         $pillarId = $pillar['id'];
         $pillar_name = $pillar['name'];
         $userFlows = \App\Models\Point_submission::where('user_id', $user_id)
            ->where('pillar_id', $pillarId)
            ->where('month', $current_month)
            ->pluck('flow_name')
            ->unique()
            ->toArray();
         $expected_flows = $expected_flow_map[$pillarId];
         if (array_diff($expected_flows, $userFlows)) {
            $pending_pillar_id[] = $pillarId;
            $status = 'not_completed';
            $main_status = 'not_completed';
         } else {
            $status = 'completed';
         }
      }
   }

   if($main_status == 'not_completed'){
      ?>
         @if(!Route::is('front.assessment'))
            <script>location.href = "{{url('homenew')}}";</script>
         @endif 
      <?php
   }


   $show_chat = false;
   $is_company_admin = false;
	$selected_tier = '';

   $company_id = '';

	if($user){
		if($user->companyreferrel != null || $user->companyreferrel != ''){
			$get_company_data = \App\Models\Ad_company::where('companyslug', $user->companyreferrel)->first();

         $company_id = $get_company_data->id;

			if($user->deactivate == 0){
				if($user->is_company_admin == 1){
					$is_company_admin = true;
				}else{
					$is_company_admin = false;
				}
			}else{
				$is_company_admin = false;
			}

			if($get_company_data){
				$get_tier = $get_company_data->tier;
				if($get_tier == 'kandor_advocate'){
					$selected_tier = 'Kandor Advocate Plan';
					$show_chat = true;
				}else{
					$selected_tier = 'Kandor Assess Plan';
				}
			}
		}
	}

   $get_all_main_categories = \App\Models\Main_categories::get();

?>

<!-- Front Home Page Header -->
<header id="myHeader" class="site-header user-header">
   <nav class="navbar navbar-expand-lg">
      <div class="container">
         <div class="d-flex w-100 justify-content-between align-items-center">
            <div class="header-logo">
               <a class="navbar-brand" href="/">
               <img src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor-main-logo">
               </a>
            </div>
            <div class="top-left-main">
               <div class="main-menu">
                  <button class="btn navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                     <span></span>
                     <span></span>
                     <span></span>
                  </button>
                  <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                     <div class="offcanvas-header">
                        <a class="navbar-brand" href="/">
                           <img src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor-main-logo">
                        </a>
                        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                     </div>
                     <div class="offcanvas-body align-items-center">
                        <div class="nav-menu">
                           <ul class="navbar-nav ms-auto mb-lg-0 navmenuitems">

                              @foreach($get_all_main_categories as $key => $value)
                                 <li class="">
                                    <a href="@if(!Route::is('front.assessment')){{url('/listing?business_company_category=')}}{{$value->slug}}@else javascript:void(0) @endif" style="color:{{$value->text_color}}; background:{{$value->primary_color}}">{{$value->name}}</a>
                                 </li>
                              @endforeach

                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="Kendor-user-search-block">
                  <div class="Kendor-user-block">
                     <ul class="menu_navigation">
                        @if (Route::has('login'))
                           @auth
                              @if(Auth::user()->roles =='sprovider')
                                 <li>
                                    <a href="{{ url('/dashboard') }}">My Account</a>
                                 </li>
                              @endif
                                 <li class="dropdown mynav">
                                    <a href="#" class="main-menu-toggle">
                                       <i class="fa-solid fa-circle-user"></i> 

                                       @if(!empty(Auth::user()->companyreferrel) && Auth::user()->user_wallets)
                                          <p class="gbp-user-i">£@if(Auth::user()->user_wallets){{Auth::user()->user_wallets->amount}}@else 0 @endif</p>
                                       @endif

                                       <i class="fa-solid fa-bars"></i>
                                    </a>
                                    <ul class="dropdown-menu">
                                       <li>
                                          <a href="javascript:void(0);" class="tpl">
                                             <i class="fa-solid fa-user"></i> {{Auth::user()->firstname}}
                                          </a>
                                       </li>
                                       <li>
                                          <a class="tpl" href="{{ url('/homenew') }}">
                                             <i class="fa fa-dashboard" aria-hidden="true"></i><span>Home</span>
                                          </a>
                                       </li>
                                       <li>
                                          <a class="tpl" href="{{ url('/customer') }}/dashboard">
                                             <i class="fa-solid fa-circle-user" aria-hidden="true"></i> <span>Profile</span>
                                          </a>
                                       </li>
                                       <li>
                                          <a class="tpl" href="{{ url('wishlist') }}">
                                             <i class="fa-solid fa-heart" aria-hidden="true"></i> <span>Wishlist</span>
                                          </a>
                                       </li>
                                       @if(Auth::user()->email_verify =='1')
                                          @if(Auth::user()->user_status =='approved' )
                                             @if( !empty(Auth::user()->companyreferrel))
                                                <!-- <li>
                                                   <a class="tpl" href="{{url('/customer')}}/company">
                                                      <i class="fa fa-info-circle" aria-hidden="true"></i>
                                                      <span>Account Information</span>
                                                   </a>
                                                </li> -->
                                                <li>
                                                   <a class="tpl" href="{{url('/customer')}}/wallet_history">
                                                      <i class="fa fa-history" aria-hidden="true"></i>
                                                      <span>Wallet History</span>
                                                   </a>
                                                </li>
                                             @endif
                                          @endif
                                       @endif
									   
									    <li>
                                          <a class="tpl" href="{{url('/customer')}}/order_history"><i class="fa fa-arrows-alt" aria-hidden="true"></i><span>Order history</span> </a>
                                       </li>
									   	<li>
												<a class="tpl" href="{{url('/customer')}}/personal-result">
													<i class="fa-solid fa-heart" aria-hidden="true"></i>
													<span>My Scores</span>
												</a>
											</li>


                                       @if($show_chat)
                                          <li>
                                             <a class="tpl" href="{{url('customer/user-chat-history')}}">
                                                <i class="fa fa-comments-o" aria-hidden="true"></i>
                                                <span>Chat History</span>
                                             </a>
                                          </li>
                                       @endif

                                       @if($is_company_admin)
                                          <li>
                                             <a class="tpl" href="{{url('customer/view-company-report')}}/{{$company_id}}">
                                                <i class="fa fa-file-text-o" aria-hidden="true"></i>
                                                <span>View Company Report</span>
                                             </a>
                                          </li>
                                       @endif

                                       <li>
                                          <a class="tpl" href="{{url('customer/user-faqs')}}">
                                             <i class="fa fa-question-circle" aria-hidden="true"></i>
                                             <span>FAQ</span>
                                          </a>
                                       </li>

                                       <li>
                                          <a class="tpl" href="{{url('customer/help')}}">
                                             <i class="fa fa-handshake-o" aria-hidden="true"></i>
                                             <span>Help</span>
                                          </a>
                                       </li>

                                       <li>
                                          <a class="tpl" href="#" data-bs-toggle="modal" data-bs-target="#contactModal">
                                             <i class="fa fa-phone" aria-hidden="true"></i>
                                             <span>Contact</span> 
                                          </a>
                                       </li>
                                       <li class="submenu">
                                          <form method="POST" action="{{ route('logout') }}">
                                             @csrf  
                                             <a class="tpl" href="{{route('logout')}}" onclick="event.preventDefault(); this.closest('form').submit();">
                                                <i class="fa fa-sign-out" aria-hidden="true"></i><span>Logout</span>
                                             </a>
                                          </form>
                                       </li>
                                    </ul>
                                 </li>
                              @else
                                 <li><a href="{{ route('login') }}">Login</a></li>
                                 <li><a href="{{ route('user_register') }}">Register</a></li>
                           @endauth
                        @endif
                     </ul>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </nav>
</header>

<div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" bis_skin_checked="1" aria-hidden="true" style="display: none;">
	<div class="modal-dialog modal-dialog-centered common-modal-popup" bis_skin_checked="1">
		<div class="modal-content" bis_skin_checked="1">
			<div class="modal-header" bis_skin_checked="1">
				<h5 class="modal-title" id="contactModalLabel">Contact Us</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>

			<div class="modal-body" bis_skin_checked="1">
				<ul class="list-unstyled mb-0">
				  <li><i class="fa fa-phone"></i><strong>Phone:</strong> <a href="tel:+442039665819">+442039665819</a></li>
				  <li><i class="fa fa-envelope"></i><strong>Email:</strong> <a href="mailto:usersupport@k.works">usersupport@k.works</a></li>
				  <li><i class="fa fa-whatsapp"></i><strong>WhatsApp:</strong> <a href="https://wa.me/442039665819" target="_blank">+442039665819</a></li>
				</ul>
			</div>

		</div>
	</div>
</div>

@if( Route::is('search-results') || Route::is('search-results-new') || Route::is('search-results-new-nltk'))
   <section class="search-middle-home">
      <div class="container">
         <div class="row">
            <div class="col-12">
               <div class="form-search-bar">
                  <div class="kandor-ai-search">
                     <div class="kandor-top-search">
                        <form class="ai_search_new" action="#" method="GET">                      
                           <div class="search-category-form-group" >
                              <input class="category_list_control list_control search_text search_text_control" onkeyup="getPData()" type="text" name="search_text" required
                                 placeholder="A bit anxious? Full of energy? Bored of being inside?"
                                 value="" />

                                 <div id="suggestion-box" class="suggestion-box header-search-iso"></div>   
                           </div>
                           <div class="search_filed_kandor_cstm">                            							  
                              <div class="new_search_cstm_btnlist categorynserch " onclick="nlp_search('not_reset', 'from_field')" name="submit"  value="Search">     
                                 <svg width="39" height="39" viewBox="0 0 39 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16.16 30.3C24.0964 30.3 30.53 23.8664 30.53 15.9301C30.53 7.99372 24.0964 1.56006 16.16 1.56006C8.2237 1.56006 1.79004 7.99372 1.79004 15.9301C1.79004 23.8664 8.2237 30.3 16.16 30.3Z" stroke="white" stroke-width="3" stroke-miterlimit="10"></path>
                                    <path d="M26.0898 26.3201L37.6898 37.92" stroke="white" stroke-width="3" stroke-miterlimit="10"></path>
                                 </svg>
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
@endif


