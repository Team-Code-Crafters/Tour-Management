@extends('Layouts.AdminMaster')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Body Styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #2c3e50; /* Dark background */
        }

        /* Heading Styling */
        h2 {
            text-align: center;
            color: #fff;
            background-color: #3498db; /* Blue background */
            padding: 15px;
            border-radius: 8px;
            margin-top: 30px;
            font-size: 20px;
        }

        /* Form container */
        .form-container {
            width: 60%;
            margin: 30px auto;
            padding: 30px;
            background-color: #ecf0f1; /* Light gray background */
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            position: relative; /* Added for positioning the button */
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

        /* Radio Button Group */
        .radio-group {
            display: flex;
            align-items: center;
        }

        .radio-group label {
            margin-right: 10px;
        }

        /* Submit Button Styling */
        input[type="submit"], #cancelButton {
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

        input[type="submit"]:hover, #cancelButton:hover {
            background-color: #2980b9;
        }

        /* Cancel Button Styling */
        #cancelButton {
            background-color: #e74c3c;
        }

        /* View Package Button */
        .button {
            display: inline-block;
            border-radius: 4px;
            background-color: #1abc9c;
            border: none;
            color: #FFFFFF;
            text-align: center;
            font-size: 15px;
            padding: 10px 20px;
            width: 180px;
            transition: all 0.5s;
            cursor: pointer;
            margin: 5px;
            position: absolute; /* Position at the top-right corner */
            top: 5px;
            right: 28px;
        }

        .button span {
            cursor: pointer;
            display: inline-block;
            position: relative;
            transition: 0.5s;
        }

        .button span:after {
            content: '\00bb';
            position: absolute;
            opacity: 0;
            top: 0;
            right: -20px;
            transition: 0.5s;
        }

        .button:hover span {
            padding-right: 25px;
        }

        .button:hover span:after {
            opacity: 1;
            right: 0;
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

    <!-- Ajax to get subject related to course -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function() {
            // Fetch locations based on selected district
            $('#districtid').change(function() {
                var districtid = $(this).val();
                if (districtid) {
                    $.ajax({
                        url: '/getLocations/' + districtid, // Adjust the route as per your application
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
        <center><h2>Add Package</h2></center>

        <!-- View Package Button positioned at the top-right corner -->
        <a href="{{ route('ViewPackage') }}" style="text-decoration: none;">
            <button class="button">
                <span>View Package</span>
            </button>
        </a>

        <!-- Package Form -->
        <form action="{{ route('packageinsert') }}" enctype="multipart/form-data" method="POST" id="package">
            @csrf
            <label for="packagename">Package Name</label>
            <input type="text" id="packagename" name="packagename" placeholder="Enter the package name" required>

            <label for="district">Select District</label>
            <select name="districtid" id="districtid" required>
                <option value="">--select district--</option>
                @foreach($districts as $district)
                    <option value="{{ $district->districtid }}">{{ $district->districtname }}</option>
                @endforeach
            </select>

            <label for="location">Select Location</label>
            <select name="locationid" id="locationid" required>
                <option value="">--select location--</option>
                @foreach($locations as $location)
                    <option value="{{ $location->locationid }}">{{ $location->locationname }}</option>
                @endforeach
            </select>

            <label for="category">Select Category</label>
            <select name="categoryid" required>
                <option value="">--select category--</option>
                @foreach($categorys as $category)
                    <option value="{{ $category->categoryid }}">{{ $category->categoryname }}</option>
                @endforeach
            </select>

            <label for="noofpersons">Enter the No of Persons</label>
            <input type="number" id="noofpersons" name="noofpersons" placeholder="Enter the No of Persons" required>

            <label for="amount">Enter the Amount</label>
            <input type="number" id="amount" name="amount" placeholder="Enter the amount" required>

            <label for="description">Enter Description</label>
            <textarea id="description" name="description" placeholder="Enter the description" rows="2" required></textarea>

            <label for="destination">Enter Destination</label>
            <textarea id="destination" name="destination" placeholder="Enter the destination" rows="2" required></textarea>

            <div class="radio-group">
                <label for="food">Food</label>
                <label><input type="radio" name="food" value="Yes"> Yes</label>
                <label><input type="radio" name="food" value="No"> No</label>
            </div>

            <div class="radio-group">
                <label for="stay">Stay</label>
                <label><input type="radio" name="stay" value="Yes"> Yes</label>
                <label><input type="radio" name="stay" value="No"> No</label>
            </div>

            <label for="packageimage">Upload Package Image</label>
            <input type="file" id="packageimage" name="packageimage" required><br>

            <input type="submit" value="Submit">
            <input type="button" id="cancelButton" value="Cancel">
        </form>

        <script>
            // Cancel button logic
            document.getElementById('cancelButton').addEventListener('click', function() {
                document.getElementById('package').reset();
            });

            // Check for success message and display it as an alert
            @if(session('success'))
                alert("{{ session('success') }}");
            @endif
        </script>
    </div>
</body>
</html>
@endsection
