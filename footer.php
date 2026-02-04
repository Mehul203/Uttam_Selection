<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">

	<!-- Favicon -->
	<link rel="icon" type="image/png" href="images/icons/favicon.png"/>

	<!-- Font Awesome Icons (Latest Version) -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous">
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
	<!-- Custom CSS with Media Queries -->
	<style>
		/* Custom CSS Variables */
		:root {
			--primary-color: #333;
			--secondary-color: #666;
			--accent-color: #007bff;
			--text-light: #999;
			--bg-dark: #1a1a1a;
			--border-color: #e0e0e0;
		}

		/* Footer Styles */
		.footer-custom {
			background-color: var(--bg-dark);
			color: #fff;
			padding: 60px 0 30px;
		}

		.footer-custom h4 {
			color: #fff;
			font-size: 1.2rem;
			font-weight: 600;
			margin-bottom: 25px;
			text-transform: uppercase;
			letter-spacing: 1px;
		}

		.footer-custom ul {
			list-style: none;
			padding: 0;
		}

		.footer-custom ul li {
			margin-bottom: 12px;
		}

		.footer-custom ul li a {
			color: var(--text-light);
			text-decoration: none;
			transition: all 0.3s ease;
			font-size: 0.95rem;
		}

		.footer-custom ul li a:hover {
			color: var(--accent-color);
			padding-left: 5px;
		}

		.footer-custom p {
			color: var(--text-light);
			line-height: 1.6;
			margin-bottom: 20px;
		}

		/* Social Media Icons */
		.social-icons a {
			display: inline-block;
			width: 40px;
			height: 40px;
			background-color: var(--primary-color);
			color: #fff;
			text-align: center;
			line-height: 40px;
			border-radius: 50%;
			margin-right: 15px;
			transition: all 0.3s ease;
			text-decoration: none;
		}

		.social-icons a:hover {
			background-color: var(--accent-color);
			transform: translateY(-3px);
		}

		/* Newsletter Form */
		.newsletter-form {
			position: relative;
		}

		.newsletter-form input {
			width: 100%;
			padding: 12px 15px;
			border: 1px solid var(--border-color);
			border-radius: 25px;
			background-color: #fff;
			color: var(--primary-color);
			font-size: 0.95rem;
			transition: all 0.3s ease;
		}

		.newsletter-form input:focus {
			outline: none;
			border-color: var(--accent-color);
			box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
		}

		.newsletter-form button {
			width: 100%;
			padding: 12px 20px;
			background-color: var(--accent-color);
			color: #fff;
			border: none;
			border-radius: 25px;
			font-weight: 600;
			text-transform: uppercase;
			letter-spacing: 1px;
			transition: all 0.3s ease;
			margin-top: 15px;
		}

		.newsletter-form button:hover {
			background-color: #0056b3;
			transform: translateY(-2px);
		}

		/* Copyright Section */
		.copyright {
			border-top: 1px solid #333;
			padding-top: 30px;
			margin-top: 40px;
			text-align: center;
			color: var(--text-light);
		}

		.copyright a {
			color: var(--accent-color);
			text-decoration: none;
		}

		.copyright a:hover {
			text-decoration: underline;
		}

		/* Back to Top Button */
		.back-to-top, .btn-back-to-top {
			position: fixed;
			bottom: 30px;
			right: 30px;
			width: 50px;
			height: 50px;
			background-color: var(--accent-color);
			color: #fff;
			border: none;
			border-radius: 50%;
			cursor: pointer;
			display: none;
			align-items: center;
			justify-content: center;
			transition: all 0.3s ease;
			z-index: 1000;
		}

		.back-to-top:hover, .btn-back-to-top:hover {
			background-color: #0056b3;
			transform: translateY(-3px);
		}

		.back-to-top.show, .btn-back-to-top.show {
			display: flex;
		}

		/* Responsive Media Queries */
		@media (max-width: 1199.98px) {
			.footer-custom {
				padding: 50px 0 25px;
			}
		}

		@media (max-width: 991.98px) {
			.footer-custom {
				padding: 40px 0 20px;
			}

			.footer-custom h4 {
				font-size: 1.1rem;
				margin-bottom: 20px;
			}

			.footer-custom .col-lg-3 {
				margin-bottom: 30px;
			}
		}

		@media (max-width: 767.98px) {
			.footer-custom {
				padding: 30px 0 15px;
			}

			.footer-custom h4 {
				font-size: 1rem;
				margin-bottom: 15px;
			}

			.footer-custom .col-sm-6 {
				margin-bottom: 25px;
			}

			.social-icons a {
				width: 35px;
				height: 35px;
				line-height: 35px;
				margin-right: 10px;
			}

			.newsletter-form input,
			.newsletter-form button {
				padding: 10px 15px;
			}
		}

		@media (max-width: 575.98px) {
			.footer-custom {
				padding: 25px 0 10px;
			}

			.footer-custom h4 {
				font-size: 0.95rem;
				margin-bottom: 12px;
			}

			.footer-custom ul li {
				margin-bottom: 8px;
			}

			.footer-custom ul li a {
				font-size: 0.9rem;
			}

			.social-icons a {
				width: 32px;
				height: 32px;
				line-height: 32px;
				margin-right: 8px;
			}

			.back-to-top, .btn-back-to-top {
				bottom: 20px;
				right: 20px;
				width: 45px;
				height: 45px;
			}
		}

		/* Animation Classes */
		.fade-in {
			animation: fadeIn 0.6s ease-in;
		}

		@keyframes fadeIn {
			from { opacity: 0; transform: translateY(20px); }
			to { opacity: 1; transform: translateY(0); }
		}

		/* Newsletter Message Styles */
		.alert {
			padding: 12px 15px;
			border-radius: 8px;
			font-size: 0.9rem;
			border: none;
			animation: slideIn 0.3s ease-out;
		}

		.alert-success {
			background-color: #d4edda;
			color: #155724;
			border-left: 4px solid #28a745;
		}

		.alert-danger {
			background-color: #f8d7da;
			color: #721c24;
			border-left: 4px solid #dc3545;
		}

		.alert i {
			margin-right: 8px;
		}

		@keyframes slideIn {
			from { opacity: 0; transform: translateY(-10px); }
			to { opacity: 1; transform: translateY(0); }
		}

		/* Utility Classes */
		.text-primary { color: var(--accent-color) !important; }
		.bg-primary { background-color: var(--accent-color) !important; }
		.border-primary { border-color: var(--accent-color) !important; }
	</style>

