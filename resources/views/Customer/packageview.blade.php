@extends('Layouts/CustomerMaster')
@section('content')

<!-- Packages Start -->
<div class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Packages</h6>
            <h1 class="font-weight-bold">Perfect Tour Packages</h1>
        </div>
        <div class="row g-4">
            @foreach ($package as $pa)
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card h-100 shadow border-0 rounded-lg">
                        <!-- Image container with white background -->
                        <div class="image-container" style="height: 250px; overflow: hidden; background-color: #fff; border-radius: 15px;">
                            <img 
                                src="/uploads/{{$pa->packageimage}}" 
                                class="img-fluid w-100 h-100" 
                                style="object-fit: cover; height: 100%; width: 100%; border-radius: 15px;" 
                                alt="Package Image"
                            >
                        </div>
                        <div class="card-body d-flex flex-column text-center">
                            <!-- Package description with updated styling -->
                            <h5 class="card-title font-weight-bold text-primary mb-3" style="font-size: 18px;">{{$pa->description}}</h5>
                            
                            <!-- Food, Stay, Persons info with icons -->
                            <div class="d-flex justify-content-center text-muted small mb-3">
                                <span class="mx-2"><i class="fa fa-utensils text-primary"></i> {{$pa->food}}</span>
                                <span class="mx-2"><i class="fa fa-bed text-primary"></i> {{$pa->stay}}</span>
                                <span class="mx-2"><i class="fa fa-users text-primary"></i> {{$pa->noofpersons}}</span>
                            </div>
                            
                            <!-- Destination info -->
                            <p class="text-muted small mb-4">Destination: <strong>{{$pa->destination}}</strong></p>
                            
                            <!-- Package amount with custom font -->
                            <h5 class="text-primary font-weight-bold mb-3" style="font-family: 'Roboto', sans-serif; font-size: 24px;">₹{{$pa->amount}}</h5>
                            
                            <!-- View details button -->
                            <a href="{{route('packagesingleview', ['packageid' => $pa->packageid])}}" 
                               class="btn btn-primary mt-auto px-4 py-2 rounded-pill">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Packages End -->

@endsection
