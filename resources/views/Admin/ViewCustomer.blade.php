@extends('Layouts.AdminMaster')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        table {
            width: 60%;
            margin: 20px auto;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .edit-btn, .delete-btn {
            padding: 5px 10px;
            border: none;
            cursor: pointer;
        }

        .edit-btn {
            background-color: #4CAF50;
            color: white;
        }

        .delete-btn {
            background-color: #f44336;
            color: white;
        }

        .edit-btn:hover {
            background-color: #45a049;
        }

        .delete-btn:hover {
            background-color: #e53935;
        }
    </style>
</head>
<body>
<center><h2><b>Customer View</b></h2></center>
    <table>
        <thead>
            <tr>
            <th>SI.NO</th>
                <th>Customer Name</th>
                <th>House Name</th>
                <th>District</th>
                <th>Location</th>
                <th>Pincode</th>
                <th>Contact</th>
                <th>Email</th>
                  
            </tr>
        </thead>
        @foreach($customers as $index => $customer)
        <tr>
        <td>{{ $index + 1 }}</</td>
        <td>{{$customer->customername}}</</td>
        <td>{{$customer->housename}}</</td>
        <td>{{$customer->location->district->districtname}}</</td>
        <td>{{$customer->location->locationname}}</</td>
        <td>{{$customer->pincode}}</</td>
        <td>{{$customer->contact}}</</td>
        <td>{{$customer->email}}</</td>
        
    </tr>
    @endforeach
    </table>
    @if(session('success'))
    <div class="alert alert-success" style="text-align: center;">
        {{ session('success') }}
    </div>
@endif
</body>
</html>
@endsection