<?php

include 'db.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);
if (!$conn) {
	die('Database connection failed. Please check credentials in db.php');
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
	<title>Uttam Selection - Products</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="images/icons/favicon.png"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/linearicons-v1.0.0/icon-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/slick/slick.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/MagnificPopup/magnific-popup.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/perfect-scrollbar/perfect-scrollbar.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
<!--===============================================================================================-->

</head>
<body class="animsition">
<!-- Product Overview -->
<div class="container mt-5">
    <div class="p-b-10"><h3 class="ltext-103 cl5">Product Overview</h3></div>

    <!-- Category Filter Buttons -->
    <div class="flex-w flex-l-m filter-tope-group m-tb-10 mb-3">
        <button class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 how-active1" data-filter="*">All Products</button>
        <?php
        $cat_sql = "SELECT * FROM categories ORDER BY id DESC";
        $cat_result = mysqli_query($conn, $cat_sql);
        if ($cat_result === false) {
            echo "<div class='alert alert-danger'>Failed to load categories: " . htmlspecialchars(mysqli_error($conn)) . "</div>";
        } else {
            while ($cat = mysqli_fetch_assoc($cat_result)) {
                $catName = htmlspecialchars($cat['name']);
                $filterClass = strtolower(preg_replace('/\s+/', '-', $cat['name']));
                echo "<button class='stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5' data-filter='.$filterClass'>$catName</button>";
            }
        }
        ?>
    </div>

    <!-- Product Grid -->
    <div class="row isotope-grid" id="product-grid">
        <?php
        $query = "SELECT products.*, categories.name AS category_name 
                  FROM products 
                  JOIN categories ON products.category_id = categories.id";
        $result = mysqli_query($conn, $query);
        if ($result === false) {
            echo "<div class='alert alert-danger'>Failed to load products: " . htmlspecialchars(mysqli_error($conn)) . "</div>";
        } else {
            while ($row = mysqli_fetch_assoc($result)) {
                $imagePath = 'uploads/' . $row['image'];
                $price = $row['price'];
                $name = htmlspecialchars($row['name']);
                $filterClass = strtolower(preg_replace('/\s+/', '-', $row['category_name']));
        ?>
        <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item <?= $filterClass ?>">
            <div class="block2">
                <div class="block2-pic hov-img0">
                    <img src="<?= $imagePath ?>" alt="<?= $name ?>">
                    <a href="product_detail.php?id=<?= $row['id'] ?>" class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04">Quick View</a>
                </div>
                <div class="block2-txt flex-w flex-t p-t-14">
                    <div class="block2-txt-child1 flex-col-l ">
                        <a href="product_detail.php?id=<?= $row['id'] ?>" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6"><?= $name ?></a>
                        <span class="stext-105 cl3">₹<?= number_format($price,2) ?></span>
                    </div>
                </div>
            </div>
        </div>
        <?php }
        }
        ?>
    </div>
</div>

<!--===============================================================================================-->	
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
	<script>
$(".js-select2").each(function(){
    $(this).select2({
        minimumResultsForSearch: 20, // Search box appears only if options > 20
        dropdownParent: $(this).next('.dropDownSelect2') // Appends dropdown inside this sibling element
    });
});
</script>
<!--===============================================================================================-->
	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>
<!--===============================================================================================-->
	<script src="vendor/slick/slick.min.js"></script>
	<script src="js/slick-custom.js"></script>
<!--===============================================================================================-->
	<script src="vendor/parallax100/parallax100.js"></script>
	<script>
        $('.parallax100').parallax100();
	</script>
<!--===============================================================================================-->
	<script src="vendor/MagnificPopup/jquery.magnific-popup.min.js"></script>
	<script>
		$('.gallery-lb').each(function() { // the containers for all your galleries
			$(this).magnificPopup({
		        delegate: 'a', // the selector for gallery item
		        type: 'image',
		        gallery: {
		        	enabled:true
		        },
		        mainClass: 'mfp-fade'
		    });
		});
	</script>
<!--===============================================================================================-->
	<script src="vendor/isotope/isotope.pkgd.min.js"></script>
<!--===============================================================================================-->
	<!-- SweetAlert -->
<script src="vendor/sweetalert/sweetalert.min.js"></script>

<script>
    // Wishlist - b2
    $('.js-addwish-b2').each(function () {
        var nameProduct = $(this).parent().parent().find('.js-name-b2').html();
        $(this).on('click', function (e) {
            e.preventDefault();
            swal(nameProduct, "is added to wishlist!", "success");
            $(this).addClass('js-addedwish-b2');
            $(this).off('click');
        });
    });

    // Wishlist - detail
    $('.js-addwish-detail').each(function () {
        var nameProduct = $(this).parent().parent().parent().find('.js-name-detail').html();
        $(this).on('click', function (e) {
            e.preventDefault();
            swal(nameProduct, "is added to wishlist!", "success");
            $(this).addClass('js-addedwish-detail');
            $(this).off('click');
        });
    });

    // Add to cart
    $('.js-addcart-detail').on('click', function () {
        const productId = $(this).data('product-id');

        $.ajax({
            url: 'add_to_cart.php',
            method: 'POST',
            data: { product_id: productId },
            success: function (response) {
                const res = JSON.parse(response);
                if (res.status === 'success') {
                    swal("Success!", "Product added to cart!", "success");
                } else {
                    swal("Error", res.message || "Failed to add product", "error");
                }
            },
            error: function () {
                swal("Error", "AJAX request failed", "error");
            }
        });
    });
</script>

<!-- Perfect Scrollbar -->
<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script>
    $('.js-pscroll').each(function () {
        $(this).css('position', 'relative');
        $(this).css('overflow', 'hidden');
        var ps = new PerfectScrollbar(this, {
            wheelSpeed: 1,
            scrollingThreshold: 1000,
            wheelPropagation: false,
        });

        $(window).on('resize', function () {
            ps.update();
        });
    });








	
</script>


<!-- Main JS -->
<script src="js/main.js"></script>
