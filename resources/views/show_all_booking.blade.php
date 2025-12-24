<x-guest-layout>
    <style>
        table{
            font-size: 12px;
        }
    </style>
    <section style="padding: 200px 0;">
        <div class="container">
            <a href="/all_booking" class="bg-light" style="text-align: center;display: inline-block;padding: 5px;">Add New</a>
            <div class="row">
                <div class="col-lg-12">
                    <table class="w-100 table table-bordered">
                        <thead>
                            <th>#</th>
                            <th>Customer Name</th>
                            <th style="width: 20%;">Partner</th>
                            <th style="width: 20%;">Service/Product</th>
                            <th>Price</th>
                            <th style="width: 15%;">Category</th>
                            <th>Booking Date</th>
                            <th>Action</th>
                        </thead>
                        <tbody>
                            @foreach($all as $item)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$item['customer_name']}}</td>
                                    <td>{{$item['partner_name']}}</td>
                                    <td>{{$item['service_name']}}</td>
                                    <td>£{{$item['price']}} <br> Paid From: {{$item['paid_from']}}</td>
                                    <td>{{$item['category_name']}}</td>
                                    <td>{{ \Carbon\Carbon::parse($item['booking_date'])->format('F j, Y') }}</td>
                                    <td><a href="/all_booking?id={{$item['id']}}">Edit</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>