<?php require "includes/header.php" ; ?> 
<?php require "config/config.php" ; ?> 
<?php

// Get cart items
$select = $conn->query("SELECT * FROM cart WHERE user_id='$_SESSION[user_id]'");
$select->execute();
$allProducts = $select->fetchAll(PDO::FETCH_OBJ);

// Create ZIP
$zipname = 'books.zip';
$zip = new ZipArchive;
$zip->open($zipname, ZipArchive::CREATE);

// Add files based on quantity
foreach ($allProducts as $product) {
    $quantity = $product->pro_amount;
    
    // Add file multiple times
    for ($i = 1; $i <= $quantity; $i++) {
        // Add number to filename (e.g., book_1.pdf, book_2.pdf)
        $fileInfo = pathinfo($product->pro_file);
        $fileName = $fileInfo['filename'] . "_" . $i . "." . $fileInfo['extension'];
        
        $zip->addFile("books/" . $product->pro_file, $fileName);
    }
}

$zip->close();

// Download ZIP
header('Content-Type: application/zip');
header('Content-disposition: attachment; filename=' . $zipname);
readfile($zipname);

// Clear cart
 $delete=$conn->query("DELETE FROM cart WHERE user_id='$_SESSION[user_id]'");
$delete->execute();
// Delete ZIP file
unlink($zipname);

?>