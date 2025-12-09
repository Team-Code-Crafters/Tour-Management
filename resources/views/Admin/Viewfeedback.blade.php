@extends('Layouts.AdminMaster')
@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <center>
                        <h4 class="card-title">Feedback</h4>
                    </center>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sl.NO</th>
                                    <th>Customer Name</th>
                                    <th>Package Name</th>
                                    <th>Feedback</th>
                                    <th>Date</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($feedback as $index => $f)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $f->booking->customer->customername }}</td>
                                        <td>{{ $f->booking->package->packagename}}</td>
                                        <td>{{ $f->feedback }}</td>
                                        <td>{{ $f->feedbackdate }}</td>
                                        
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        font-size: 16px;
        text-align: left;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 8px;
    }
    th {
        background-color: #f2f2f2;
        font-weight: bold;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    tr:hover {
        background-color: #f1f1f1;
    }
</style>


@endsection