<?php 
include 'db.php'; // database connection

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
?>

<?php include "nawbar.php"; ?>


<!-- Main Content -->
<div class="bg0 p-t-23 p-b-140">
    <div class="container">
        <!-- Breadcrumb -->
        <div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
            <a href="index.php" class="stext-109 cl8 hov-cl1 trans-04">
                Home
                <i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
            </a>
            <span class="stext-109 cl4">Search Results</span>
        </div>

        <!-- Search Results Header -->
        <div class="row">
            <div class="col-12">
                <div class="text-center p-t-40 p-b-40">
                    <h2 class="ltext-103 cl5">Search Results</h2>
                    <?php if ($q != ''): ?>
                        <p class="stext-107 cl6 p-t-20">
                            Showing results for: <strong class="text-primary">"<?= htmlspecialchars($q) ?>"</strong>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="row isotope-grid" id="product-grid">
            <?php
            if ($q != '') {
                $sql = "SELECT products.*, categories.name AS category_name 
                        FROM products 
                        JOIN categories ON products.category_id = categories.id
                        WHERE products.name LIKE ? 
                           OR products.description LIKE ? 
                           OR products.color LIKE ? 
                           OR products.size LIKE ?";
                $stmt = $conn->prepare($sql);

                if ($stmt === false) {
                    die("SQL error: " . $conn->error);
                }

                $search = "%$q%";
                $stmt->bind_param("ssss", $search, $search, $search, $search);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $found_categories = array();
                    while ($row = $result->fetch_assoc()) {
                        $imagePath = 'uploads/' . $row['image'];
                        $price = $row['price'];
                        $name = htmlspecialchars($row['name']);
                        $filterClass = strtolower(preg_replace('/\s+/', '-', $row['category_name']));
                        $found_categories[] = $row['category_id'];
                        ?>
                        <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item <?= $filterClass ?>">
                            <div class="block2">
                                <div class="block2-pic hov-img0">
                                    <img src="<?= $imagePath ?>" alt="<?= $name ?>" onerror="this.src='images/placeholder.jpg'">
                                    <a href="product_detail.php?id=<?= $row['id'] ?>" 
                                       class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04">
                                       Quick View
                                    </a>
                                </div>
                                <div class="block2-txt flex-w flex-t p-t-14">
                                    <div class="block2-txt-child1 flex-col-l ">
                                        <a href="product_detail.php?id=<?= $row['id'] ?>" 
                                           class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                            <?= $name ?>
                                        </a>
                                        <span class="stext-105 cl3">₹<?= number_format($price, 2) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    
                    // Show Related Products
                    if (!empty($found_categories)) {
                        $unique_categories = array_unique($found_categories);
                        $category_ids = implode(',', $unique_categories);
                        
                        $related_sql = "SELECT products.*, categories.name AS category_name 
                                       FROM products 
                                       JOIN categories ON products.category_id = categories.id
                                       WHERE products.category_id IN ($category_ids)
                                       AND products.name NOT LIKE ?
                                       ORDER BY RAND() 
                                       LIMIT 8";
                        $related_stmt = $conn->prepare($related_sql);
                        
                        if ($related_stmt !== false) {
                            $related_stmt->bind_param("s", $search);
                            $related_stmt->execute();
                            $related_result = $related_stmt->get_result();
                            
                            if ($related_result->num_rows > 0) {
                                ?>
                                </div>
                                
                                <!-- Related Products Section -->
                                <div class="row">
                                    <div class="col-12">
                                        <div class="text-center p-t-60 p-b-40">
                                            <h3 class="ltext-103 cl5">Related Products</h3>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row isotope-grid" id="related-products">
                                    <?php
                                    while ($related_row = $related_result->fetch_assoc()) {
                                        $related_imagePath = 'uploads/' . $related_row['image'];
                                        $related_price = $related_row['price'];
                                        $related_name = htmlspecialchars($related_row['name']);
                                        $related_filterClass = strtolower(preg_replace('/\s+/', '-', $related_row['category_name']));
                                        ?>
                                        <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item <?= $related_filterClass ?>">
                                            <div class="block2">
                                                <div class="block2-pic hov-img0">
                                                    <img src="<?= $related_imagePath ?>" alt="<?= $related_name ?>" onerror="this.src='images/placeholder.jpg'">
                                                    <a href="product_detail.php?id=<?= $related_row['id'] ?>" 
                                                       class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04">
                                                       Quick View
                                                    </a>
                                                </div>
                                                <div class="block2-txt flex-w flex-t p-t-14">
                                                    <div class="block2-txt-child1 flex-col-l ">
                                                        <a href="product_detail.php?id=<?= $related_row['id'] ?>" 
                                                           class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                                            <?= $related_name ?>
                                                        </a>
                                                        <span class="stext-105 cl3">₹<?= number_format($related_price, 2) ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
                                <?php
                            }
                        }
                    }
                }
            }
            ?>
        </div>
        
        <!-- No Results Message at Bottom -->
        <?php if ($q != '' && $result->num_rows == 0): ?>
        <div class="row">
            <div class="col-12">
                <div class="text-center p-t-100 p-b-100">
                    <h2 class="ltext-103 cl5 m-b-30">No Results Found</h2>
                    <p class="stext-107 cl6 m-b-30">
                        No products found for "<?= htmlspecialchars($q) ?>"
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($q == ''): ?>
        <div class="row">
            <div class="col-12">
                <div class="text-center p-t-100 p-b-100">
                    <h2 class="ltext-103 cl5 m-b-30">Search Products</h2>
                    <p class="stext-107 cl6 m-b-30">
                        Please enter a search term to find products.
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include "footer.php";?>