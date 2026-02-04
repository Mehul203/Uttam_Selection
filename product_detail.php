<?php
include 'db.php';

if (!isset($_GET['id'])) {
    echo "Product ID is missing.";
    exit;
}

$product_id = intval($_GET['id']);

// Fetch product info
$product_query = "SELECT * FROM products WHERE id = $product_id";
$product_result = mysqli_query($conn, $product_query);
$product = mysqli_fetch_assoc($product_result);

if (!$product) {
    echo "Product not found.";
    exit;
}

$name = $product['name'];
$price = $product['price'];
$description = $product['description'];
$featured_image = $product['image'];
$sizes = array_map('trim', explode(',', $product['size']));
$colors = array_map('trim', explode(',', $product['color']));

// Only fetch images from product_images table
$images = [];
$img_query = "SELECT image FROM product_images WHERE product_id = $product_id";
$img_result = mysqli_query($conn, $img_query);
while ($img = mysqli_fetch_assoc($img_result)) {
    $images[] = $img['image'];
}
$unique_images = array_unique($images); // Optional, in case of duplicates
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<title>Uttam Selection- Products</title>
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
	


		

	<!-- Product Detail -->
	<section class="sec-product-detail bg0 p-t-65 p-b-60">
		<div class="container">
			<div class="row">
				<div class="col-md-6 col-lg-7 p-b-30">
					<div class="p-l-25 p-r-30 p-lr-0-lg">
						<div class="wrap-slick3 flex-sb flex-w">
							<div class="wrap-slick3-dots"></div>
							<div class="wrap-slick3-arrows flex-sb-m flex-w"></div>

	<div class="slick3 gallery-lb">
<?php foreach ($images as $img): ?>
    <div class="item-slick3" data-thumb="uploads/<?= htmlspecialchars($img) ?>">
        <div class="wrap-pic-w pos-relative">
            <img src="uploads/<?= htmlspecialchars($img) ?>" alt="IMG-PRODUCT">

            <a class="flex-c-m size-108 how-pos1 bor0 fs-16 cl10 bg0 hov-btn3 trans-04" 
               href="uploads/<?= htmlspecialchars($img) ?>">
                <i class="fa fa-expand"></i>
            </a>
        </div>
    </div>
<?php endforeach; ?>
</div>

						</div>
					</div>
				</div>
					
				<div class="col-md-6 col-lg-5 p-b-30">
					<div class="p-r-50 p-t-5 p-lr-0-lg">
						<h4 class="mtext-105 cl2 js-name-detail p-b-14">
                              <?= htmlspecialchars($name) ?>
                         </h4>


						<span class="mtext-106 cl2">
   							 ₹<?= htmlspecialchars($price) ?>
                        </span>


						<p class="stext-102 cl3 p-t-23">
    						<?= nl2br(htmlspecialchars($description)) ?>
						</p>

						
						<!-- size -->
						<div class="p-t-33">
					<div class="flex-w flex-r-m p-b-10">
						<div class="size-203 flex-c-m respon6">
							Size
						</div>

						<div class="size-204 respon6-next">
							<div class="rs1-select2 bor8 bg0">
								<select class="js-select2" name="size">
									<option>Choose an option</option>
									<?php foreach ($sizes as $size): ?>
										<option value="<?= htmlspecialchars($size) ?>">Size <?= htmlspecialchars($size) ?></option>
									<?php endforeach; ?>
								</select>
								<div class="dropDownSelect2"></div>
							</div>
						</div>
					</div>
				</div>
		<!-- Color Selector -->
<div class="flex-w flex-r-m p-b-10">
	<div class="size-203 flex-c-m respon6">
		Color
	</div>

	<div class="size-204 respon6-next">
		<div class="rs1-select2 bor8 bg0">
			<select class="js-select2" name="color">
				<option>Choose a color</option>
				<?php
				$colors = array_map('trim', explode(',', $product['color']));
				foreach ($colors as $color):
				?>
					<option value="<?= htmlspecialchars($color) ?>"><?= htmlspecialchars($color) ?></option>
				<?php endforeach; ?>
			</select>
			<div class="dropDownSelect2"></div>
		</div>
	</div>
</div>

<!-- Quantity + Add to Cart -->
<div class="flex-w flex-r-m p-b-10">
	<div class="size-204 flex-w flex-m respon6-next">
		<div class="wrap-num-product flex-w m-r-20 m-tb-10">
			<div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m">
				<i class="fs-16 zmdi zmdi-minus"></i>
			</div>

			<input class="mtext-104 cl3 txt-center num-product" type="number" name="num-product" value="1">

			<div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
				<i class="fs-16 zmdi zmdi-plus"></i>
			</div>
		</div>

<button class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04 js-addcart-detail"
        data-product-id="<?= $product['id'] ?>">
    Add to cart
</button>


	</div>
</div>


						<!--  -->
						<div class="flex-w flex-m p-l-100 p-t-40 respon7">
							<div class="flex-m bor9 p-r-10 m-r-11">
								<a href="#" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 js-addwish-detail tooltip100" data-tooltip="Add to Wishlist">
									<i class="zmdi zmdi-favorite"></i>
								</a>
							</div>

							<a href="#" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100" data-tooltip="Facebook">
								<i class="fa fa-facebook"></i>
							</a>

							<a href="#" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100" data-tooltip="Twitter">
								<i class="fa fa-twitter"></i>
							</a>

							<a href="#" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100" data-tooltip="Google Plus">
								<i class="fa fa-google-plus"></i>
							</a>
						</div>
					</div>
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
