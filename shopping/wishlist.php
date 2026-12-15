<?php require  "../includes/header.php"; ?>
<?php require  "../config/config.php"; ?>  

<?php 
    // Auth Check
    if(!isset($_SESSION['user_id'])){
        header("location: ".APPURL."");
    }

    // Fetch Wishlist
    $select = $conn->prepare("SELECT * FROM wishlist WHERE user_id = :user_id");
    $select->execute([':user_id' => $_SESSION['user_id']]);
    $products = $select->fetchAll(PDO::FETCH_OBJ);
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h3 class="mt-5">My Wishlist</h3>
            <?php if(count($products) > 0) : ?>
            <table class="table mt-4">
                <thead>
                    <tr>
                        <th scope="col">Image</th>
                        <th scope="col">Name</th>
                        <th scope="col">Price</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $product) : ?>
                    <tr>
                        <td><img src="<?php echo IMGURL; ?>/<?php echo $product->pro_image; ?>" width="60" alt="<?php echo $product->pro_name; ?>"></td>
                        <td><?php echo $product->pro_name; ?></td>
                        <td>$<?php echo $product->pro_price; ?></td>
                        <td>
                            <form method="POST" action="delete-item-wishlist.php">
                                <input type="hidden" name="id" value="<?php echo $product->id; ?>">
                                <button type="submit" name="delete" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else : ?>
                <div class="alert alert-info mt-4">Your wishlist is empty.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require  "../includes/footer.php"; ?>