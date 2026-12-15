<?php require  "../includes/header.php"; ?>
<?php require  "../config/config.php"; ?>

<?php 

    if($_SERVER['REQUEST_METHOD']=='GET' && realpath(__FILE__) == realpath( $_SERVER['SCRIPT_FILENAME'] ) ) {
        /* 
        Up to you which header to send, some prefer 404 even if 
        the files does exist for security
        */
        header( 'HTTP/1.0 403 Forbidden', TRUE, 403 );

        /* choose the appropriate page to redirect users */
        die( header( 'location: '.APPURL.'/shopping/wishlist.php' ));

    }

    // Remove from Wishlist
    if(isset($_POST['delete'])) {
        $id = $_POST['id'];

        // Delete DB
        $delete = $conn->prepare("DELETE FROM wishlist WHERE id=:id");
        
        $delete->execute([':id' => $id]);
    }


    if(!isset($_SESSION['username'])) {
        header("location: ".APPURL."");
    }

?>


<?php require  "../includes/footer.php"; ?>
