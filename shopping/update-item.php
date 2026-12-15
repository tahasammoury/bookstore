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
// Update Cart Quantity
if(isset($_POST['update'])){
    
    $pro_id = $_POST['id'];
    $pro_amount = $_POST['pro_amount'];
    $user_id = $_SESSION['user_id'];
    
    // Update DB
    $update = $conn->prepare("UPDATE cart SET pro_amount = :pro_amount WHERE pro_id = :pro_id AND user_id = :user_id");
    $update->execute([
        ':pro_amount' => $pro_amount,
        ':pro_id' => $pro_id,
        ':user_id' => $user_id
    ]);
    
    // Feedback
    if($update->rowCount() > 0) {
        echo "success";
    } else {
        echo "No rows updated";
    }
}
?>