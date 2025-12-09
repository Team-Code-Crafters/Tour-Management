<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Package;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    //Pie Chart
//     public function packageChartData()
// {
//     $categories = Category::withCount('packages')->get();
    
//     $categoryNames = [];
//     $packageCounts = [];

//     foreach ($categories as $category) {
//         // Update this line if your category name column is something different like 'category_name'
//         $categoryNames[] = $category->category_name;  // Use the correct column name here
//         $packageCounts[] = $category->packages_count;
//     }

//     return view('Admin.piechart', compact('categoryNames', 'packageCounts'));
// }
public function packageChartData()
{
    // Fetch categories with the count of related packages
    $data = Category::withCount('packages')->get();

    // Ensure that 'name' and 'packages_count' are available for the pie chart
    $categoryNames = $data->pluck('categoryname');  // Get all category names
    $packageCounts = $data->pluck('packages_count');  // Get the count of packages in each category

    // Pass this data to the view for rendering
    return view('Admin.piechart', compact('categoryNames', 'packageCounts'));
}
public function dateRangeReport(Request $request)
{
    // Get the selected date range from the request
    $fromDate = $request->input('from_date');
    $toDate = $request->input('to_date');
    
    // Fetch the bookings with package details, grouped by packageid
    $reportData = Booking::with('package')
        ->select('packageid', DB::raw('COUNT(*) as count'))
        ->whereBetween('bookingdate', [$fromDate, $toDate])
        ->groupBy('packageid')
        ->get();

    // Return the view with the report data and date range
    return view('Admin.daterangereport', compact('reportData', 'fromDate', 'toDate'));
}



    
    
}
