@extends('Layouts.AdminMaster')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .button {
  display: inline-block;
  border-radius: 4px;
  background-color:black;
  border: none;
  color: #FFFFFF;
  text-align: center;
  font-size: 18px;
  padding: 0px;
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
<center><h2><b>View Package</b></h2></center>
<a href="{{route('PackageInsert')}}" style="text-decoration: none;">
    <button class="button" style="margin-left: 1080px;">
        <span>Add Package</span>
    </button>
</a>
    <table>
        <thead>
            <tr>
            <th>SI.NO</th>
                <th>Package Name</th>
                <th>Location Name</th>
                <th>District Name</th>
                <th>Category Name</th>
                <th>Number of Persons</th>
                <th>Amount</th>
                <th>Description</th>
                <th>Destination</th>
                <th>Food</th>
                <th>Stay</th>
                <th>Package Image</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
         @foreach($packages as $index => $package) 
        <tr>
        <td>{{ $index + 1 }}</</td>
        <td>{{$package->packagename}}</td>
    
    <td>{{ $package->location->locationname }}</td>
    <td>{{ $package->location->district ->districtname}}</td>
    <td>{{ $package->category->categoryname }}</td>
    <td>{{ $package->noofpersons }}</td>
    <td>{{ $package->amount}}</td>
    <td>{{ $package->description }}</td>
    <td>{{ $package->destination}}</td>
    <td>{{ $package->food}}</td>
    <td>{{ $package->stay}}</td>
    <td><img src="{{ asset('uploads/' . $package->packageimage) }}" width="200" height="100" alt=""></td>

    <td><a href="{{ route('editpackage', ['packageid' => $package->packageid]) }}" onclick="return confirm('Are you sure you want to edit?');">
    <button class="edit-btn">Edit</button>
</a></td>
    <td><a href="{{route('deletepackage',['packageid'=>$package->packageid])}}" onclick="return confirm('Are you sure want to delete..??')"><button class="delete-btn">Delete</a></td>
    </tr>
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