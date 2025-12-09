@extends('Layouts.AdminMaster')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* General Body Styling */
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #2c3e50;
        }

        /* Form Container */
        .form-container {
            width: 60%;
            margin: 30px auto;
            padding: 30px;
            background-color: #ecf0f1;
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Heading Styling */
        h2 {
            text-align: center;
            color: #fff;
            background-color: #3498db;
            padding: 15px;
            border-radius: 8px;
            margin-top: 30px;
            font-size: 24px;
        }

        /* Label Styling */
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #34495e;
        }

        /* Input Fields and Select Dropdowns */
        select, input[type="text"], input[type="number"], textarea, input[type="file"] {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border-radius: 4px;
            border: 2px solid #7f8c8d;
            font-size: 16px;
            background-color: #f9fafb;
            transition: border-color 0.3s, background-color 0.3s;
        }

        select:focus, input[type="text"]:focus, input[type="number"]:focus, textarea:focus, input[type="file"]:focus {
            border-color: #3498db;
            background-color: #eaf2f8;
            outline: none;
        }

        /* Radio Button Styling */
        .radio-group {
            display: flex;
            align-items: center;
            margin-top: 15px;
        }

        .radio-option {
            margin-right: 15px;
        }

        /* Submit Button Styling */
        input[type="submit"] {
            margin-top: 20px;
            padding: 12px 25px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #2980b9;
        }

        /* Success Alert */
        .alert {
            background-color: #3498db;
            color: white;
            padding: 15px;
            margin-top: 20px;
            border-radius: 5px;
            text-align: center;
        }

    </style>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function() {
            // Fetch locations based on selected district
            $('#districtid').change(function() {
                var districtid = $(this).val(); 
                if (districtid) {
                    $.ajax({
                        url: '/getLocations/' + districtid,
                        type: 'GET',
                        success: function(data) {
                            $('#locationid').empty(); 
                            $('#locationid').append('<option value="">Select a location</option>');
                            $.each(data, function(key, value) {
                                $('#locationid').append('<option value="' + value.locationid + '">' + value.locationname + '</option>');
                            });
                        }
                    });
                } else {
                    $('#locationid').empty();
                    $('#locationid').append('<option value="">Select a location</option>');
                }
            });
        });
    </script>
</head>
<body>

    <div class="form-container">
        <center><h2>Edit Package</h2></center>
        
        <!-- Edit Package Form -->
        <form action="{{route('updatepackage', $packages->packageid)}}" method="POST" enctype="multipart/form-data">
            @csrf

            <label for="packagename">Enter Package Name</label>
            <input type="text" id="packagename" name="packagename" value="{{$packages->packagename}}" required>

            <label for="district">Select District</label>
            <select name="districtid" id="districtid" required>
                <option value="">--Select District--</option>
                @foreach($districts as $district)
                    <option value="{{ $district->districtid }}" {{ $district->districtid == $packages->location->districtid ? 'selected' : '' }}>
                        {{ $district->districtname }}
                    </option>
                @endforeach
            </select>

            <label for="location">Select Location</label>
            <select name="locationid" id="locationid" required>
                <option value="">--Select Location--</option>
                <option value="{{ $packages->locationid }}" selected>{{ $packages->location->locationname }}</option>
            </select>

            <label for="category">Select Category</label>
            <select name="categoryid" required>
                <option value="">--Select Category--</option>
                @foreach($categorys as $category)
                    <option value="{{ $category->categoryid }}" {{ $category->categoryid == $packages->categoryid ? 'selected' : '' }}>
                        {{ $category->categoryname }}
                    </option>
                @endforeach
            </select>

            <label for="noofpersons">Enter the Number of Persons</label>
            <input type="number" id="noofpersons" name="noofpersons" placeholder="Enter the No of Persons" required value="{{$packages->noofpersons}}">

            <label for="amount">Enter the Amount</label>
            <input type="number" id="amount" name="amount" placeholder="Enter the Amount" required value="{{$packages->amount}}">

            <label for="description">Enter Description</label>
            <textarea id="description" name="description" placeholder="Enter the Description" rows="4" required>{{$packages->description}}</textarea>

            <label for="destination">Enter Destination</label>
            <textarea id="destination" name="destination" placeholder="Enter the Destination" rows="4" required>{{$packages->destination}}</textarea>

            <div class="radio-group">
                <label for="food">Food</label>
                <label class="radio-option">
                    <input type="radio" name="food" value="Yes" {{ $packages->food == 'Yes' ? 'checked' : '' }}> Yes
                </label>
                <label class="radio-option">
                    <input type="radio" name="food" value="No" {{ $packages->food == 'No' ? 'checked' : '' }}> No
                </label>
            </div>

            <div class="radio-group">
                <label for="stay">Stay</label>
                <label class="radio-option">
                    <input type="radio" name="stay" value="Yes" {{ $packages->stay == 'Yes' ? 'checked' : '' }}> Yes
                </label>
                <label class="radio-option">
                    <input type="radio" name="stay" value="No" {{ $packages->stay == 'No' ? 'checked' : '' }}> No
                </label>
            </div>

            <input type="hidden" name="oldimage" value="{{$packages->packageimage}}">
            <img src="{{asset('uploads/'.$packages->packageimage)}}" width="100px" alt=""><br><br>
            <input type="file" id="packageimage" name="packageimage" placeholder="Choose the Photo"><br>

            <input type="submit" value="Update"> 

            @if(session('success'))
                <div class="alert">
                    {{ session('success') }}
                </div>
            @endif
        </form>
    </div>

</body>
</html>
@endsection
