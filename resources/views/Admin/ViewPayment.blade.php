@extends('Layouts.AdminMaster')
@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <center>
                        <h4 class="card-title">Payment Details</h4>
                    </center>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sl.NO</th>
                                    <th>Customer Name</th>
                                    <th>Package Name</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Payment Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $index => $p)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $p->booking->customer->customername }}</td>
                                        <td>{{ $p->booking->package->packagename}}</td>
                                        <td>{{ $p->totalamount }}</td>
                                        <td>{{ $p->status }}</td>
                                        <td>{{ $p->paymentdate }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if(session('success'))
                            <div>
                                {{ session('success') }}
                            </div>
                        @endif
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
