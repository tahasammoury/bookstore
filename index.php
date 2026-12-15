      <?php require "includes/header.php" ; ?>
      <?php 
            $rows = $conn->query("SELECT * FROM products WHERE status=1");
            $rows->execute();
            $allRows =$rows->fetchAll(PDO::FETCH_OBJ);
            ?>
        <div class="row mt-5">
            <?php foreach($allRows as $product) :?>
            <div class="col-lg-4 col-md-6 col-sm-10 offset-md-0 offset-sm-1">
                <div class="card" >
                    <img height="213px" class="card-img-top" src="<?php echo IMGURL;?>/<?php echo $product->image; ?>">
                    <div class="card-body" >
                        <h5 class="d-inline"><b><?php echo $product->name; ?></b> </h5>
                        <h5 class="d-inline"><div class="text-muted d-inline">(<?php echo $product->price; ?>/item)</div></h5>
                        <p><?php echo substr($product->description,0,120); ?> </p>
                         <a href="<?php echo APPURL ;?>/shopping/single.php?id=<?php echo $product->id; ?>"  class="btn btn-primary w-100 rounded my-2"> More<i class="fas fa-arrow-right"></i> </a>      
     
                    </div>
                </div>
            </br>
            </div>
            <br>
            <?php endforeach;?>
        </div>

        <?php 
        // Fetch categories
        $categories = $conn->query("SELECT * FROM categories LIMIT 3");
        $categories->execute();
        $allCategories = $categories->fetchAll(PDO::FETCH_OBJ);
        ?>

        <!-- Categories Section -->
        <div class="container-fluid bg-dark text-white py-5 mt-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                         <h3 class="text-center mb-5 font-weight-bold" style="color: var(--primary-color);">Explore Our Collections</h3>
                    </div>
                   
                    <?php foreach($allCategories as $category) :?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 border-0 shadow-lg" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                            <img src="<?php echo IMGURL; ?>/<?php echo $category->image; ?>" class="card-img-top" alt="<?php echo $category->name; ?>" style="height: 200px; object-fit: cover; opacity: 0.8;">
                            <div class="card-body text-center d-flex flex-column justify-content-center">
                                <h4 class="card-title" style="color: var(--primary-color); font-weight: 600;"><?php echo $category->name; ?></h4>
                                <a href="<?php echo APPURL; ?>/categories/single-category.php?id=<?php echo $category->id; ?>" class="btn btn-outline-light mt-3 custom-hover">Discover</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php require "includes/footer.php" ; ?>