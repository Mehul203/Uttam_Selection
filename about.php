<?php
include 'db.php';
?>
<?php include 'nawbar.php'; ?>

<body class="animsition">
	

	<!-- Title page -->
	<section class="bg-img1 txt-center p-lr-15 p-tb-92" style="background-image: url('images/front-view-woman-holding-shopping-bags.jpg');">
		<h2 class="ltext-105 cl0 txt-center">
			About
		</h2>
	</section>	


	<!-- Content page -->
	<section class="bg0 p-t-75 p-b-120">
		<div class="container">
			<div class="row p-b-148">
				<div class="col-md-7 col-lg-8">
					<div class="p-t-7 p-r-85 p-r-15-lg p-r-0-md">
					<h3 class="mtext-111 cl2 p-b-16">
    Our Story
</h3>

<p class="stext-113 cl6 p-b-26">
    Welcome to <strong>Uttam Selection Shop</strong>, your one-stop destination for premium children’s wear. Founded with a passion for comfort, style, and quality, we have been serving families with trendy and durable clothing that children love to wear. From everyday essentials to festive outfits, our collection is thoughtfully curated to make every child feel special.
</p>

<p class="stext-113 cl6 p-b-26">
    At <strong>Uttam Selection Shop</strong>, we understand the needs of growing children. That’s why our garments are made from soft, breathable fabrics that ensure maximum comfort while keeping them stylish. Our designs combine the latest fashion trends with practical functionality, making dressing up fun and effortless for both parents and kids.
</p>

<p class="stext-113 cl6 p-b-26">
    Our mission is to provide high-quality children’s clothing that is safe, sustainable, and affordable. We are committed to making shopping for children a joyful experience, offering a wide range of sizes, colors, and designs to suit every occasion. Whether it’s playful casuals, cozy sleepwear, or charming party outfits, <strong>Uttam Selection Shop</strong> has it all.
</p>

<p class="stext-113 cl6 p-b-26">
   Any questions? Let us know in-store at <strong>Khatriwad, the groove next to Bhairavnath Temple, Palitana</strong>. Experience the perfect blend of style, comfort, and quality at <strong>Uttam Selection Shop</strong> – where children’s fashion meets happiness!
</p>

					</div>
				</div>

				<div class="col-11 col-md-5 col-lg-4 m-lr-auto">
					<div class="how-bor1 ">
						<div class="hov-img0">
							<img src="images/messy-interior-full-clothing.jpg" alt="IMG">
						</div>
					</div>
				</div>
			</div>
			
			<div class="row">
				<div class="order-md-2 col-md-7 col-lg-8 p-b-30">
					<div class="p-t-7 p-l-85 p-l-15-lg p-l-0-md">
						<h3 class="mtext-111 cl2 p-b-16">
    Our Mission
</h3>

<p class="stext-113 cl6 p-b-26">
    At <strong>Uttam Selection Shop</strong>, our mission is to provide high-quality, stylish, and comfortable clothing for children. We believe that every child deserves to feel confident and happy in what they wear. Our goal is to create garments that combine fashion, functionality, and safety, making everyday dressing a delightful experience for both kids and parents.
</p>

<p class="stext-113 cl6 p-b-26">
    We are committed to using soft, durable, and breathable fabrics that are gentle on children’s skin. By carefully curating our collection with the latest trends and timeless designs, we ensure that our clothing supports the active lifestyle of children while keeping them stylish for any occasion.
</p>

<div class="bor16 p-l-29 p-b-9 m-t-22">
    <p class="stext-114 cl6 p-r-40 p-b-11">
        “Clothes that make kids smile and parents proud.” Our mission goes beyond fashion – we aim to inspire creativity, confidence, and joy in every child who wears our designs.
    </p>

    <span class="stext-111 cl8">
        - Uttam Selection Shop Team
    </span>
</div>

					</div>
				</div>

				<div class="order-md-1 col-11 col-md-5 col-lg-4 m-lr-auto p-b-30">
					<div class="how-bor2">
						<div class="hov-img0">
							<img src="images/cute-little-girl-shopping.jpg" alt="IMG">
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>	

    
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
				minimumResultsForSearch: 20,
				dropdownParent: $(this).next('.dropDownSelect2')
			});
		})
	</script>
<!--===============================================================================================-->
	<script src="vendor/MagnificPopup/jquery.magnific-popup.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
	<script>
		$('.js-pscroll').each(function(){
			$(this).css('position','relative');
			$(this).css('overflow','hidden');
			var ps = new PerfectScrollbar(this, {
				wheelSpeed: 1,
				scrollingThreshold: 1000,
				wheelPropagation: false,
			});

			$(window).on('resize', function(){
				ps.update();
			})
		});
	</script>
<!--===============================================================================================-->
    <?php include 'footer.php'; ?>
	
</body>
</html>