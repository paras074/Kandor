<x-guest-layout> 
  <!-- Blog Details Hero Section Begin -->
    <section class="blog-hero-section set-bg" data-setbg="{{ url('/') }}/image/{{ $event->event_banner }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bh-text">
                      <h2>{{ $event->event_name }}</h2>
                        <!--ul>
                            <li><span>By <strong>John Smith</strong></span></li>
                            <li>February 21, 2019</li>
                            <li>No Comments</li>
                        </ul-->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Blog Details Hero Section End -->

<!-- Schedule Section Begin -->
    <section class="schedule-section spad">
        <div class="container">
             <div class="row">
                <div class="col-lg-12">
                    <div class="schedule-tab">
                       
                        <div class="tab-content">
                            <div class="tab-pane active" id="tabs-1" role="tabpanel">
							
                                <div class="st-content">
                                    <div class="container">
                                      	  <div class="row">
									
                                            
                                            <div class="col-lg-12">
                                                <div class="sc-text">
                                                    <h4>{{ $event->event_name }}</h4>
													<p>{{$event->event_des}}</p>
													<p>{{$event->event_category_id}}</p>
                                                    <ul>
                                                        <li><i class="fa fa-user"></i> {{ $event->name }}</li>
														
                                                        <li><i class="fa fa-envelope"></i> {{ $event->email }}
                                                        </li>
														<li><i class="fa fa-clock-o"></i> {{ $event->event_start_date }} : {{ $event->event_start_time }}</li>
                                                    <li><i class="fa fa-map-marker"></i> {{$event->event_location}}
                                                    </li>
                                                    </ul>
                                                </div>
                                            </div>
                                           
											
                                        </div>
                                    </div>
                                </div>
                                
                                 
								
                                
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    

                
         
   </x-guest-layout>