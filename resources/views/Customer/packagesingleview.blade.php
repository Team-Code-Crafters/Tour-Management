@extends('Layouts/CustomerMaster')

@section('content')
<!-- Blog Start -->
<div class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-4 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Packages</h6>
            <h1 class="font-weight-bold">Package View</h1>
        </div>

        <div class="row pb-3">
            @foreach ($packagesingle as $pa)
                <!-- Blog Item -->
                <div class="col-lg-6 col-md-8 mb-4">
                    <div class="blog-item">
                        <div class="position-relative">
                            <!-- Increased image height for better visibility -->
                            <img class="img-fluid w-100" src="/uploads/{{$pa->packageimage}}" alt="{{ $pa->packagename }}" style="object-fit: cover; height: 800px;">
                            <div class="blog-date position-absolute top-0 left-0 bg-primary text-white p-2">
                                <h6 class="font-weight-bold mb-n1">01</h6>
                                <small class="text-white text-uppercase">Jan</small>
                            </div>
                        </div>
                        <div class="bg-white p-4">
                            <div class="d-flex mb-2">
                                <a class="text-primary text-uppercase text-decoration-none" href="#">Admin</a>
                                <span class="text-primary px-2">|</span>
                                <a class="text-primary text-uppercase text-decoration-none" href="#">Tours & Travel</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Package Details Form -->
                <div class="bg-white mb-4 p-4 shadow-sm rounded-lg">
                    <h4 class="text-uppercase mb-5 text-center" style="letter-spacing: 5px;">Package Details</h4>
                    <form action="{{route('booking')}}" method="post">
                        @csrf

                        <!-- Package Info -->
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="name">Package Name</label>
                                <input type="text" class="form-control" id="name" name="packagename" value="{{$pa->packagename}}" readonly required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="nopersons">Number of Persons</label>
                                <input type="number" class="form-control" id="nopersons" name="nopersons" value="{{$pa->noofpersons}}" readonly required>
                            </div>
                        </div>

                        <!-- Food and Stay -->
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="food">Food</label>
                                <input type="text" class="form-control" id="food" value="{{$pa->food}}" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="stay">Stay</label>
                                <input type="text" class="form-control" id="stay" value="{{$pa->stay}}" readonly>
                            </div>
                        </div>

                        <!-- Amount Info -->
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="amount">Amount</label>
                                <input type="number" class="form-control" id="amount" value="{{$pa->amount}}" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="Amountperhead">Amount per Head</label>
                                <input type="number" class="form-control" name="Amountperhead" id="Amountperhead" readonly>
                            </div>
                        </div>

                        <!-- Description & Destination -->
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="description">Description</label>
                                <textarea id="description" class="form-control" rows="2" name="description" readonly>{{$pa->description}}</textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="destination">Destination</label>
                                <textarea id="destination" class="form-control" rows="2" name="destination" readonly>{{$pa->destination}}</textarea>
                            </div>
                        </div>

                        <!-- Additional Persons and Total Amount -->
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="additionalpersons">Additional Persons</label>
                                <input type="number" class="form-control" name="additionalpersons" id="additionalpersons" oninput="calculateTotalAmount()">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="totalamount">Total Amount</label>
                                <input type="number" class="form-control" name="totalamount" id="totalamount" readonly>
                            </div>
                        </div>

                        <!-- Tour Date -->
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="tourdate">Tour Date</label>
                                <input type="date" name="tourdate" class="form-control" id="tourdate" min="{{ date('Y-m-d') }}" />
                            </div>
                        </div>

                        <!-- Hidden Inputs -->
                        <input type="hidden" name="nopersons" value="{{$pa->nopersons}}">
                        <input type="hidden" name="packageid" value="{{$pa->packageid}}">

                        <!-- Submit Button -->
                        <div class="form-group mb-0">
                            <input type="submit" value="Request" class="btn btn-primary font-weight-semi-bold py-2 px-4">
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Blog End -->

<script>
    // Function to calculate per head amount
    function calculatePerHeadAmount() {
        var amount = parseFloat(document.getElementById('amount').value);
        var noOfPersons = parseInt(document.getElementById('nopersons').value);

        if (!isNaN(amount) && !isNaN(noOfPersons) && noOfPersons > 0) {
            var perHeadAmount = amount / noOfPersons;
            document.getElementById('Amountperhead').value = perHeadAmount.toFixed(2);
        } else {
            document.getElementById('Amountperhead').value = '';
        }
    }

    // Function to calculate the total amount
    function calculateTotalAmount() {
        var perHeadAmount = parseFloat(document.getElementById('Amountperhead').value);
        var additionalPersons = parseInt(document.getElementById('additionalpersons').value);
        var noOfPersons = parseInt(document.getElementById('nopersons').value);

        if (!isNaN(perHeadAmount) && !isNaN(additionalPersons) && additionalPersons >= 0) {
            var totalPersons = noOfPersons + additionalPersons;
            var totalAmount = perHeadAmount * totalPersons;
            document.getElementById('totalamount').value = totalAmount.toFixed(2);
        } else {
            document.getElementById('totalamount').value = '';
        }
    }

    // Initialize calculations on page load
    window.onload = function () {
        calculatePerHeadAmount(); // Calculate per head amount initially
    };

    // Add event listeners for real-time updates
    document.getElementById('amount').addEventListener('input', calculatePerHeadAmount);
    document.getElementById('nopersons').addEventListener('input', calculatePerHeadAmount);
    document.getElementById('additionalpersons').addEventListener('input', calculateTotalAmount);
</script>

@endsection
