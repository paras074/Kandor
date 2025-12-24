<x-app-layout>

   <div class="business_profile_main px-0">

      <div class="cstm_business_profile border-gray-200">

         <div class="nk-block-head nk-block-head-sm">

            <div class="card-bordered custm_radius_spr p-2 mb-4">

               <div class="card_header mb-0 pb-0">

                  <div class="row align-items-center">

                     <div class="col-lg-12 mb-2">

                        <div class="business_Div">

                           <h3 class="dasbord_titles">Select Date</h3>

                        </div>

                     </div>

                     <div class="main-date-div col-md-10 mb-2">

                        <div id="reportrange" class="date-range-div pull-left" style="background: #fff;cursor: pointer;padding: 5px 10px;width: 100%;border: 1px solid #ccc;">

                           <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;

                           <span></span> 

                           <i class="fa fa-caret-left" id="prevMonthBtn"></i>

                           <i class="fa fa-caret-right" id="nextMonthBtn"></i>

                           <b class="caret"></b>





                        </div>

                     </div>

                     <div class="col-md-2 mb-2">

                        <div class="business_Div">

                           <div class="preview-icon-wrap d-flex align-items-center justify-content-end" style="width: 100%;">

                              <a class="cstm_btns_edit" id="date_submit" style="width: 100%;">

                              <span>Submit</span></a>

                           </div>

                        </div>

                     </div>

                  </div>

               </div>

            </div>

            <div class="download-pdf-button">
               <form action="{{url('generate-pdf')}}" method="get">
                  <input type="hidden" id="startDate" name="startDate" value="">
                  <input type="hidden" id="endDate" name="endDate" value="">
                  <input type="hidden" id="user__id" name="user__id" value="{{Auth::user()->id}}">
                  <!-- <input class="generate-pdf" type="submit" value="Download PDF"> -->
                  <button class="generate-pdf" type="submit">
                     <em class="icon ni ni-download"></em> 
                     <span>Download PDF</span>
                  </button>
               </form>

            </div>

            <div class="app-data-here" id="app-data-here">


            </div>

         </div>

      </div>

   </div>

   <style>
      [data-star] {
   text-align:left;
   font-style:normal;
   display:inline-block;
   position: relative;
   unicode-bidi: bidi-override;
   top: 1px;
   }
   [data-star]::before { 
   display:block;
   content: '★★★★★';
   color: #ddd;
   font-size: 18px;
   }
   [data-star]::after {
   white-space:nowrap;
   position:absolute;
   top:0;
   left:0;
   content: '★★★★★';
   width: 0;
   color: #eab11f;
   overflow:hidden;
   height:100%;
   font-size: 18px;
   }
   [data-star^="0.1"]::after{width:2%}
   [data-star^="0.2"]::after{width:4%}
   [data-star^="0.3"]::after{width:6%}
   [data-star^="0.4"]::after{width:8%}
   [data-star^="0.5"]::after{width:10%}
   [data-star^="0.6"]::after{width:12%}
   [data-star^="0.7"]::after{width:14%}
   [data-star^="0.8"]::after{width:16%}
   [data-star^="0.9"]::after{width:18%}
   [data-star^="1"]::after{width:20%}
   [data-star^="1.1"]::after{width:22%}
   [data-star^="1.2"]::after{width:24%}
   [data-star^="1.3"]::after{width:26%}
   [data-star^="1.4"]::after{width:28%}
   [data-star^="1.5"]::after{width:30%}
   [data-star^="1.6"]::after{width:32%}
   [data-star^="1.7"]::after{width:34%}
   [data-star^="1.8"]::after{width:36%}
   [data-star^="1.9"]::after{width:38%}
   [data-star^="2"]::after{width:40%}
   [data-star^="2.1"]::after{width:42%}
   [data-star^="2.2"]::after{width:44%}
   [data-star^="2.3"]::after{width:46%}
   [data-star^="2.4"]::after{width:48%}
   [data-star^="2.5"]::after{width:50%}
   [data-star^="2.6"]::after{width:52%}
   [data-star^="2.7"]::after{width:54%}
   [data-star^="2.8"]::after{width:56%}
   [data-star^="2.9"]::after{width:58%}
   [data-star^="3"]::after{width:60%}
   [data-star^="3.1"]::after{width:62%}
   [data-star^="3.2"]::after{width:64%}
   [data-star^="3.3"]::after{width:66%}
   [data-star^="3.4"]::after{width:68%}
   [data-star^="3.5"]::after{width:70%}
   [data-star^="3.6"]::after{width:72%}
   [data-star^="3.7"]::after{width:74%}
   [data-star^="3.8"]::after{width:76%}
   [data-star^="3.9"]::after{width:78%}
   [data-star^="4"]::after{width:80%}
   [data-star^="4.1"]::after{width:82%}
   [data-star^="4.2"]::after{width:84%}
   [data-star^="4.3"]::after{width:86%}
   [data-star^="4.4"]::after{width:88%}
   [data-star^="4.5"]::after{width:90%}
   [data-star^="4.6"]::after{width:92%}
   [data-star^="4.7"]::after{width:94%}
   [data-star^="4.8"]::after{width:96%}
   [data-star^="4.9"]::after{width:98%}
   [data-star^="5"]::after{width:100%}

      </style>

