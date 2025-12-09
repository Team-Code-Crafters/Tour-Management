@extends('Layouts.AdminMaster')

@section('content')
<!-- Embedded CSS -->
<style>
    /* Container for the entire report section */
    .report-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
    }

    /* Title Styling */
    .report-title {
        text-align: center;
        color: black;
        margin-bottom: 20px;
    }

    /* Form Container */
    .form-container {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-bottom: 20px;
        align-items: center;
    }

    /* Form Labels and Inputs */
    .form-container label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
    }

    .form-container input {
        padding: 8px;
        border-radius: 5px;
        border: 1px solid #ccc;
        width: 150px;
    }

    .form-container button {
        padding: 10px 20px;
        background-color: #4a90e2;
        color: white;
        border: none;
        border-radius: 5px;
        font-weight: bold;
    }

    /* Table Styles */
    .report-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        text-align: center;
    }

    .report-table th, .report-table td {
        padding: 12px;
        border: 1px solid #ddd;
    }

    .report-table thead {
        background-color: #4a90e2;
        color: white;
    }

    .no-data {
        text-align: center;
        color: #555;
        margin-top: 20px;
    }
</style>

<div class="report-container">
    <!-- Title -->
    <h2 class="report-title">Package Booking Report</h2>

    <!-- Form: "From," "To," and Submit Button -->
    <form method="GET" action="{{ route('dateRangeReport') }}" class="form-container">
        <!-- From Date -->
        <div>
            <label for="from_date">From:</label>
            <input type="date" name="from_date" id="from_date" value="{{ old('from_date', $fromDate) }}" class="form-control">

        </div>

        <!-- To Date -->
        <div>
            <label for="to_date">To:</label>
            <input type="date" name="to_date" id="to_date" value="{{ old('to_date', $toDate) }}" class="form-control" disabled>

        </div>

        <!-- Submit Button -->
        <div>
            <br>
            <button type="submit">Submit</button>
        </div>
    </form>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const fromDate = document.getElementById('from_date');
        const toDate = document.getElementById('to_date');

        // Set the max date for to_date to today when the page is loaded
        const today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD format
        toDate.setAttribute('max', today);

        // Enable "to_date" when "from_date" is selected
        fromDate.addEventListener('change', function() {
            toDate.disabled = false;
            // Set the minimum value for the "to_date" to be the "from_date"
            toDate.setAttribute('min', fromDate.value);
        });
    });
</script>

    <!-- Report Table -->
    @if (!empty($fromDate) && !empty($toDate))
        @if ($reportData->isNotEmpty())
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Package Name</th>
                        <th>Booking Count</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reportData as $data)
                        <tr>
                            <td>{{ $data->package->packagename }}</td>
                            <td>{{ $data->count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="no-data">No data found for the selected date range.</p>
        @endif
    @endif
</div>

@endsection
