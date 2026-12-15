<?php require "includes/header.php"; ?>
<?php 

if(isset($_POST['submit'])) {
    $search = $_POST['search'];
    // Secure search query using LIKE with wildcards
    $rows = $conn->prepare("SELECT * FROM products WHERE status=1 AND (name LIKE :search OR description LIKE :search)");
    $rows->execute([':search' => "%$search%"]);
    $allRows = $rows->fetchAll(PDO::FETCH_OBJ);
} else {
    // Redirect if direct access
    header("location: ".APPURL);
}

?>

<div class="container mt-5 mb-5 align-center">
    <h3 class="text-center mb-5">Search Results for "<?php echo htmlspecialchars($search); ?>"</h3>
    
    <?php if(count($allRows) > 0) : ?>
        <div class="row">
            <?php foreach($allRows as $product) :?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img height="213px" class="card-img-top" src="<?php echo IMGURL;?>/<?php echo $product->image; ?>" style="object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><b><?php echo $product->name; ?></b></h5>
                        <div class="text-muted mb-2">$<?php echo $product->price; ?></div>
                        <p class="card-text flex-grow-1"><?php echo substr($product->description, 0, 80); ?>...</p>
                        <a href="<?php echo APPURL ;?>/shopping/single.php?id=<?php echo $product->id; ?>"  class="btn btn-primary w-100 rounded mt-auto"> View Details <i class="fas fa-arrow-right"></i> </a>      
                    </div>
                </div>
            </div>
            <?php endforeach;?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            No books found matching your criteria. <a href="<?php echo APPURL; ?>">Browse all books</a>.
        </div>
    <?php endif; ?>
</div>

<?php require "includes/footer.php"; ?>
