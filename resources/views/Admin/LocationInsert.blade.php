@extends('Layouts.AdminMaster')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>District and Location Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #2c3e50; /* Dark background for the page */
        }

        h2 {
            text-align: center;
            color: #fff;
            background-color: #3498db; /* Blue background for the heading */
            padding: 10px; /* Reduced padding */
            border-radius: 8px;
            margin-top: 30px;
            font-size: 20px; /* Reduced font size */
        }

        .form-container {
            width: 60%;
            margin: 30px auto;
            padding: 30px;
            background-color: #ecf0f1; /* Light gray background for the form */
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #34495e; /* Darker text color for readability */
        }

        select, input[type="text"] {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border-radius: 4px;
            border: 2px solid #7f8c8d;
            font-size: 16px;
            background-color: #f9fafb; /* Light background for input fields */
            transition: border-color 0.3s, background-color 0.3s;
        }

        select:focus, input[type="text"]:focus {
            border-color: #3498db;
            background-color: #eaf2f8; /* Light blue background on focus */
            outline: none;
        }

        select:hover, input[type="text"]:hover {
            border-color: #888;
        }

        .error-message {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }

        input[type="submit"], #cancelButton {
            margin-top: 20px;
            padding: 10px 20px; /* Reduced padding */
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px; /* Reduced font size */
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover, #cancelButton:hover {
            background-color: #2980b9;
        }

        #cancelButton {
            background-color: #e74c3c;
        }

        .button {
            display: inline-block;
            border-radius: 4px;
            background-color: #1abc9c;
            border: none;
            color: #FFFFFF;
            text-align: center;
            font-size: 16px; /* Reduced font size */
            padding: 8px 16px; /* Reduced padding */
            width: 160px; /* Reduced width */
            transition: all 0.5s;
            cursor: pointer;
            margin: 0;
            position: absolute;
            top: 134px;
            left: 70%;
            transform: translateX(-50%);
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

        .button:hover {
            background-color: #16a085;
        }

        input[type="submit"]:hover {
            background-color: #2980b9;
        }

        #cancelButton:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <center><h2>Add Location</h2></center>

        <!-- View Location Button on the right side -->
        <a href="{{ route('ViewLocation') }}" style="text-decoration: none;">
            <button class="button">
                <span>View Location</span>
            </button>
        </a>

        <!-- Location Form -->
        <form action="{{ route('locationinsert') }}" method="POST" id="location">
            @csrf
            <label for="district">Select District</label>
            <select name="districtid" id="district">
                <option value="">--select district--</option>
                @foreach($districts as $district)
                    <option value="{{ $district->districtid }}" 
                        {{ old('districtid') == $district->districtid ? 'selected' : '' }}>{{ $district->districtname }}
                    </option>
                @endforeach
            </select>
            @error('districtid') 
                <span class="error-message">{{ $message }}</span> 
            @enderror

            <label for="location">Enter Location</label>
            <input type="text" id="location" name="location" placeholder="Enter the location" value="{{ old('location') }}">
            @error('location')
                <span class="error-message">{{ $message }}</span>
            @enderror
            <br>

            <input type="submit" value="Submit">
            <input type="button" id="cancelButton" value="Cancel">
        </form>
    </div>

    <script>
        // Check if there's a success message in the session
        @if(session('success'))
            // Display the success message in an alert box
            alert("{{ session('success') }}");
        @endif

        // Cancel button logic
        document.getElementById('cancelButton').addEventListener('click', function() {
            document.getElementById('location').reset();
        });
    </script>
</body>
</html>
@endsection