</head>
<body class="animsition">
	<!-- Footer -->
	<footer class="footer-custom">
		<div class="container">
			<div class="row">
				<div class="col-sm-6 col-lg-3 mb-4 mb-lg-0">
					<h4 class="fade-in">Categories</h4>
					<ul class="fade-in">
						<li><a href="#" class="d-block py-1">Boys</a></li>
						<li><a href="#" class="d-block py-1">Girls</a></li>
					</ul>
				</div>

				<div class="col-sm-6 col-lg-3 mb-4 mb-lg-0">
					<h4 class="fade-in">Help</h4>
					<ul class="fade-in">
						<li><a href="my_orders.php" class="d-block py-1">Track Order</a></li>
						<li><a href="FAQS.PHP" class="d-block py-1">FAQS</a></li>
					</ul>
				</div>

				<div class="col-sm-6 col-lg-3 mb-4 mb-lg-0">
					<h4 class="fade-in">Get in Touch</h4>
					<p class="fade-in">Any questions? Let us know in store at Khatriwad, the groove next to Bhairavnath Temple, Palitana</p>
					
					<div class="social-icons fade-in">
						<?php
// Instagram link fetch
$sql = "SELECT url FROM social_links WHERE platform = 'instagram' LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $instagram = $row['url'];
} else {
    $instagram = "https://instagram.com/yourusername"; // default link
}
?>

<a href="<?= htmlspecialchars($instagram) ?>" target="" aria-label="Instagram">
    <i class="fab fa-instagram"></i>
</a>

					<?php
// Email link fetch
$sql_email = "SELECT url FROM social_links WHERE platform = 'email' LIMIT 1";
$result_email = $conn->query($sql_email);

if ($result_email && $result_email->num_rows > 0) {
    $row_email = $result_email->fetch_assoc();
    $email = $row_email['url'];
} else {
    $email = "yourmail@example.com"; // default email
}

// Telegram link fetch
$sql_telegram = "SELECT url FROM social_links WHERE platform = 'telegram' LIMIT 1";
$result_telegram = $conn->query($sql_telegram);

if ($result_telegram && $result_telegram->num_rows > 0) {
    $row_telegram = $result_telegram->fetch_assoc();
    $telegram = $row_telegram['url'];
} else {
    $telegram = "https://t.me/yourusername"; // default telegram
}
?>

<a href="mailto:<?= htmlspecialchars($email) ?>" aria-label="Email">
    <i class="fas fa-envelope"></i>
</a>

<a href="<?= htmlspecialchars($telegram) ?>" target="" aria-label="Telegram">
    <i class="fab fa-telegram"></i>
