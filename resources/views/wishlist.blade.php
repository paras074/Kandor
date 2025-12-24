 <x-kandoruser-layout> 
 <style>
.booking-block {display:none;}
.footer {padding:  0 !important; margin:  0 !important; }
</style>
 
 <div class="wishlist-page">
 
	<div class="wishlist-banner--header">
		<div class="container">
			<h1>Wishlist</h1>
		</div>
	</div>
	<div class="wishlist-order">
		<div class="container">
			@if(count($wishlist) > 0)
				<div class="wishlist-header">
					<h2>Your Wishlist Services/Products</h2>
				</div>
			@endif
			<div class="wishlist-items">
				
				@if(count($wishlist) > 0)
					<div class="listing-card">
						@foreach($wishlist as $wish)
							<?php
								$redirect_url = '';
								if($wish['multiple_location'] == 1){
									$redirect_url = url('details/'.$wish['business_profile_id'].'/'.$wish['product_service_key'].'?loc_key=0');
								}else{
									$redirect_url = url('details/'.$wish['business_profile_id'].'/'.$wish['product_service_key']);
								}
							?>
							<div class="listing-item">
								<div class="product-item-category" style="cursor:pointer; background: {{ $wish['card_color'] }} " onclick="redirect_to_detail('<?php echo $redirect_url ?>')">
									<div class="product-category-image" style="background: #fff;">
										<img class="product-category-inner-image" src="{{ $wish['product_image'] }}">
									</div>
									<div class="product-category-content">
										<p class="business_category">{{ $wish['service_product_business_company_category'] !='' ? $wish['service_product_business_company_category'] : 'Kandor' }}</p>
										<h3 class="product-category-heading" title="{{ $wish['service_product_name'] }}">{{ $wish['service_product_name'] }}</h3>
										<p>{{ $wish['service_product_description'] }}</p>
										<div class="product-btm-flex">
											<span class="product-category-link" style="color: #9146FA;">More Information &gt;</span>
											<a href="{{ url('remove-wishlist-item').'/'.$wish['id'] }}" class="delete-product" title="Remove from Wishlist"><i class="fa fa-trash"></i></a>
										</div>
									</div>
								</div>
							</div>
						@endforeach
					</div>
				@else
					<h5 class="text-danger text-center">Your wishlist is empty!</h5>
				@endif
				
			</div>
		</div>
	</div>
 </div>
 
<script>
	function redirect_to_detail(url) {
      window.location.href = url;
   }
</script> 
 
 </x-kandoruser-layout> 