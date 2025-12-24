<x-app-layout>
   <div class="business_profile_main px-0">
      <div class="cstm_business_profile border-gray-200">
         <div class="nk-block-head nk-block-head-sm">
            <div class="download-pdf-button">
               <form action="{{url('generate-pdf-summary')}}" method="get">
                  <input type="hidden" id="user__id" name="user__id" value="{{Auth::user()->id}}">
				  <button class="generate-pdf" type="submit"><em class="icon ni ni-download"></em> 
				<span>Download PDF</span></button>
               </form>
            </div>
            <div class="app-data-here" id="app-data-here">
            </div>
         </div>
      </div>
   </div>
</x-app-layout>

<script>
   $(document).ready(function() {
       $('#datatable').DataTable();
       
        var user__id = $('#user__id').val();
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
    	$.ajax({
    		url: '<?=  env("APP_URL") ?>/summary_report_data',
    		type: 'POST',
    		data: {
    			user__id : user__id,
    		},
    		dataType: "html",
    		headers: {
    			'X-CSRF-TOKEN': csrfToken 
    		},
    		beforeSend: function() {
    			$("body").addClass("active-loader");						
    			$("body").append("<span class='active-loader-span'></span>");						
    		},
    		success: function(response) {
    
          if(response.length > 100){
    				jQuery(".download-pdf-button").show()
    			}
    			jQuery("#app-data-here").html(response);
    			$("body").removeClass("active-loader");						
                $("body").find(".active-loader-span").remove();							
    		},
    		error: function(response) {
    
    		}
    	});
	
   });
</script>