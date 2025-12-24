<x-guest-layout>

    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_COMMON_API_KEY') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .map {
            height: 400px;
            width: 100%;
            margin-bottom: 20px;
        }
        .report-block-graph .category-list{
            align-items: center;
        }
        .page-break {
            page-break-after: always;
        }
        .current_route_name_companey_credit_details .custm_header_section,
        .current_route_name_companey_credit_details1 .custm_header_section,
        .current_route_name_companey_credit_details2 .custm_header_section {
            position: relative;
            background: #5F8670;
        }

        .banner_checkout_credit {
            background: #ECBD46;
            position: relative;
            overflow: hidden;
            background-position: center;
            background-size: cover;
            padding: 30px 0;
        }

        .company-login-divs {
            position: relative;
            padding: 70px 0;
        }

        .company-login-divs button.company-login-btn {
            background: #ECBD46;
            max-width: 200px;
            margin: 30px auto 20px;
            display: table;
            width: 100%;
            min-height: 50px;
            text-transform: capitalize;
            letter-spacing: 0;
            border: none !important;
        }

        .company-login-divs input#password {
            font-family: 'Nunito' !important;
            padding: 10px 15px;
            font-size: 15px;
            outline: none;
            height: 54px;
            color: #424242;
            border-radius: 3px;
            border: 1px solid #eee;
            background: #fefefe;
            box-shadow: none !important;
            font-weight: 400;
            line-height: 1.5;
        }

        .company-login-divs .card-header {
            background: #AFC3B8;
            padding: 15px 20px;
            color: #fff;
            font-size: 24px;
            font-weight: 600;
        }

        .company-login-divs form label {
            position: relative;
            display: block;
            font-weight: 600;
            padding-bottom: 15px;
        }

        .company-login-divs .card-body form {
            padding-top: 20px;
        }

        .company-login-divs .card {
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            border: none;
            position: relative;
        }

        .company-login-divs .card-body {
            padding-left: 40px;
            padding-right: 40px;
        }


        .custm_budget_sec {
            position: relative;
            padding: 70px 0;
        }

        .budget_header h3 {
            position: relative;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .custm_budget_sec table.tablecstm thead th {
            font-size: 16px;
            padding: 10px !important;
        }

        .current_route_name_companey_credit_details .custm_header_section.fixed_sticky,
        .current_route_name_companey_credit_details1 .custm_header_section.fixed_sticky,
        .current_route_name_companey_credit_details2 .custm_header_section.fixed_sticky {
            position: fixed;
        }
    </style>

    <main class="main_checkout banner_checkout_credit_main new-budget-dshboard" id="content" >
        <div class="compnay-report-banner">
			<div class="compnay-report_caption">
				<div class="container">
					<div class="row">
						<div class="col-lg-12 text-center">
							<h2 class="calendr_titles" style="position: relative; z-index: 1;">{{$companies[0]->companyname}} Company Report</h2> 
						</div>
					</div>
				</div>
			</div>
		</div> 

        @php
        if(isset($_GET['comp'])){
            $session_exist = Session::get('have_company_password');
            if(empty($session_exist) ||  $comp != $session_exist){
        @endphp

            <div class="company-login-divs">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">Login</div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('admin.company_login') }}">
                                        @csrf
                                        <div class="form-group">
                                            <label for="password">Password</label>
                                            <input type="password" class="form-control" id="password" name="password" required>
                                            <input type="hidden" class="form-control" name="company_name" value="<?= $comp ?>" required>
                                        </div>
                                        <div class="text-center mt-3">
                                            <button type="submit" name="submit"  class="company-login-btn btn btn-primary">Login</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @php } else { @endphp

            <div class="company-report-analysis">
                <div class="container">
                    <div class="row">
                        <div class="col-md-9 col-12">
                            <div class="report-block">
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="card-title">
                                                <i class="fa fa-users"></i>
                                                <h3>Unique Users</h3>
                                            </div>
                                            <div class="card-content">
                                                <p>{{$new_user}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="card-title">
                                                <i class="fa fa-money" aria-hidden="true"></i>
                                                <h3>Wellness Allowance</h3>
                                            </div>
                                            <div class="card-content">
                                                <p>£{{$wellness_allowance}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="card-title">
                                                <i class="pound">£</i>
                                                <h3>Total Budget</h3>
                                            </div>
                                            <div class="card-content">
                                                <p>£{{$total_budget}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="card-title">
                                                <i class="pound">£</i>
                                                <h3>Total Spend</h3>
                                            </div>
                                            <div class="card-content">
                                                <p>£{{$total_spend}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="card-title">
                                                <i class="pound">£</i>
                                                <h3>Remaining Budget</h3>
                                            </div>
                                            <div class="card-content">
                                                <p>£{{$total_budget - $total_spend}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="card-title">
                                                <i class="fa fa-percent" aria-hidden="true"></i>
                                                <h3>Engagement Rate</h3>
                                            </div>
                                            <div class="card-content">
                                                <p>{{$engagement_rate}}%</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="card flex-fill">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="card-title">
                                            <h3>{{$current_month}} Month Report</h3>
                                        </div>
                                        <div class="report-date-range"> 
                                            <select type="select" id="month" name="month" onchange="submit_form()">
                                                <?php
                                                    $current_month = Carbon\Carbon::now()->format('F');
                                                    $selected_month = isset($_GET['month']) ? Carbon\Carbon::parse($_GET['month'])->format('F') : $current_month;
                                                    $previous_months = [];
                                                    $previous_months[] = $current_month;
                                                    for ($i = 1; $i <= 3; $i++) {
                                                        $previous_months[] = Carbon\Carbon::now()->subMonths($i)->format('F');
                                                    }
                                                    foreach ($previous_months as $month) {
                                                        $value = Carbon\Carbon::parse("first day of $month")->startOfMonth()->toDateTimeString();
                                                        $selected = ($selected_month == $month) ? 'selected' : '';
                                                        echo "<option value='$value' $selected>$month</option>";
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <!-- <div class="report-button">
                                            <button type="button" onclick="submit_form()">Select Month</button>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-8 col-12">
                            <div class="report-block-graph">
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <h2>Orders by Category</h2>
                                        <div class="orders-category-graph">
                                            @if(count($all_bookings) > 0)
                                                @foreach($order_by_category as $cat)
                                                <div class="category-list">
                                                    <div class="category-label">
                                                        <h3>{{$cat['name']}}</h3>
                                                    </div>
                                                    <div class="category-graph">
                                                        <div class="progress">
                                                            <div class="progress-bar" role="progressbar" aria-valuenow="{{$cat['percentage']}}" aria-valuemin="0" aria-valuemax="100" style="max-width: {{$cat['percentage']}}%">
                                                                <span class="title">{{$cat['percentage']}}%</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            @else
                                                <p>No order has been made in this month!</p>    
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-block-graph">
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <h2>Orders by Date</h2>
                                        @if(count($all_bookings) > 0)
                                            <div class="markings text-center mb-2" style="width: 100%;">
                                                <span class="mx-2"><i style="color: #5f8670;" class="fa fa-circle"></i> 1st - 10th month</span>
                                                <span class="mx-2"><i style="color: #45b29d;" class="fa fa-circle"></i> 11th - 20th month</span>
                                                <span class="mx-2"><i style="color: #efc94c;" class="fa fa-circle"></i> 21st - month end</span>
                                            </div>
                                        @endif
                                        <div class="orders-category-graph">
                                            <div class="category-list">
                                                @if(count($all_bookings) > 0)
                                                    <div class="category-graph">
                                                        <div class="chart">
                                                            <span class="block" title="1st - 10th month">
                                                                <span class="value">{{$bookings_by_date['percentage_1_to_10']}}%</span>
                                                                <div class="hover-title">
                                                                    <h3>1st - 10th month</h3>
                                                                </div>
                                                            </span>
                                                            <span class="block" title="11th - 20th month">
                                                                <span class="value">{{$bookings_by_date['percentage_11_to_20']}}%</span>
                                                                <div class="hover-title">
                                                                    <h3>11th - 20th month</h3>
                                                                </div>
                                                            </span>
                                                            <span class="block" title="21st - month end">
                                                                <span class="value">{{$bookings_by_date['percentage_21_to_monthend']}}%</span>
                                                                <div class="hover-title">
                                                                    <h3>21st - month end</h3>
                                                                </div>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <script>
                                                        $('.value').each(function() {
                                                            var text = $(this).text();
                                                            $(this).parent().css('width', text);
                                                        });
                                                        $('.block').tooltip();
                                                    </script>
                                                @else
                                                    <p>No data yet!</p>    
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <style>
                                #currentMonthMap {
                                    height: 500px;
                                    width: 100%;
                                }
                                .no-orders {
                                    position: absolute;
                                    top: 50%;
                                    left: 50%;
                                    transform: translate(-50%, -50%);
                                    background-color: rgba(255, 255, 255, 0.8);
                                    padding: 10px;
                                    border-radius: 5px;
                                    font-size: 16px;
                                    color: #333;
                                    z-index: 1;
                                }
                            </style>
                            <div class="report-block-graph">
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <h2>Location</h2>
                                        <div class="orders-category-graph">
                                            <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_COMMON_API_KEY') }}"></script>
                                            <div class="map-budget">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="map-box">
                                                            <div class="graph-main">
                                                                <div id="currentMonthMap" class="map" style="height: 300px;"></div>
                                                                <div id="noOrdersMessage" class="no-orders" style="display: none;">No order has been made in this month!</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <script>
                                                function initMap(mapElementId, locations) {
                                                    var map = new google.maps.Map(document.getElementById(mapElementId), {
                                                        zoom: 8,
                                                        center: { lat: 0, lng: 0 }
                                                    });
                                                    var bounds = new google.maps.LatLngBounds();
                                                    if (locations.length === 0) {
                                                        document.getElementById('noOrdersMessage').style.display = 'block';
                                                    } else {
                                                        document.getElementById('noOrdersMessage').style.display = 'none';
                                                        for (var i = 0; i < locations.length; i++) {
                                                            var location = locations[i];
                                                            var marker = new google.maps.Marker({
                                                                position: { lat: location[0], lng: location[1] },
                                                                map: map
                                                            });
                                                            bounds.extend(marker.getPosition());
                                                        }
                                                        map.fitBounds(bounds);
                                                    }
                                                }
                                                var month_locations = [];
                                                var phpMap = <?php echo json_encode($map_current_month); ?>;
                                                for (var i = 0; i < phpMap.length; i++) {
                                                    var latLongString = phpMap[i].latlong;
                                                    var latLongArray = JSON.parse(latLongString);
                                                    month_locations.push(latLongArray);
                                                }
                                                initMap('currentMonthMap', month_locations);
                                            </script>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="report-block-graph">
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <h2>Popular Services</h2>
                                        <div class="report-services-list-main">
                                            @if(count($top_services_overall) > 0)
                                                @foreach($top_services_overall as $topser)
                                                    <div class="report-services-list">
                                                        <p>{{$topser['service_name']}}</p>
                                                        <span>{{$topser['category_name']}}</span>
                                                    </div>
                                                @endforeach
                                            @else
                                                <p>No order has been made in this month!</p>    
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-block-graph">
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <h2>Popular Employee Funded Services</h2>
                                        <div class="report-services-list-main">
                                            @if(count($emp_funded_service) > 0)
                                                @foreach($emp_funded_service as $empser)
                                                    <div class="report-services-list">
                                                        <p>{{$empser['service_name']}}</p>
                                                        <span>{{$empser['category_name']}}</span>
                                                    </div>
                                                @endforeach
                                            @else
                                                <p>There have been no employee funded orders yet</p>    
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @php } } @endphp
            
    </main>

    <button onclick="convertToPdf()" style="display: none;">Convert to PDF</button>

    <script>
        function submit_form() {
            var selected_month = document.getElementById("month").value;
            var current_url = window.location.href;
            var new_url;
            if (current_url.includes('month=')) {
                new_url = current_url.replace(/(month=)[^\&]+/, '$1' + encodeURIComponent(selected_month));
            } else {
                new_url = current_url + (current_url.includes('?') ? '&' : '?') + 'month=' + encodeURIComponent(selected_month);
            }
            window.location.href = new_url;
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <script>
        function convertToPdf() {
            var element = document.getElementById('content');

            html2pdf(element, {
                margin: 0.2,
                filename: 'report.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { dpi: 300, letterRendering: true },
                jsPDF: { unit: 'in', format: 'letter', orientation: 'landscape' },
                pagebreak: { mode: ['avoid-all', 'css', 'legacy'] },
            });
        }
    </script>
         
</x-guest-layout>