<?php require "layouts/header.php" ; ?> 
 
<?php 
// Auth Check: Redirect to login if not logged in
if(!isset($_SESSION['adminname'])){
    header("location: ".ADMINURL."/admins/login-admins.php");
    exit();
}

// Get Stats
// 1. Total Products
$products=$conn->query("SELECT COUNT(*) as products_num FROM products");
$products->execute();
$allproduct=$products->fetch(PDO::FETCH_OBJ);

// 2. Total Categories
$categories=$conn->query("SELECT COUNT(*) as category_num FROM categories");
$categories->execute();
$allcategory=$categories->fetch(PDO::FETCH_OBJ);

// 3. Total Admins
$admins=$conn->query("SELECT COUNT(*) as admins_num FROM admins");
$admins->execute();
$allAdmins=$admins->fetch(PDO::FETCH_OBJ);

// 4. Total Orders
$orders=$conn->query("SELECT COUNT(*) as orders_num FROM orders");
$orders->execute();
$allOrders=$orders->fetch(PDO::FETCH_OBJ);
?>
            
      <div class="row">
        <div class="col-md-3">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Products</h5>
              <!-- <h6 class="card-subtitle mb-2 text-muted">Bootstrap 4.0.0 Snippet by pradeep330</h6> -->
              <p class="card-text">number of products: <?php echo $allproduct->products_num ;?></p>
             
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Categories</h5>
              
              <p class="card-text">number of categories: <?php echo $allcategory->category_num ;?></p>
              
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Admins</h5>
              
              <p class="card-text">number of admins: <?php echo $allAdmins->admins_num ;?></p>
              
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Orders</h5>
              
              <p class="card-text">number of orders: <?php echo $allOrders->orders_num ;?></p>
              <a href="<?php echo ADMINURL; ?>/orders-admins/orders-statistics.php" class="btn btn-primary btn-sm mt-2">
                <i class="fas fa-chart-line"></i> View Details
              </a>
            </div>
          </div>
        </div>
      </div>
<?php require "layouts/footer.php" ; ?> 
          
   