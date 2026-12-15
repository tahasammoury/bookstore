<?php require "../layouts/header.php"; ?>  
 

<?php 
// Auth Check
if(!isset($_SESSION['adminname'])){
    header("location: ".ADMINURL."/admins/login-admins.php");
    exit();
}

    // Toggle Status
    if(isset($_GET['id']) AND isset($_GET['status'])) {
        $id = $_GET['id'];
        $status = $_GET['status'];

        if($status > 0) {
            // Set Inactive
            $update = $conn->prepare("UPDATE products SET status = 0 WHERE id=:id");
            $update->execute([':id' => $id]);

            header("location: ".ADMINURL."/products-admins/show-products.php");
        } else {
            // Set Active
            $update = $conn->prepare("UPDATE products SET status = 1 WHERE id=:id");
            $update->execute([':id' => $id]);

            header("location: ".ADMINURL."/products-admins/show-products.php");
        }
    }