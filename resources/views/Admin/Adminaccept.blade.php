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

        th,
        td {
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

        .edit-btn,
        .delete-btn {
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
    <center>
        <h2><b>Accept/Reject</b></h2>
    </center>
    <table>
        <thead>
            <tr>
                <th>SI.NO</th>
                <th>Package Details</th>
                <th>Customer Details</th>
                <th>Tour Date</th>
                <th>Booking Date</th>
                <th>No of Persons</th>
                <th>Status</th>

                <th>Total Amount</th>
                <th>Accept</th>
                <th>Reject</th>

            </tr>
        </thead>
        @foreach($bookings as $index => $booking)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{$booking->package->packagename}}</td>
                <td>
                    {{$booking->customer->customername}}<br>
                    {{$booking->customer->email}}<br>
                    {{$booking->customer->contact}}<br>
                </td>
                <td>{{$booking->tourdate}}</td>
                <td>{{$booking->bookingdate}}</td>
                <td>{{$booking->numberofpersons}}</td>
                <td>{{$booking->status}}</td>
                <td>{{$booking->totalamount}}</td>
                <td><a class="btn btn-success" href="{{ route('addremark', ['bookingid' => $booking->bookingid]) }}"
                        onclick="return confirm('Are you sure you want to Accept?');">Accept</a></td>
                <td><a class="btn btn-danger" href="{{ route('rejectrequest', ['bookingid' => $booking->bookingid]) }}"
                        onclick="return confirm('Are you sure you want to Reject?');">Reject</a></td>

            </tr>
        @endforeach
    </table>
</body>

</html>
<script>
    @if(session('success'))
        alert("{{ session('success') }}");
    @endif
</script>
@endsection