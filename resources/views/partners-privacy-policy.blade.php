<?php $get_partner_pp = \App\Models\Privacy_policy_and_terms::where('type', 'partner_privacy_policy')->first() ?>
<x-kandorguest-layout>
	<section class="faq-container partner_pp user_pp">
        <div class="container">
            @if($get_partner_pp->content){!! $get_partner_pp->content !!}@endif
        </div>
    </section>
    <style>
        .df {list-style-type: none !important;}
        .lisiting {font-weight: 900 !important;font-size: 15px;}
    </style>
</x-kandorguest-layout>