<?php require "../layouts/header.php" ; ?> 
 
<?php 
// Auth Check
if(!isset($_SESSION['adminname'])){
    header("location: ".ADMINURL."/admins/login-admins.php");
    exit();
}

    // Fetch categories for the dropdown
    // Get all categories for dropdown
    $categories = $conn->query("SELECT * FROM categories");
    $categories->execute();
    $allCategories = $categories->fetchAll(PDO::FETCH_OBJ);

    // Handle Product Creation
    if(isset($_POST['submit'])) {
        // Validate inputs
        if(empty($_POST['name']) OR empty($_POST['price']) OR empty($_POST['description']) OR empty($_POST['category_id'])) {
            echo "<script>alert('one or more inputs are empty');</script>";
        } else {
            // Get inputs
            $name = $_POST['name'];
            $price = $_POST['price'];
            $description = $_POST['description'];
            $category_id = $_POST['category_id'];
            
            // Handle file uploads
            $image = $_FILES['image']['name'];
            $file = $_FILES['file']['name'];

            $dir_image = "../../images/" . basename($image);
            $dir_file = "../../books/" . basename($file);

            // Upload files
            if(move_uploaded_file($_FILES['image']['tmp_name'], $dir_image) && move_uploaded_file($_FILES['file']['tmp_name'], $dir_file)) {
                
                // Insert into DB
                $insert = $conn->prepare("INSERT INTO products (name, price, description, category_id, image, file) VALUES (:name, :price, :description, :category_id, :image, :file)");
                $insert->execute([
                    ':name' => $name,
                    ':price' => $price,
                    ':description' => $description,
                    ':category_id' => $category_id,
                    ':image' => $image,
                    ':file' => $file
                ]);

                echo "<script>alert('product created successfully');</script>";
            } else {
                echo "<script>alert('file upload failed');</script>";
            }
        }
    }

?> 
       <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-5 d-inline">Create Products</h5>
              <form method="POST" action="create-products.php" enctype="multipart/form-data">
                <!-- Email input -->
                <div class="form-outline mb-4 mt-4">
                  <label>Name</label>

                  <input type="text" name="name" id="form2Example1" class="form-control" placeholder="name" />
                </div>

                <div class="form-outline mb-4 mt-4">
                    <label>Price</label>

                    <input type="text" name="price" id="form2Example1" class="form-control" placeholder="price" />
                </div>

                <div class="form-group">
                    <label for="exampleFormControlTextarea1">Description</label>
                    <textarea name="description" placeholder="description" class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label for="exampleFormControlSelect1">Select Category</label>
                    <select name="category_id" class="form-control" id="exampleFormControlSelect1">
                      <option value="">--select category--</option>
                      <?php foreach($allCategories as $category) : ?>
                        <option value="<?php echo $category->id; ?>"><?php echo $category->name; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                <div class="form-outline mb-4 mt-4">
                    <label>Image</label>

                    <input type="file" name="image" id="form2Example1" class="form-control" placeholder="image" />
                </div>

                <div class="form-outline mb-4 mt-4">
                    <label>File</label>
                    <input type="file" name="file" id="form2Example1" class="form-control" placeholder="file" />
                </div>

      
                <!-- Submit button -->
                <button type="submit" name="submit" class="btn btn-primary  mb-4 text-center">create</button>

          
              </form>

            </div>
          </div>
        </div>
      </div>
  <?php require "../layouts/footer.php" ; ?> 
