@extends('Layouts/CustomerMaster')
@section('content')

<script>
    @if(session('success'))
        alert("{{ session('success') }}");
    @endif
</script>

<!-- Feedback Section -->
<div class="container-fluid py-5" style="background-color: #f7f7f7;">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="text-dark text-uppercase" style="letter-spacing: 4px;">We’d Love to Hear from You</h1>
            <p class="text-muted lead">Your feedback helps us improve and serve you better.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="contact-form p-4 shadow rounded-lg bg-white" style="border-radius: 10px;">
                    <form action="{{ route('feedback') }}" method="POST">
                        @csrf
                        <!-- Hidden Field for Booking ID -->
                        <div class="form-group d-none">
                            <input type="hidden" name="bookingid" value="{{$bookingid}}">
                        </div>

                        <!-- Feedback Textarea -->
                        <div class="form-group mb-4">
                            <label for="message" class="font-weight-bold text-dark">Your Feedback</label>
                            <textarea class="form-control p-4" rows="6" name="message" placeholder="Please share your thoughts..." required="required" style="border-radius: 12px; border: 1px solid #ddd;"></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success px-5 py-3" style="border-radius: 50px; transition: background-color 0.3s;">
                                Submit Feedback
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
