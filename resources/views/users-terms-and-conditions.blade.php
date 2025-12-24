<?php $get_user_tc = \App\Models\Privacy_policy_and_terms::where('type', 'user_terms')->first() ?>
<x-kandorguest-layout>
  <section class="faq-container user_tc">
    <div class="container">
      @if($get_user_tc->content){!! $get_user_tc->content !!}@endif 
  </section>
</x-kandorguest-layout>