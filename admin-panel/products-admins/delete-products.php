<?php require "../layouts/header.php" ; ?> 
 
<?php
// Auth Check
if(!isset($_SESSION['adminname'])){
    header("location: ".ADMINURL."/admins/login-admins.php");
    exit();
}

// Check ID
if(isset($_GET['id'])){
    $id=$_GET['id'];
    
     // Get image name to delete
     $select=$conn->prepare("SELECT * FROM products WHERE id=:id");
     $select->execute([':id' => $id]);
     $images=$select->fetch(PDO::FETCH_OBJ);
 
     // Delete image file
     if(file_exists("images/".$images->image)){
       unlink("images/".$images->image);
     }
 
    // Delete from DB
    $delete=$conn->prepare("DELETE FROM products WHERE id=:id");
    $delete->execute([':id' => $id]);
 
    header("location: ".ADMINURL."/products-admins/show-products.php");
 
 }
 else{
     header("location: ".ADMINURL."/404.php");
 }
 

?>