<?php 
require "../includes/header.php";
require "../config/config.php";
 if ( $_SERVER['REQUEST_METHOD']=='GET' && realpath(__FILE__) == realpath( $_SERVER['SCRIPT_FILENAME'] ) ) {
        /* 
           Up to you which header to send, some prefer 404 even if 
           the files does exist for security
        */
        header( 'HTTP/1.0 403 Forbidden', TRUE, 403 );
        die(header('location:'.APPURL.''));
    }
// Delete Item
if(isset($_POST['delete'])){
    
    $pro_id = $_POST['id'];  
    $user_id = $_SESSION['user_id'];
    
    // Delete from Cart
    $update = $conn->prepare("DELETE FROM cart WHERE  pro_id = :pro_id AND user_id = :user_id");
    $update->execute([
        ':pro_id' => $pro_id,
        ':user_id' => $user_id
    ]);
}
?>