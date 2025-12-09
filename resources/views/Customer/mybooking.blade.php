@extends('Layouts/CustomerMaster')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center" style="width: 1429px; margin-left: -151px;">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4>My Request</h4>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th scope="col">SI.NO</th>
                                <th scope="col">Package</th>
                                <th scope="col">Tour Date</th>
                                <th scope="col">No. of Persons</th>
                                <th scope="col">Total Amount</th>
                                <th scope="col">Remark</th>
                                <th scope="col">Payment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bookings as $index => $b)
                            <tr>
                                <th scope="row">{{ $index + 1 }}</th>
                                <td>{{ $b->package->packagename }}</td>
                                <td>{{ $b->tourdate }}</td>
                                <td>{{ $b->numberofpersons }}</td>
                                <td>{{ $b->totalamount }}</td>
                                <td>
                                    @if ($b->status == 'Rejected')
                                        Rejected
                                    @elseif (is_null($b->remark))
                                        Request is not verified
                                    @else
                                        {{ $b->remark }}
                                    @endif
                                </td>
                                <td>
                                    @if ($b->status == 'Accepted')
                                        <a href="{{ route('payment', ['bookingid' => $b->bookingid]) }}" class="btn btn-primary">Pay Now</a>
                                    @elseif ($b->status == 'Paid')
                                        Paid
                                    @else
                                        Wait Until Request is Accepted
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
