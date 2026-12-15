<?php 


require "../includes/header.php"; 
 

// Fetch Cart Items
if (isset($_SESSION['user_id'])) {
    $products = $conn->prepare("SELECT * FROM cart WHERE user_id = :user_id");
    $products->execute([':user_id' => $_SESSION['user_id']]);
    $allProducts = $products->fetchAll(PDO::FETCH_OBJ);

}

// Checkout Logic
if(isset($_POST['submit'])){
    $price = $_POST['price'];
    $_SESSION['price'] = $price;
    header("location: checkout.php");
}
?>

<div class="row d-flex justify-content-center align-items-center h-100 mt-5">
  <div class="col-12">
    <div class="card card-registration card-registration-2" style="border-radius: 15px;">
      <div class="card-body p-0">
        <div class="row g-0">

          <!-- LEFT SIDE: Shopping Cart Items -->
          <div class="col-lg-8">
            <div class="p-5">

              <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="fw-bold mb-0 text-black">Shopping Cart</h1>
              </div>

              <!-- Cart Items Table -->
              <table class="table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Update</th>
                    <th><button  class="delete-all btn btn-danger text-white">Clear</button></th>
                  </tr>
                </thead>

                <tbody>
                 
                <?php if (isset($_SESSION['user_id'])) foreach ($allProducts as $product): ?>
                  <tr>
                    <!-- Product ID -->
                    <td><?php echo $product->pro_id; ?></td>

                    <!-- Product Image -->
                    <td>
                      <img width="100" height="100" 
                          src="../images/<?php echo $product->pro_image; ?>" 
                          class="img-fluid rounded-3"
                          alt="<?php echo $product->pro_name; ?>">
                    </td>

                    <!-- Product Name -->
                    <td><?php echo $product->pro_name; ?></td>

                    <!-- Unit Price -->
                    <td class="pro_price"><?php echo $product->pro_price; ?></td>

                    <!-- Quantity Input -->
                    <td>
                      <input min="1"
                             value="<?php echo $product->pro_amount; ?>"
                             type="number"
                             class="form-control form-control-sm pro_amount">
                    </td>

                    <!-- Total Price (calculated dynamically) -->
                    <td class="total_price">0$</td>

                    <!-- Update Button -->
                    <td>
                      <button class="btn btn-warning text-white btn-update"
                              value="<?php echo $product->pro_id; ?>">
                        <i class="fas fa-pen"></i>
                      </button>
                    </td>

                    <!-- Delete Button -->
                    <td>
                      <button class="btn btn-danger text-white btn-delete"
                              value="<?php echo $product->pro_id; ?>">
                        <i class="fas fa-trash-alt"></i>
                      </button>
                    </td>

                  </tr>
                <?php endforeach; ?>
               
                
                </tbody>

              </table>

              <!-- Continue Shopping Button -->
              <a href="<?php echo APPURL; ?>" class="btn btn-success text-white">
                <i class="fas fa-arrow-left"></i> Continue Shopping
              </a>

            </div>
          </div>


          <!-- RIGHT SIDE: Order Summary -->
          <div class="col-lg-4 bg-grey">
            <div class="p-5">

              <h3 class="fw-bold mb-5 mt-2 pt-1">Summary</h3>
              <hr class="my-4">
            <form method="post" action="cart.php">
              <div class="d-flex justify-content-between mb-5">
                <h5 class="text-uppercase">Total price</h5>
                <h5 class="full_price"></h5>
                <input class="inp_price" name="price" type="hidden" >
              </div>

              <button type="submit" name="submit" class="btn btn-dark btn-block btn-lg checkout">Checkout</button>
                </form>

            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<?php require "../includes/footer.php"; ?>


<script>
$(document).ready(function () {

    /**
     * Calculate total price when quantity changes
     * Triggers on input change or mouse up
     */
    $(".pro_amount").on('input mouseup', function () {
        var $el = $(this).closest('tr');
        var pro_amount = $el.find(".pro_amount").val();
        var pro_price = parseFloat($el.find(".pro_price").text());
        
        // Calculate total for this row
        var total = pro_amount * pro_price;
        $el.find(".total_price").html(total + '$');
        
        // Recalculate full cart total
        calculateFullPrice();
    });

 $(".delete-all").on('click', function(e) {
        e.preventDefault();
        
        
        var $el = $(this).closest('tr');
        
       
        // Send AJAX request to update database
        $.ajax({
            type: "POST",
            url: "delete-all-item.php",
            data: {
                delete: "delete",
               
                
            },
            success: function(response) {
                console.log(response);
                alert("all product deleted successfully!");
                location.reload(); // Refresh page to show updated cart
            },
            error: function() {
                alert("Error updating cart. Please try again.");
            }
        });
    });


    $(".btn-delete").on('click', function(e) {
        e.preventDefault();
        
        var pro_id = $(this).val();
        var $el = $(this).closest('tr');
        
       
        
        // Send AJAX request to update database
        $.ajax({
            type: "POST",
            url: "delete-item.php",
            data: {
                delete: "delete",
                id: pro_id,
                
            },
            success: function(response) {
                console.log(response);
                alert("product deleted successfully!");
                location.reload(); // Refresh page to show updated cart
            },
            error: function() {
                alert("Error updating cart. Please try again.");
            }
        });
    });


    /**
     * Handle Update Button Click
     * Sends AJAX request to update quantity in database
     */
    $(".btn-update").on('click', function(e) {
        e.preventDefault();
        
        var pro_id = $(this).val();
        var $el = $(this).closest('tr');
        
        // Get the current quantity from input field
        var pro_amount = $el.find(".pro_amount").val();
        
        // Send AJAX request to update database
        $.ajax({
            type: "POST",
            url: "update-item.php",
            data: {
                update: "update",
                id: pro_id,
                pro_amount: pro_amount
            },
            success: function(response) {
                console.log(response);
                alert("Cart updated successfully!");
                location.reload(); // Refresh page to show updated cart
            },
            error: function() {
                alert("Error updating cart. Please try again.");
            }
        });
    });

    /**
     * Calculate Initial Totals on Page Load
     * Goes through each cart item and calculates its total
     */
    function calculateInitialTotals() {
        $(".pro_amount").each(function() {
            var $el = $(this).closest('tr');
            var pro_amount = parseFloat($el.find(".pro_amount").val());
            var pro_price = parseFloat($el.find(".pro_price").text());
            
            // Calculate and display total
            var total = pro_amount * pro_price;
            $el.find(".total_price").html(total + '$');
        });
        
        // Calculate full cart total
        calculateFullPrice();
    }
    
    /**
     * Calculate Full Cart Price
     * Sums up all individual product totals
     */
    function calculateFullPrice() {
        var sum = 0.0;
        
        $('.total_price').each(function() {
            // Extract number from text (remove $ sign)
            var price = parseFloat($(this).text().replace('$', ''));
            
            // Add to sum if it's a valid number
            if (!isNaN(price)) {
                sum += price;
            }
        });
        
        // Display total in summary section
        $(".full_price").html(sum.toFixed(2) + "$");
        $(".inp_price").val(sum.toFixed(2));
          if($(".inp_price").val()>0){
            $(".checkout").show();}
            else{
             $(".checkout").hide();
            }
    }

    // Run initial calculation when page loads
    calculateInitialTotals();
        
});
</script>



      