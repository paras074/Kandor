<x-guest-layout>

<style>
    .form-group{
        margin: 30px 0;
    }
</style>
    <section style="padding: 200px 0;">
        <div class="container">
            <form method="POST" action="{{ route('all_booking') }}">
                @csrf
                <input type="hidden" name="id" value="<?php echo isset($all_bookings_detail->id) && $all_bookings_detail->id ? $all_bookings_detail->id : '' ?>">

                <div class="form-group">
                    <label for="user_id">Customer</label>
                    <select class="form-control" id="user_id" name="user_id" required>
                        <option value="">--</option>
                        @foreach($bodycorporate_user as $user)
                            <?php 
                                $selected = isset($all_bookings_detail->user_id) && $all_bookings_detail->user_id == $user->id ? 'selected' : '';
                            ?>
                            <option <?php echo $selected ?> value="{{$user->id}}">{{$user->firstname}} {{$user->lastname}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select class="form-control" id="category_id" name="category_id" required onchange="get_details()">
                        <option value="">--</option>
                        @foreach($all_company_cat_data as $acc)
                            <?php 
                                $selected = isset($all_bookings_detail->category_id) && $all_bookings_detail->category_id == $acc->id ? 'selected' : '';
                            ?>
                            <option <?php echo $selected ?> value="{{$acc->id}}">{{$acc->category_name}}</option>
                        @endforeach
                    </select>
                </div>


                <div class="form-group">
                    <label for="profile_id">Profile</label>
                    <select class="form-control" id="profile_id" name="profile_id" required>
                        @if(count($profile_data) > 0)
                            <option value="">--</option>
                            @foreach($profile_data as $profile)
                                <?php 
                                    $selected = isset($all_bookings_detail->profile_id) && $all_bookings_detail->profile_id == $profile['id'] ? 'selected' : '';
                                ?>
                                <option <?php echo $selected ?> data-services = "{{json_encode($profile['service'])}}" value="{{$profile['id']}}">{{$profile['profile_name']}}</option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <input type="hidden" class="form-control" id="currency" name="currency" value="gbp">

                <div class="form-group">
                    <label for="service_name">Service Name</label>
                    <select class="form-control" id="service_name" name="service_name" required>
                    </select>
                </div>

                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="text" class="form-control" id="price" name="price" value="<?php echo isset($all_bookings_detail->price) && $all_bookings_detail->price ? $all_bookings_detail->price : '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="service_name">Service</label>
                    <select class="form-control" id="service_id" name="service_id" required>
                        <option value="">--</option>
                        @foreach($all_services as $as)
                            <?php 
                                $selected = isset($all_bookings_detail->service_id) && $all_bookings_detail->service_id == $as->id ? 'selected' : '';
                            ?>
                            <option <?php echo $selected ?> value="{{ $as->id }}">{{ $as->service_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="paid_from">Paid From</label>
                    <select class="form-control" id="paid_from" name="paid_from" required>
                        <option value="">--</option>
                        <option <?php echo isset($all_bookings_detail->paid_from) && $all_bookings_detail->paid_from == 'card' ? 'selected' : '' ?> value="card">Card</option>
                        <option <?php echo isset($all_bookings_detail->paid_from) && $all_bookings_detail->paid_from == 'wallet' ? 'selected' : '' ?> value="wallet">Wallet</option>
                    </select>
                </div>
               
                <div class="form-group">
                    <label for="booking_date">Booking Date</label>
                    <input type="date" class="form-control w-25" id="booking_date" name="booking_date" value="<?php echo isset($all_bookings_detail->booking_date) && $all_bookings_detail->booking_date ? $all_bookings_detail->booking_date : '' ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>

            </form>
        </div>
    </section>    


    <script>

        var selectedServiceName = <?php echo json_encode(isset($all_bookings_detail->service_name) ? $all_bookings_detail->service_name : ''); ?>;
        var selectedProfileId = $('#profile_id').val();
        if(selectedProfileId != ''){
            var selectedProfileServices = $('#profile_id option:selected').data('services');
            $('#service_name').empty().append('<option value="">--</option>');
            if (selectedProfileServices) {
                selectedProfileServices.forEach(function(service) {
                    var selected = '';
                    if (selectedServiceName === service.name) {
                        selected = 'selected';
                    }
                    $('#service_name').append('<option value="' + service.name + '" data-price="' + service.price + '" ' + selected + '>' + service.name + '</option>');
                });
            }
        }


        $('#profile_id').on('change', function() {
            var selectedProfileId = $(this).val();
            var selectedProfileServices = $('#profile_id option:selected').data('services');
            $('#service_name').empty().append('<option value="">--</option>');
            if (selectedProfileServices) {
                selectedProfileServices.forEach(function(service) {
                    $('#service_name').append('<option value="' + service.name + '" data-price="' + service.price + '">' + service.name + '</option>');
                });
            }
            $('#service_name').trigger('change');
        });
        $('#service_name').on('change', function() {
            var selectedServicePrice = $(this).find('option:selected').data('price');
            $('#price').val(selectedServicePrice);
        });


        function get_details(){
            var category_id = $('#category_id').val();
            if(category_id != ''){
                var csrfToken = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: 'get__profile_data',
                    type: 'POST',
                    data: {
                        category_id : category_id,
                    },
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': csrfToken 
                    },
                    success: function(response) {
                        var profile_id = $('#profile_id');
                        profile_id.empty();
                        profile_id.append('<option value="">--</option>');
                        $.each(response, function(index, profile) {
                            var option = $('<option>');
                            option.attr('value', profile.id);
                            option.text(profile.profile_name);
                            var services = [];
                            $.each(profile.service, function(i, service) {
                                services.push({
                                    name: service.name,
                                    price: service.price
                                });
                            });
                            option.attr('data-services', JSON.stringify(services));
                            profile_id.append(option);
                        });
                    },
                    error: function(response) {

                    }
                });
            }
        }
    </script>

</x-guest-layout>