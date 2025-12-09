@extends('Layouts.AdminMaster')
@section('content')
<div>Welcome to Admin Dashboard</div>
<div class="container" style="text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: center;">
  <h2 class="center-heading">Package Distribution by Category</h2>  <!-- Center the heading -->
  
  <!-- The canvas for the pie chart -->
  <canvas id="categoryPieChart" style="display: block; margin: 0 auto;"></canvas>  <!-- Center the canvas -->

  <!-- Include Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
      // Extract category names and package counts from the PHP data
      const categoryNames = @json($categoryNames);  // Get category names
      const packageCounts = @json($packageCounts);  // Get package counts for each category

      // Get the canvas context
      const ctx = document.getElementById('categoryPieChart').getContext('2d');

      // Create the Pie Chart
      new Chart(ctx, {
          type: 'pie',  // Chart type (pie chart)
          data: {
              labels: categoryNames,  // Category names as labels
              datasets: [{
                  label: 'Number of Packages',
                  data: packageCounts,  // Package counts for each category
                  backgroundColor: ['#FF5733', '#33FF57', '#3357FF', '#FF33A1', '#FFD700'],  // Pie segment colors
                  borderColor: '#fff',  // Border color
                  borderWidth: 1  // Border width
              }]
          },
          options: {
              responsive: false,  // Disable automatic resizing
              maintainAspectRatio: false,  // Prevent chart from maintaining its aspect ratio
              plugins: {
                  legend: {
                      position: 'top',  // Position the legend at the top
                  },
                  tooltip: {
                      callbacks: {
                          label: function(tooltipItem) {
                              return tooltipItem.label + ': ' + tooltipItem.raw + ' Packages';  // Custom tooltip with count
                          }
                      }
                  }
              },
              elements: {
                  arc: {
                      // Reduce the size of the pie chart
                      borderWidth: 2,  // Border width of the pie chart
                      radius: '60%'  // Reduces the radius size (can adjust this percentage)
                  }
              }
          },
          plugins: [{
              id: 'displayLabels',  // Custom plugin to display labels on the pie chart
              afterDatasetDraw(chart) {
                  const { ctx, data } = chart;
                  chart.getDatasetMeta(0).data.forEach((dataPoint, index) => {
                      const { x, y } = dataPoint.tooltipPosition();
                      ctx.fillStyle = '#000';  // Set label color to black
                      ctx.font = 'bold 12px Arial';  // Set font style
                      ctx.textAlign = 'center';  // Center the label text
                      ctx.textBaseline = 'middle';  // Center the label text vertically
                      ctx.fillText(data.datasets[0].data[index], x, y);  // Draw the label text
                  });
              }
          }]
      });
  </script>

  <style>
    /* Custom CSS to center the heading */
    .center-heading {
      text-align: center;
    }
  </style>
</div>
@endsection