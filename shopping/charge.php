<?php require "../includes/header.php" ; ?>
<?php require "../config/config.php" ;?>
<?php require "../vendor/autoload.php" ;?>
<?php
    
    /* at the top of 'check.php' */
    // Security Check: Ensure the user is accessing this page via a POST request and not directly via URL
    if ( $_SERVER['REQUEST_METHOD']=='GET' && realpath(__FILE__) == realpath( $_SERVER['SCRIPT_FILENAME'] ) ) {
        /* 
           Up to you which header to send, some prefer 404 even if 
           the files does exist for security
        */
        header( 'HTTP/1.0 403 Forbidden', TRUE, 403 );
        die(header('location:'.APPURL.''));
    }

    // Check inputs
     if(
     empty($_POST['email']) OR
      empty($_POST['username'])OR
      empty($_POST['fname']) OR
      empty($_POST['lname'])OR
      empty($_POST['address']) OR
      empty($_POST['city']) OR
      empty($_POST['zip_code']) )
    {
        echo "<script>alert('one or more input are empty ');</script>";
    }else{
      $price = $_SESSION['price'];

      // Insert Order
      $insert= $conn->prepare("INSERT INTO orders(email,username,fname,lname,address,city,zip_code,price,user_id)
                         VALUES(:email,:username,:fname,:lname,:address,:city,:zip_code,:price,:user_id)");
      $insert->execute([

    ':email'=> $_POST['email'],
    ':username'=> $_POST['username'],
    ':fname'=> $_POST['fname'],
    ':lname'=> $_POST['lname'],
    ':address'=> $_POST['address'],
    ':zip_code'=> $_POST['zip_code'],
    ':city'=> $_POST['city'],
    
    ':price'=> $price,
    ':user_id'=>$_SESSION['user_id'],
  ]) ;                      

 // Notify and Redirect
 echo "<script>alert('payment success ');</script>";
  header("location:".APPURL."/download.php");
    }

      ?>
