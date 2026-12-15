
<?php require "../layouts/header.php" ; ?> 

<?php 
// Auth Check
if(!isset($_SESSION['adminname'])){
    header("location: ".ADMINURL."/admins/login-admins.php");
    exit();
}

// Get overall statistics
$stats = $conn->query("SELECT 
    COUNT(*) as total_orders,
    COUNT(DISTINCT user_id) as total_customers,
    SUM(CAST(price AS DECIMAL(10,2))) as total_revenue,
    AVG(CAST(price AS DECIMAL(10,2))) as avg_order_value
FROM orders");
$stats->execute();
$allStats = $stats->fetch(PDO::FETCH_OBJ);

// Fetch all orders with user information
$orders = $conn->query("SELECT 
    o.*,
    u.username as user_username,
    u.email as user_email
FROM orders o
LEFT JOIN users u ON o.user_id = u.id
ORDER BY o.create_at DESC");
$orders->execute();
$allOrders = $orders->fetchAll(PDO::FETCH_OBJ);

// Group orders and revenue by date for the chart
$chartData = [];
foreach($allOrders as $order) {

    $date = date('M d', strtotime($order->create_at));
    
    // Initialize data for this date if it doesn't exist
    if(!isset($chartData[$date])) {
        $chartData[$date] = ['count' => 0, 'revenue' => 0];
    }
    
    // Increment order count and add price to revenue
    $chartData[$date]['count']++;
    $chartData[$date]['revenue'] += floatval($order->price);
}

// Prepare simple arrays for the JavaScript Chart
$labels = array_keys($chartData);             // Dates
$counts = array_column($chartData, 'count');   // Number of orders
$revenues = array_column($chartData, 'revenue'); // Total money
?>

      <div class="row">
        <div class="col-md-3">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Total Orders</h5>
              <p class="card-text"><?php echo $allStats->total_orders; ?></p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Total Customers</h5>
              <p class="card-text"><?php echo $allStats->total_customers; ?></p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Total Revenue</h5>
              <p class="card-text">$<?php echo number_format($allStats->total_revenue, 2); ?></p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Avg Order Value</h5>
              <p class="card-text">$<?php echo number_format($allStats->avg_order_value, 2); ?></p>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-4 d-inline">Orders Overview</h5>
              <canvas id="ordersChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-4 d-inline">All Orders</h5>
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">username</th>
                    <th scope="col">email</th>
                    <th scope="col">name</th>
                    <th scope="col">address</th>
                    <th scope="col">city</th>
                    <th scope="col">zip code</th>
                    <th scope="col">price</th>
                    <th scope="col">date</th>
                    <th scope="col">status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach($allOrders as $order) : ?>
                  <tr>
                    <th scope="row"><?php echo $order->id; ?></th>
                    <td><?php echo $order->user_username; ?></td>
                    <td><?php echo $order->user_email; ?></td>
                    <td><?php echo $order->fname . ' ' . $order->lname; ?></td>
                    <td><?php echo $order->address; ?></td>
                    <td><?php echo $order->city; ?></td>
                    <td><?php echo $order->zip_code; ?></td>
                    <td>$<?php echo number_format($order->price, 2); ?></td>
                    <td><?php echo date('M d, Y', strtotime($order->create_at)); ?></td>
                    <td><span class="btn btn-success btn-sm">Completed</span></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table> 
            </div>
          </div>
        </div>
      </div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('ordersChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [
            {
                label: 'Number of Orders',
                data: <?php echo json_encode($counts); ?>,
                backgroundColor: '#e65100', 
                yAxisID: 'y',
            },
            {
                label: 'Revenue ($)',
                data: <?php echo json_encode($revenues); ?>,
                backgroundColor: '#388e3c', 
                yAxisID: 'y1',
            }
        ]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                position: 'left',
                title: { display: true, text: 'Orders' }
            },
            y1: {
                beginAtZero: true,
                position: 'right',
                title: { display: true, text: 'Revenue ($)' },
                grid: { drawOnChartArea: false } 
            }
        }
    }
});
</script>

<?php require "../layouts/footer.php" ; ?> 
