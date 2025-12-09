@extends('Layouts.AdminMaster')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location View</title>
    <style>
        .button {
            display: inline-block;
            border-radius: 4px;
            background-color: black;
            border: none;
            color: #FFFFFF;
            text-align: center;
            font-size: 15px;
            padding: 10px 15px;  /* Adjust padding to make button more clickable */
            width: 150px;
            transition: all 0.5s;
            cursor: pointer;
            margin: 5px;
        }

        .button span {
            cursor: pointer;
            display: inline-block;
            position: relative;
            transition: 0.5s;
        }

        .button span:after {
            content: '\00bb'; /* Right arrow character */
            position: absolute;
            opacity: 0;
            top: 0;
            right: -20px;
            transition: 0.5s;
        }

        .button:hover span {
            padding-right: 25px; /* Space for the arrow on hover */
        }

        .button:hover span:after {
            opacity: 1;
            right: 0;
        }
    </style>
</head>
<body>
</body>
</html>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
    $(document).ready(function () {
        // Fetch locations based on selected district
        $('#district').change(function () {
            var district = $(this).val();
            if (district) {
                $.ajax({
                    url: '/getlocations/' + district, // Set routing
                    type: 'GET',
                    success: function (data) {
                        $('#location').empty();
                        let i = 1;
                        $.each(data, function (key, value) {
                            $('#location').append('<tr><td>' + i++ + '</td><td>' + value.locationname + '</td>' +
                                '<td><a href="/editlocation/' + value.locationid + '" class="btn btn-success">Edit</a></td>' +
                                '<td><a href="/deletelocation/' + value.locationid + '" class="btn btn-danger" onclick="return confirm(\'Are you sure you want to delete?\')">Delete</a></td>');
                        });
                    }
                });
            } else {
                $('#location').empty();
                $('#location').append('<tr><td>No data</td></tr>');
            }
        });
    });
</script>

<!-- Centered Heading -->
<div style="text-align: center;">
    <h2><b>Location View</b></h2>
</div>
<a href="{{route('LocationInsert')}}" style="text-decoration: none;">
    <button class="button" style="margin-left: 1080px;">
        <span>Add Location</span>
    </button>
</a>

<div class="row" style="padding-left:400px">
    <div class="col-md-6">
        <label>District:</label>
        <div class="mb-3">
            <select name="districtid" class="form-control" id="district" placeholder="Name" aria-label="Name"
                aria-describedby="email-addon">
                <option value="">Select a district</option>
                @foreach($districts as $district)
                    <option value="{{$district->districtid}}">{{$district->districtname}}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-1"></div>
    <div class="col-10">
        <div class="card mb-5">
            <div class="card-header pb-0">
                <h6>List Locations</h6>

                @if(session('success'))
                    <script>
                        alert('{{ session('success') }}');
                    </script>
                @endif

                <table class="table">
                    <thead>
                        <tr>
                            <th>Sl.No</th>
                            <th>Location</th>
                            <th colspan="2" style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="location">
                        @foreach($locations as $index => $location)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $location->locationname }}</td>
                                <td><a href="{{ route('editlocation', ['locationid' => $location->locationid]) }}">
                                    <button class="btn btn-success">Edit</button>
                                </a></td>
                                <td><a href="{{ route('deletelocation', ['locationid' => $location->locationid]) }}"
                                       onclick="return confirm('Are you sure you want to delete this location?')">
                                    <button class="btn btn-danger">Delete</button>
                                </a></td>
                            </tr>
                        @endforeach

                        @if($locations->isEmpty())
                            <tr>
                                <td colspan="4" class="text-center">No locations found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
