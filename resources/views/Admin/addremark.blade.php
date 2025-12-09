@extends('Layouts.AdminMaster')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center" style="margin-left: 116px;width: 961px;">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h5>Add Remark</h5>
                </div>
                <div class="card-body">
                    <form action="{{route('acceptremark')}}" method="POST">
                        <!-- Add CSRF token if needed in Laravel -->
                        @csrf

                        <div class="form-group">
                            <label for="remark">Remark</label>
                            <input type="text" name="remark" id="remark" class="form-control" style="width:100%;" placeholder="Enter your remark" required>
                        </div>
                        <input type="hidden" name="bookingid" value="{{$booking->bookingid}}">
                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-primary">Accept</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
