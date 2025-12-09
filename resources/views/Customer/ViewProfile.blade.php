@extends('Layouts/CustomerMaster')
@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Profile</title>
    <!-- Font Awesome for social media icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Global styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            color: #333;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 40px;
            color: #2c3e50;
            text-transform: uppercase;
        }

        /* Profile Card */
        .profile-card {
            background-color: #fff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .profile-card:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        /* Profile Image */
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin-bottom: 20px;
            border: 4px solid #1abc9c;
            object-fit: cover;
            transition: border-color 0.3s ease;
        }

        .profile-img:hover {
            border-color: #16a085;
        }

        .profile-name {
            font-size: 2rem;
            color: #34495e;
            margin: 10px 0;
            font-weight: 600;
        }

        /* Profile Info */
        .profile-info {
            font-size: 1.1rem;
            color: #7f8c8d;
            margin-top: 20px;
        }

        .profile-info ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .profile-info ul li {
            margin: 15px 0;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .profile-info ul li span {
            font-weight: 600;
            color: #2c3e50;
        }

        .profile-info ul li:hover {
            color: #1abc9c;
        }

        /* Edit Profile Button */
        .edit-btn {
            background-color: #1abc9c;
            color: white;
            padding: 15px 30px;
            font-size: 1.2rem;
            border: none;
            border-radius: 50px;
            margin-top: 30px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            display: inline-block;
        }

        .edit-btn:hover {
            background-color: #16a085;
        }

        /* Social Icons */
        .social-icons {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .social-icons a {
            color: #1abc9c;
            font-size: 1.8rem;
            transition: color 0.3s ease;
        }

        .social-icons a:hover {
            color: #16a085;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-card {
                padding: 20px;
            }

            .profile-img {
                width: 120px;
                height: 120px;
            }

            .profile-name {
                font-size: 1.6rem;
            }

            .profile-info ul li {
                font-size: 1rem;
            }

            .edit-btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Customer Profile</h1>

    @foreach($customer as $customers)
    <div class="profile-card">
        <!-- Profile Image -->
        <img src="https://bootdey.com/img/Content/avatar/avatar7.png" alt="Profile Picture" class="profile-img">

        <!-- Profile Name -->
        <h2 class="profile-name">{{$customers->customername}}</h2>

        <!-- Profile Information -->
        <div class="profile-info">
            <ul>
                <li><span>Email:</span> {{$customers->email}}</li>
                <li><span>Housename:</span> {{$customers->housename}}</li>
                <li><span>Pincode:</span> {{$customers->pincode}}</li>
                <li><span>Location:</span> {{$customers->location->locationname}}</li>
                <li><span>Username:</span> {{$customers->username}}</li>
                <li><span>Password:</span> {{$customers->password}}</li>
                <li><span>Contact:</span> {{$customers->contact}}</li>
            </ul>
        </div>

        <!-- Edit Profile Button -->
        <a href="{{ route('editprofile', ['customerid' => $customers->customerid]) }}" class="edit-btn">
            <i class="fas fa-edit"></i> Edit Profile
        </a>

        <!-- Social Media Icons -->
        <div class="social-icons">
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-pinterest"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
    </div>
    @endforeach
</div>

<!-- Success Message -->
@if(session('success'))
<script>
    alert("{{ session('success') }}");
</script>
@endif

</body>
</html>

@endsection
