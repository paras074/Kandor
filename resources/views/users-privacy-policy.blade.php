<?php $get_user_pp = \App\Models\Privacy_policy_and_terms::where('type', 'user_privacy_policy')->first() ?>
<x-kandorguest-layout>
   
    <section class="faq-container user_pp">
        <div class="container">
            @if($get_user_pp->content){!! $get_user_pp->content !!}@endif
        </div>
    </section>
    <style>
        .df {list-style-type: none !important;}
        .lisiting {font-weight: 900 !important;font-size: 15px;}
    </style>
</x-kandorguest-layout>