<?php require "../layouts/header.php" ; ?> 
 
<?php
// Auth Check
if(!isset($_SESSION['adminname'])){
    header("location: ".ADMINURL."/admins/login-admins.php");
    exit();
}

// Delete Category
if(isset($_GET['id'])){
   $id=$_GET['id'];
   
    // Find image
    $select=$conn->prepare("SELECT * FROM categories WHERE id=:id");
    $select->execute([':id' => $id]);
    $images=$select->fetch(PDO::FETCH_OBJ);

    // Delete image file
    unlink("images/".$images->image."");

   // Delete DB record
   $delete=$conn->prepare("DELETE FROM categories WHERE id=:id");
   $delete->execute([':id' => $id]);


   header("location: ".ADMINURL."/categories-admins/show-categories.php");

}
else{
    header("location: http://localhost/bookstore/404.php");
}

?>