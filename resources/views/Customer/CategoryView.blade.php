@extends('Layouts/CustomerMaster')
@section('content')

<script>
     @if(session('success'))
        alert("{{ session('success') }}");
    @endif
</script>

<!-- Categories Start -->
<div class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Categories</h6>
            <h1 class="font-weight-bold">Explore Top Categories</h1>
        </div>

        <div class="row g-4" style="margin-top: 50px;">
            @foreach ($category as $categories)
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="destination-item position-relative overflow-hidden rounded-lg shadow-lg">
                        <img class="img-fluid w-100 h-100" src="/uploads/{{$categories->categoryimage}}" alt="{{ $categories->categoryname }}" style="object-fit: cover; height: 100%; border-radius: 15px;">
                        <a class="destination-overlay text-white text-decoration-none position-absolute top-50 start-50 translate-middle" href="{{route('packageview',['categoryid'=>$categories->categoryid])}}">
                            <h5 class="text-white font-weight-bold" style="font-size: 1.5rem;">{{$categories->categoryname}}</h5>
                            <!-- You can add more information here if needed -->
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Categories End -->

@endsection
