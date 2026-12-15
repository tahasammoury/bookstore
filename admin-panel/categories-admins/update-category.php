<?php require "../layouts/header.php" ; ?> 
 
<?php
// Auth Check
if(!isset($_SESSION['adminname'])){
    header("location: ".ADMINURL."/admins/login-admins.php");
    exit();
}

if(isset($_GET['id'])){
  $id=$_GET['id'];

  $select=$conn->prepare("SELECT * FROM categories WHERE id=:id");
  $select->execute([':id'=>$id]);

  $category=$select->fetch(PDO::FETCH_OBJ);
}

// Update Category
if(isset($_POST['submit'])){
  // Validate
  if(
    empty($_POST['name']) OR
     empty($_POST['description']) )
   {
       echo "<script>alert('one or more input are empty ');</script>";
   }
   else{
           // Collect data
           $name = $_POST['name'];
           $description = $_POST['description'];
           $id = $_POST['id'];
           
           // Get old data
           $getOld=$conn->prepare("SELECT * FROM categories WHERE id=:id");
           $getOld->execute([':id' => $id]);
           $oldCategory=$getOld->fetch(PDO::FETCH_OBJ);
           
           // Check for new image
           if($_FILES['image']['name'] != ''){
             $image = $_FILES['image']['name'];
             $dir ="../../images/".basename($image);
             
             // Delete old image
             if(file_exists("../../images/".$oldCategory->image)){
               unlink("../../images/".$oldCategory->image);
             }
             
             // Update with image
             $update=$conn->prepare("UPDATE categories SET name = :name , description = :description, image = :image WHERE id='$id' ");
             $update->execute([
                             ":name"=>$name,
                             ":description"=>$description,
                            ":image"=>$image
                            ]);
             
             if(move_uploaded_file($_FILES['image']['tmp_name'], $dir)){
              header("location:".ADMINURL."/categories-admins/show-categories.php");
             }
           } else {
             // Update without image
             $update=$conn->prepare("UPDATE categories SET name = :name , description = :description WHERE id='$id' ");
             $update->execute([
                             ":name"=>$name,
                             ":description"=>$description
                            ]);
             header("location:".ADMINURL."/categories-admins/show-categories.php");
           }
    }
}
?>

       <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-5 d-inline">Update Categories</h5>
          <form method="POST" action="update-category.php?id=<?php echo $id ;?>" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $category->id;?>">
                <!-- Email input -->
                <div class="form-outline mb-4 mt-4">
                  <input type="text" name="name" value="<?php echo $category->name ;?>" id="form2Example1" class="form-control" placeholder="name" />
                 
                </div>

                <div class="form-group mb-4 mt-4">
                    <label for="exampleFormControlTextarea1">Description</label>
                    <textarea name="description" placeholder="description" class="form-control" id="exampleFormControlTextarea1" rows="3">
                    <?php echo $category->description ;?>
                    </textarea>
                </div>
                
                <div class="form-outline mb-4 mt-4">
                    <label>Image</label>
                      <img src="<?php echo IMGURL; ?>/<?php echo $category->image;?>" alt="img" width=100 height=100/>
                    <input type="file" name="image" id="form2Example1" class="form-control" placeholder="image" />
                </div>
                <!-- Submit button -->
                <button type="submit" name="submit" class="btn btn-primary  mb-4 text-center">update</button>

          
              </form>

            </div>
          </div>
        </div>
      </div>
      <?php require "../layouts/footer.php" ; ?> 