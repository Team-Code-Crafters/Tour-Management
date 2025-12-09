<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enhanced Registration Form</title>

    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #5c258d, #4389a2);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }

        .card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            width: 100%;
            padding: 30px;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card h2 {
            text-align: center;
            color: #444;
            margin-bottom: 20px;
            font-size: 2rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #444;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #4389a2;
            outline: none;
            box-shadow: 0 0 5px rgba(67, 137, 162, 0.5);
        }

        .form-group .error-message {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
        }

        .form-submit {
            margin-top: 20px;
            text-align: center;
        }

        .form-submit input {
            background: linear-gradient(135deg, #5c258d, #6e85b7);
            border: none;
            color: #fff;
            font-size: 16px;
            padding: 12px 30px;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .form-submit input:hover {
            background: linear-gradient(135deg, #4a2071, #5a6ea0);
        }

        .card-footer {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
        }

        .card-footer a {
            color: #5c258d;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }

        .card-footer a:hover {
            color: #4389a2;
        }

        @media (max-width: 600px) {
            .card {
                padding: 20px;
            }

            .card h2 {
                font-size: 1.5rem;
            }

            .form-group input,
            .form-group select {
                font-size: 14px;
            }

            .form-submit input {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Registration Form</h2>
        <form action="{{route('customerinsert')}}" enctype="multipart/form-data" method="POST" id="registrationForm">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" name="name" id="name" placeholder="Enter your name">
                @error('name')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Enter your email">
                @error('email')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="districtid">Select District</label>
                <select name="districtid" id="districtid">
                    <option value="">-- Select District --</option>
                    @foreach($districts as $district)
                    <option value="{{ $district->districtid }}">{{ $district->districtname }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="locationid">Select Location</label>
                <select name="locationid" id="locationid">
                    <option value="">-- Select Location --</option>
                    @foreach($locations as $location)
                    <option value="{{ $location->locationid }}">{{ $location->locationname }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="housename">House Name</label>
                <input type="text" name="housename" id="housename" placeholder="Enter your house name">
                @error('housename')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="pincode">Pincode</label>
                <input type="text" name="pincode" id="pincode" placeholder="Enter your pincode">
                @error('pincode')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="contact">Contact</label>
                <input type="tel" name="contact" id="contact" placeholder="Enter your contact number">
                @error('contact')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Create a username">
                @error('username')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Create a password">
                @error('password')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-submit">
                <input type="submit" value="Register">
            </div>
        </form>
 @if(session('success'))
    <script>
        alert("{{ session('success') }}");
        window.location = "{{ route('loginadmin') }}";
    </script>
@endif
        <div class="card-footer">
            Already have an account? <a href="{{ route('loginadmin') }}">Login here</a>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function() {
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
</body>

</html>