</x-app-layout>

<script>

   $(document).ready(function() {

   

       $('#datatable').DataTable();

   

   });

   

</script>


<script type="text/javascript">
        $(function() {
			// var start = moment().subtract(3, 'months');
			var start = moment().startOf('month');
			var end = moment();
			
			setTimeout(() => {$("#date_submit").trigger("click");}, 800);


			function cb(start, end) {
				$('#reportrange span').html(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
				$('#startDate').val(start.format('YYYY-MM-DD'));
    			$('#endDate').val(end.format('YYYY-MM-DD'));
			}

			function updateDateRange(start, end) {
				$('#reportrange').data('daterangepicker').setStartDate(start);
				$('#reportrange').data('daterangepicker').setEndDate(end);
				cb(start, end);
			}

			$('#reportrange').daterangepicker({
				startDate: start,
				endDate: end,
				ranges: {
					'Today': [moment(), moment()],
					'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
					'Last 7 Days': [moment().subtract(6, 'days'), moment()],
					'Last 30 Days': [moment().subtract(29, 'days'), moment()],
					'This Month': [moment().startOf('month'), moment().endOf('month')],
					'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
				}
			}, cb);

			$('#prevMonthBtn').on('click', function() {
				var newStart = start.clone().subtract(1, 'month');
				var newEnd = end.clone().subtract(1, 'month');
				updateDateRange(newStart, newEnd);
			});

			$('#nextMonthBtn').on('click', function() {
				var newStart = start.clone().add(1, 'month');
				var newEnd = end.clone().add(1, 'month');
				updateDateRange(newStart, newEnd);
			});

			cb(start, end);

			//#date_submit
			$(document).on("click","#date_submit",function() {
				jQuery(".download-pdf-button").hide();

					$("body").removeClass("active-loader");						
					$("body").find(".active-loader-span").remove();						

				var startDate = $('#startDate').val();
    			var endDate = $('#endDate').val();
    			var user__id = $('#user__id').val();
				var csrfToken = $('meta[name="csrf-token"]').attr('content');

				$.ajax({
					url: '<?=  env("APP_URL") ?>/report_data',
					type: 'POST',
					data: {
						startDate : startDate,
						endDate : endDate,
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
						jQuery("#app-data-here").html(response);
						if(response.length > 100){
							jQuery(".download-pdf-button").show();
						}
						$("body").removeClass("active-loader");						
						$("body").find(".active-loader-span").remove();		
					
					},
					error: function(response) {
	
					}
				});
			});



			


           	 jQuery('#start_date_pic').datetimepicker({
                 format: 'L'
             });
			 jQuery('#end_date_pic').datetimepicker({
                 format: 'L'
             });
			 jQuery('#start_time_pic').datetimepicker({
                 format: 'LT'
             });
			 jQuery('#end_time_pic').datetimepicker({
                 format: 'LT'
             });
        });
    </script>