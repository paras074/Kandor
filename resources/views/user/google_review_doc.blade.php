<x-app-layout> 
    <div class="payment-method_Dv">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="addpabel-image">
                        <x-slot name="header">     
                            <h2 class="font-semibold text-xl text-gray-800 leading-tight"> {{ __('Google Review Documentaion') }} </h2>  
                        </x-slot>
                        <div class="py-4">
                            <div class="custm_boxshadow border-gray-200 cstm-img_Add">
                                <div class="stripe_google_cstm">
                                    <div class="card-bordered custm_radius_spr p-3">
                                        <div class="row"> 
                                            <div class="col-lg-12">
                                                <h2 class="payment_title mb-3">Google Review Documentation</h2>
                                                <div class="firds_sec">
                                                    <h5>1. How to enable and get Google API Key:</h5>
                                                    <ul>
                                                        <li>a.) First go to the Google Cloud Console <a href="https://console.cloud.google.com/" target="_blank">https://console.cloud.google.com</a></li>
                                                        <li>b.) Create and Select your project
                                                            <div class="info_img mt-2 mb-2">
                                                                <a href="{{ url('/') }}/images/api1.png" target="_blank"><img src="{{ url('/') }}/images/api1.png" alt=""></a>
                                                            </div>
                                                        </li>
                                                        <li>c.) Go to APIs & Services and Enable APIs & services
                                                            <div class="info_img mt-2 mb-2">
                                                                <a href="{{ url('/') }}/images/api2.png" target="_blank"><img src="{{ url('/') }}/images/api2.png" alt=""></a>
                                                            </div>
                                                        </li>
                                                        <li>d.) Click on Enable APIs & services
                                                            <div class="info_img mt-2 mb-2">
                                                                <a href="{{ url('/') }}/images/api3.png" target="_blank"><img src="{{ url('/') }}/images/api3.png" alt=""></a>
                                                            </div>
                                                        </li>
                                                        <li>e.) Click on Places API and Enable it
                                                            <div class="info_img mt-2 mb-2">
                                                                <a href="{{ url('/') }}/images/api4.png" target="_blank"><img src="{{ url('/') }}/images/api4.png" alt=""></a>
                                                            </div>
                                                            <div class="info_img mt-2 mb-2">
                                                                <a href="{{ url('/') }}/images/api4_1.png" target="_blank"><img src="{{ url('/') }}/images/api4_1.png" alt=""></a>
                                                            </div>
                                                        </li>
                                                        <li>f.) After Enable Places API, go to Credentials
                                                            <div class="info_img mt-2 mb-2">
                                                                <a href="{{ url('/') }}/images/api5.png" target="_blank"><img src="{{ url('/') }}/images/api5.png" alt=""></a>
                                                            </div>
                                                        </li>
                                                        <li>g.) Click on Create Credentials
                                                            <div class="info_img mt-2 mb-2">
                                                                <a href="{{ url('/') }}/images/api6.png" target="_blank"><img src="{{ url('/') }}/images/api6.png" alt=""></a>
                                                            </div>
                                                        </li>
                                                        <li>h.) Click on API Key
                                                            <div class="info_img mt-2 mb-2">
                                                                <a href="{{ url('/') }}/images/api7.png" target="_blank"><img src="{{ url('/') }}/images/api7.png" alt=""></a>
                                                            </div>
                                                        </li>
                                                        <li>i.) Get your API Key
                                                            <div class="info_img mt-2 mb-2">
                                                                <a href="{{ url('/') }}/images/api8.png" target="_blank"><img src="{{ url('/') }}/images/api8.png" alt=""></a>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                                
                                                <div class="secnd_sec">
                                                    <h5>2. How to get the Place ID:</h5>
                                                    <ul>
                                                        <li>a.) Go to the Place ID finder link 
                                                            <a href="https://developers.google.com/maps/documentation/javascript/examples/places-placeid-finder" target="_blank">https://developers.google.com/maps/documentation/javascript/examples/places-placeid-finder</a>
                                                        </li>
                                                        <li>b.) Enter your Place Name
                                                            <div class="info_img mt-2 mb-2">
                                                                <a href="{{ url('/') }}/images/gdocpi__1.png" target="_blank"><img src="{{ url('/') }}/images/gdocpi__1.png" alt=""></a>
                                                            </div>
                                                        </li>
                                                        <li>c.) Select your Place
                                                            <div class="info_img mt-2 mb-2">
                                                                <a href="{{ url('/') }}/images/gdocpi__2.png" target="_blank"><img src="{{ url('/') }}/images/gdocpi__2.png" alt=""></a>
                                                            </div>
                                                        </li>
                                                        <li>d.) Get your Place ID
                                                            <div class="info_img mt-2 mb-2">
                                                                <a href="{{ url('/') }}/images/gdocpi__3.png" target="_blank"><img src="{{ url('/') }}/images/gdocpi__3.png" alt=""></a>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="info_img mt-2 mb-2">
                                                                <a href="{{ url('/') }}/images/gdocpi__4.png" target="_blank"><img src="{{ url('/') }}/images/gdocpi__4.png" alt=""></a>
                                                            </div>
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
    </div>
</x-app-layout>