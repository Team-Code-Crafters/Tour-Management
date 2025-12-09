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
            margin: 20px;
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
            font-size: 24px;
        }

        /* Form container */
        .form-container {
            width: 60%;
            margin: 30px auto;
            padding: 30px;
            background-color: #ecf0f1; /* Light gray background */
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Label Styling */
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #34495e;
        }

        /* Input Fields and Select Dropdowns */
        select, input[type="text"], input[type="file"] {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border-radius: 4px;
            border: 2px solid #7f8c8d;
            font-size: 16px;
            background-color: #f9fafb;
            transition: border-color 0.3s, background-color 0.3s;
        }

        select:focus, input[type="text"]:focus, input[type="file"]:focus {
            border-color: #3498db;
            background-color: #eaf2f8;
            outline: none;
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
</head>
<body>

    <div class="form-container">
        <center><h2>Edit Category</h2></center>

        <!-- Edit Category Form -->
        <form action="{{route('updatecategory', $category->categoryid)}}" method="POST" enctype="multipart/form-data">
            @csrf

            <label for="categoryname">Category Name</label>
            <input type="text" id="categoryname" name="categoryname" value="{{$category->categoryname}}" required>

            <label for="categoryimage">Upload Category Image</label>
            <input type="hidden" name="oldimage" value="{{$category->categoryimage}}">
            <img src="{{asset('uploads/'.$category->categoryimage)}}" width="100px" alt=""><br><br>
            <input type="file" id="categoryimage" name="categoryimage" required>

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