</a>

					</div>
				</div>

				<div class="col-sm-6 col-lg-3 mb-4 mb-lg-0">
		
					<h4 class="fade-in">Newsletter</h4>
					<form class="newsletter-form fade-in" id="newsletterForm">
						<div class="mb-3">
							<input type="email" name="email" class="form-control" placeholder="email@example.com" required>
						</div>
						<button type="submit" class="btn btn-primary w-100" id="subscribeBtn">
							<span class="btn-text">Subscribe Now</span>
							<span class="btn-loading" style="display: none;">
								<i class="fas fa-spinner fa-spin"></i> Subscribing...
							</span>
						</button>
					</form>
					<div id="newsletterMessage" class="mt-3" style="display: none;"></div>
				</div>
			</div>

			<div class="copyright fade-in">
				<p class="mb-0">
					Copyright &copy; <script>document.write(new Date().getFullYear());</script> All rights reserved | 
					Made with <i class="fas fa-heart text-danger"></i> by 
					<a href="devloper.php" target="_blank">Solanki Mehul</a>
				</p>
			</div>
		</div>
	</footer>

		<!-- Back to top -->
	<div class="btn-back-to-top" id="myBtn">
		<span class="symbol-btn-back-to-top">
			<i class="zmdi zmdi-chevron-up"></i>
		</span>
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
				minimumResultsForSearch: 20,
				dropdownParent: $(this).next('.dropDownSelect2')
			});
		})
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
	<script src="vendor/sweetalert/sweetalert.min.js"></script>
	<script>
		$('.js-addwish-b2').on('click', function(e){
			e.preventDefault();
		});

		$('.js-addwish-b2').each(function(){
			var nameProduct = $(this).parent().parent().find('.js-name-b2').html();
			$(this).on('click', function(){
				swal(nameProduct, "is added to wishlist !", "success");

				$(this).addClass('js-addedwish-b2');
				$(this).off('click');
			});
		});

		$('.js-addwish-detail').each(function(){
			var nameProduct = $(this).parent().parent().parent().find('.js-name-detail').html();

			$(this).on('click', function(){
				swal(nameProduct, "is added to wishlist !", "success");

				$(this).addClass('js-addedwish-detail');
				$(this).off('click');
			});
		});

		/*---------------------------------------------*/

		$('.js-addcart-detail').each(function(){
			var nameProduct = $(this).parent().parent().parent().parent().find('.js-name-detail').html();
			$(this).on('click', function(){
				swal(nameProduct, "is added to cart !", "success");
			});
		});
	
	</script>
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
	<script src="js/main.js"></script>
	<script>
		(function() {
			var backToTop = document.getElementById('myBtn');
			if (!backToTop) return;

			function toggleBackToTopVisibility() {
				if (window.pageYOffset > 200) {
					backToTop.classList.add('show');
				} else {
					backToTop.classList.remove('show');
				}
			}

			window.addEventListener('scroll', toggleBackToTopVisibility);
			toggleBackToTopVisibility();

			backToTop.addEventListener('click', function(e) {
				e.preventDefault();
				window.scrollTo({ top: 0, behavior: 'smooth' });
			});
		})();
	</script>

	<!-- Newsletter Subscription Script -->
	<script>
		$(document).ready(function() {
			$('#newsletterForm').on('submit', function(e) {
				e.preventDefault();
				
				var email = $('input[name="email"]').val();
				var $btn = $('#subscribeBtn');
				var $btnText = $('.btn-text');
				var $btnLoading = $('.btn-loading');
				var $message = $('#newsletterMessage');
				
				// Show loading state
				$btn.prop('disabled', true);
				$btnText.hide();
				$btnLoading.show();
				$message.hide();
				
				// Send AJAX request
				$.ajax({
					url: 'newsletter_subscribe.php',
					type: 'POST',
					data: { email: email },
					dataType: 'json',
					success: function(response) {
						if (response.success) {
							$message.removeClass('alert-danger').addClass('alert-success')
								.html('<i class="fas fa-check-circle"></i> ' + response.message)
								.show();
							$('#newsletterForm')[0].reset();
						} else {
							$message.removeClass('alert-success').addClass('alert-danger')
								.html('<i class="fas fa-exclamation-circle"></i> ' + response.message)
								.show();
						}
					},
					error: function() {
						$message.removeClass('alert-success').addClass('alert-danger')
							.html('<i class="fas fa-exclamation-circle"></i> Sorry, there was an error. Please try again later.')
							.show();
					},
					complete: function() {
						// Reset button state
						$btn.prop('disabled', false);
						$btnText.show();
						$btnLoading.hide();
					}
				});
			});
		});
	</script>

</body>
</html>

