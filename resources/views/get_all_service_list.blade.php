<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Service List</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');
        body{
            padding: 10px;
            font-family: "Roboto", sans-serif;
            font-weight: 400;
            font-style: normal;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 40px 0 ;
        }
        th{
            width: 18%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
            line-height: 1.5;
        }
        th {
            background-color: #f2f2f2;
        }
        ul {
            margin: 10px 0;
            background: #f2f2f2;
            border: 1px solid #d5d5d5;
        }
        li {
            line-height: 1.5;
            padding: 10px 0;
        }
    </style>
</head>
<body>
    @foreach($data as $item)
        <table>
            <tr>
                <th>Business Name</th>
                <td>{{ $item['business_name'] }}</td>
            </tr>
            <tr>
                <th>Address</th>
                <td>{{ $item['address'] }}</td>
            </tr>
            <tr>
                <th>ID</th>
                <td>{{ $item['id'] }}</td>
            </tr>
            <tr>
                <th>User ID</th>
                <td>{{ $item['user_id'] }}</td>
            </tr>
            <tr>
                <th>Search Keywords</th>
                <td>{{ $item['search_keyword'] }}</td>
            </tr>
            <tr>
                <th>Services</th>
                <td>
                    @foreach ($item['services'] as $value)
                        <ul>
                            <li><b>Service Name</b>: {{$value['service_name']}}</li>
                            <li><b>Service Description</b>: {{$value['service_description']}}</li>
                            <li><b>Service Category</b>: {{$value['service_category']}}</li>
                        </ul>
                    @endforeach
                </td>
            </tr>
        </table>
    @endforeach
</body>
</html>
