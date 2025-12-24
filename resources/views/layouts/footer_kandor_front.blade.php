
<!-- Footer Section Begin -->
<section class="footer-section_cstm">

	<div class="footer_bottom">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 text-center">
					<div class="copyright-text">
						<p> Kandor © | <script>document.write(new Date().getFullYear());</script> {{ __('All rights reserved') }} </p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
		
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>		
<script src="{{ url('/') }}/assets/js/owl.carousel.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
 
 
 
<script>
function toggleShow () {
  var el = document.getElementById("box_cstm");
  el.classList.toggle("show");
}
</script> 
<script>
	function openNav() {
	  document.getElementById("mySidenavs").style.width = "100%";
	  $(".closebtn").css("display", "block");
	}

	function closeNav() {
	  document.getElementById("mySidenavs").style.width = "0";
	  $(".closebtn").css("display", "none");
	}
	 
    $(window).scroll(function(){
      var sticky = $('.custm_header_section'),
          scroll = $(window).scrollTop();

      if (scroll >= 8) sticky.addClass('fixed_sticky');
      else sticky.removeClass('fixed_sticky');
    });  
</script>
<script>
	$('.text_list_owl').owlCarousel({
	    loop:true,
		autoplay: true,
	    margin:30,
	    nav:false,
		dots: false,
		items:1,
		autoplayHoverPause: true,
		animateOut: 'slideOutUp',
		animateIn: 'slideInUp',
		slideSpeed: 500,
		autoplaySpeed: 500,
	    responsive:{
	        0:{
	            items:1
	        },
	        480:{
	            items:1
	        },
	        767:{
	            items:1
	        }
	    }
	})   
</script>
 <script>
	$('.business_unit_owl').owlCarousel({
	    loop:true,
		autoplay: true,
	    margin:30,
	    nav:false,
		dots: true,
		items:6,
	    responsive:{
	        0:{
	            items:1
	        },
	        480:{
	            items:2
	        },
	        767:{
	            items:5
	        },
	        992:{
	            items:6
	        }
	    }
	}) 
</script> 	

<script type="text/javascript">  
    var url = "{{ url('lang') }}";
    $(".Langchange").change(function(){
        window.location.href = url + "/"+ $(this).val();
    });  
</script>

<script type="text/javascript">  
    var url2 = "{{ url('currency') }}";
    $(".currencychange").change(function(){
        window.location.href = url2 + "/"+ $(this).val();
    });  
</script>

<script>
	function getPData(){
		var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
		var search_data = $("#box_cstm").val();
		$.ajax({
			url: "{{ url('get_partner_data') }}",
			type: 'POST',
			data: {_token: CSRF_TOKEN, search_data:search_data},
			dataType: 'JSON',
			success: function (result) { 
				var suggestionBox = document.getElementById("suggestion-box");
				if(result.data != ''){
					suggestionBox.innerHTML = "";
					var listGroup = document.createElement("div");
					listGroup.className = "list-group";
					listGroup.id = "suggestion-list";
					suggestionBox.appendChild(listGroup);
					result.data.forEach(function(item) {
						var listItem = document.createElement("a");
						listItem.href = "{{ url('listing_detail') }}" + '/' + item.id;
						listItem.className = "list-group-item list-group-item-action";
						listItem.innerText = item.business_name;
						listGroup.appendChild(listItem);
					});
				}else{
					$("#suggestion-list").remove();
				}
			}
		}); 
	}
</script>

<script>
	function expand_field(){
		$("#box_cstm").addClass("search__box_expend");
	}
</script>

</body>

</html>