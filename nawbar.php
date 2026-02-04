<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--===============================================================================================-->    
    <link rel="icon" type="image/png" href="images/icons/favicon.png"/>
    <link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
    <link rel="stylesheet" type="text/css" href="fonts/linearicons-v1.0.0/icon-font.min.css">
    <link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
    <link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
    <link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
    <link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
    <link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" type="text/css" href="vendor/slick/slick.css">
    <link rel="stylesheet" type="text/css" href="vendor/MagnificPopup/magnific-popup.css">
    <link rel="stylesheet" type="text/css" href="vendor/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" type="text/css" href="css/util.css">
    <link rel="stylesheet" type="text/css" href="css/main.css">

    <style>
        .profile-icon-link { display: inline-block; text-decoration: none; }
        .profile-icon { border-radius: 50%; object-fit: cover; border: 2px solid #007bff; cursor: pointer; }
        .logo-text { font-size: 28px; font-weight: 700; font-family: 'Poppins', sans-serif; color: #34495e; letter-spacing: 1px; text-transform: uppercase; text-decoration: none; }
        .logo-text span { font-weight: 600; color: #e67e22; }
        @media (max-width: 768px) { .logo-text { font-size: 22px; } }
        @media (max-width: 480px) { .logo-text { font-size: 18px; letter-spacing: 0.5px; } }
    </style>
    <!-- ================== CSS ================== -->
<style>
/* Common gap for profile icon & signup button */
.profile-icon-link,
.btn-signup {
    display: flex;
    align-items: center;
    margin-left: 20px; /* Search ke baad gap */
}

/* Profile Icon size */
.profile-icon {
    width: 32px;
    height: 32px;
    object-fit: cover;
}

/* Responsive adjust for mobile */
@media (max-width: 768px) {
    .profile-icon-link,
    .btn-signup {
        margin-left: 15px;
    }
    .profile-icon {
        width: 28px;
        height: 28px;
    }
}

/* Home Dropdown Menu Styles */
.main-menu li {
    position: relative;
}

.sub-menu {
    position: absolute;
    top: 100%;
    left: 0;
    margin-top: 8px; /* small gap under parent */
    background: #fff;
    min-width: 200px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border-radius: 4px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    z-index: 1000;
    list-style: none;
    padding: 0;
    margin: 0;
}

.main-menu li:hover .sub-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.sub-menu li {
    border-bottom: 1px solid #f0f0f0;
}

.sub-menu li:last-child {
    border-bottom: none;
}

.sub-menu a {
    display: block;
    padding: 12px 20px;
    color: #333;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 14px;
}

.sub-menu a:hover {
    background-color: #f8f9fa;
    color: #007bff;
    padding-left: 25px;
}

/* Mobile Dropdown Styles */
.has-submenu {
    position: relative;
}

/* Arrow indicators (mobile only) */
.menu-mobile .has-submenu > a {
    position: relative;
    padding-right: 18px;
}

.menu-mobile .has-submenu > a:after {
    content: '\f2f9'; /* zmdi-chevron-down */
    font-family: 'Material-Design-Iconic-Font';
    position: absolute;
    right: 0;
    top: 50%;
    transform: translateY(-50%) rotate(0deg);
    transition: transform 0.25s ease;
    font-size: 14px;
    color: #666;
}

/* Mobile: rotate when active */
.menu-mobile .has-submenu.active > a:after {
    transform: translateY(-50%) rotate(180deg);
}

/* Ensure no arrow on desktop */
.menu-desktop .has-submenu > a:after { content: none; }

.sub-menu-m {
    display: none;
    background: #f8f9fa;
    padding-left: 20px;
    list-style: none;
    margin: 0;
}

.sub-menu-m li {
    border-bottom: 1px solid #e9ecef;
}

.sub-menu-m li:last-child {
    border-bottom: none;
}

.sub-menu-m a {
    display: block;
    padding: 10px 15px;
    color: #666;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s ease;
}

.sub-menu-m a:hover {
    color: #007bff;
    background-color: #e9ecef;
}

.has-submenu.active .sub-menu-m {
    display: block;
}
</style>
</head>
<body class="animsition">

<!-- Header -->
<header>
   <!-- Desktop Header -->
<div class="container-menu-desktop">
    <!-- Topbar -->
    <div class="top-bar">
        <div class="content-topbar flex-sb-m h-full container">
            <div class="right-top-bar flex-w h-full">
                <a href="profile.php" class="flex-c-m trans-04 p-lr-25">
                    <?php if (isset($_SESSION['username'])) { echo htmlspecialchars($_SESSION['username']); } else { echo "My Account"; } ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Menu Desktop -->
    <div class="wrap-menu-desktop">
        <nav class="limiter-menu-desktop container">
            <a href="index.php" class="logo-text">UTTAM <span>SELECTION</span></a>

            <div class="menu-desktop">
                <ul class="main-menu">
                    <li class="active-menu has-submenu">
                        <a href="index.php">Home</a>
                        <ul class="sub-menu">
                            <li><a href="index.php">Home 1</a></li>
                            <li><a href="home-02.php">Home 2</a></li>
                            <li><a href="home-03.php">Home 3</a></li>
                        </ul>
                    </li>
                    <li><a href="product.php">Shop</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contect.php">Contact</a></li>
                </ul>
            </div>

            <!-- Icons -->
            <div class="wrap-icon-header flex-w flex-r-m">
                <!-- Search -->
                <div class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 js-show-modal-search">
                    <i class="zmdi zmdi-search"></i>
                </div>

                <!-- Cart -->
                <?php
                $cart_count = 0;
                if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])){
                    foreach($_SESSION['cart'] as $item){ $cart_count += isset($item['qty']) ? (int)$item['qty'] : 1; }
                }
                if(isset($_SESSION['user_id'])): ?>
                    <a href="cart.php" class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti js-show-cart" data-notify="<?= $cart_count ?>">
                        <i class="zmdi zmdi-shopping-cart"></i>
                    </a>
                    <!-- Profile Icon -->
                    <a href="profile.php" class="profile-icon-link">
                        <img src="icon/icons8-user-64.png" alt="Profile" class="profile-icon">
                    </a>
                <?php else: ?>
                    <!-- Sign Up Button -->
                    <a href="login.php">
                        <button type="button" class="btn btn-outline-secondary btn-signup">Sign-Up</button>
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</div>




    <!-- Mobile Header -->
    <div class="wrap-header-mobile">
        <div class="logo-mobile">
            <a href="index.php" class="logo-text">UTTAM <span>SELECTION</span></a>
        </div>

        <div class="wrap-icon-header flex-w flex-r-m m-r-15">
            <div class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 js-show-modal-search">
                <i class="zmdi zmdi-search"></i>
            </div>
        </div>

        <div class="btn-show-menu-mobile hamburger hamburger--squeeze">
            <span class="hamburger-box"><span class="hamburger-inner"></span></span>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div class="menu-mobile">
<ul class="topbar-mobile">
    <li>
        <div class="right-top-bar flex-w h-full user-cart-wrap">
            <!-- Username / My Account -->
            <a href="profile.php" class="username flex-c-m trans-04">
                <?php if(isset($_SESSION['username'])) { 
                    echo htmlspecialchars($_SESSION['username']); 
                } else { 
                    echo "My Account"; 
                } ?>
            </a>
            <!-- Cart Icon -->
            <?php
            $cart_count = 0;
            if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])){
                foreach($_SESSION['cart'] as $item){
                    $cart_count += isset($item['qty']) ? (int)$item['qty'] : 1;
                }
            }
            ?>
            <?php if(isset($_SESSION['user_id'])): ?>
            <a href="cart.php" class="icon-header-item icon-header-noti cart-icon" data-notify="<?= $cart_count ?>">
                <i class="zmdi zmdi-shopping-cart"></i>
            </a>
            <?php endif; ?>
        </div>
    </li>
</ul>

<!-- ✅ CSS -->
<style>
.user-cart-wrap {
    display: flex;
    align-items: center;     /* Vertical center */
    justify-content: flex-start;
    gap: 20px;               /* Username ↔ Cart gap */
    padding: 12px 18px;
}

.username {
    font-size: 16px;
    font-weight: 500;
    color: #333;
    text-decoration: none;
}

.cart-icon {
    font-size: 28px;   /* ✅ बड़ा cart icon */
    color: #333;
    position: relative;
}

.icon-header-noti[data-notify]:after {
    content: attr(data-notify);
    position: absolute;
    top: -8px;
    right: -12px;
    background: red;
    color: white;
    font-size: 12px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    text-align: center;
    line-height: 20px;
    font-weight: bold;
}
</style>

        <ul class="main-menu-m">
            <li class="has-submenu">
                <a href="index.php">Home</a>
                <ul class="sub-menu-m">
                    <li><a href="index.php">Home 1</a></li>
                    <li><a href="home-02.php">Home 2</a></li>
                    <li><a href="home-03.php">Home 3</a></li>
                </ul>
            </li>
            <li><a href="product.php">Shop</a></li>
            <li><a href="blog.php">Blog</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contect.php">Contact</a></li>
        </ul>
    </div>

    <!-- Search Modal -->
    <div class="modal-search-header flex-c-m trans-04 js-hide-modal-search" style="display:none;">
        <div class="container-search-header">
            <button class="flex-c-m btn-hide-modal-search trans-04 js-hide-modal-search">
                <img src="images/icons/icon-close2.png" alt="CLOSE">
            </button>
            <form class="wrap-search-header flex-w p-l-15" id="searchForm" method="GET" action="search.php">
                <button type="submit" class="flex-c-m trans-04"><i class="zmdi zmdi-search"></i></button>
                <input class="plh3" type="text" name="q" placeholder="Search products..." required>
            </form>
        </div>
    </div>
</header>

<!--===============================================================================================-->    
<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<script src="vendor/animsition/js/animsition.min.js"></script>
<script src="vendor/bootstrap/js/popper.js"></script>
<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="vendor/select2/select2.min.js"></script>
<script>
    $(".js-select2").each(function(){
        $(this).select2({minimumResultsForSearch: 20, dropdownParent: $(this).next('.dropDownSelect2')});
    })
</script>
<script src="vendor/daterangepicker/moment.min.js"></script>
<script src="vendor/daterangepicker/daterangepicker.js"></script>
<script src="vendor/slick/slick.min.js"></script>
<script src="js/slick-custom.js"></script>
<script src="vendor/parallax100/parallax100.js"></script>
<script>$('.parallax100').parallax100();</script>
<script src="vendor/MagnificPopup/jquery.magnific-popup.min.js"></script>
<script>
    $('.gallery-lb').each(function() {
        $(this).magnificPopup({
            delegate: 'a', type: 'image', gallery: { enabled:true }, mainClass: 'mfp-fade'
        });
    });
</script>
<script src="vendor/isotope/isotope.pkgd.min.js"></script>
<script src="vendor/sweetalert/sweetalert.min.js"></script>

<script>
$(document).ready(function(){
    // Wishlist & Cart
    $('.js-addwish-b2').on('click', function(e){ e.preventDefault(); });
    $('.js-addwish-b2').each(function(){
        var nameProduct = $(this).parent().parent().find('.js-name-b2').html();
        $(this).on('click', function(){ swal(nameProduct, "is added to wishlist !", "success"); $(this).addClass('js-addedwish-b2'); $(this).off('click'); });
    });
    $('.js-addwish-detail').each(function(){
        var nameProduct = $(this).parent().parent().parent().find('.js-name-detail').html();
        $(this).on('click', function(){ swal(nameProduct, "is added to wishlist !", "success"); $(this).addClass('js-addedwish-detail'); $(this).off('click'); });
    });
    $('.js-addcart-detail').each(function(){
        var nameProduct = $(this).parent().parent().parent().parent().find('.js-name-detail').html();
        $(this).on('click', function(){ swal(nameProduct, "is added to cart !", "success"); });
    });

    // Search Modal
    $(".js-show-modal-search").on("click", function(){ $(".modal-search-header").fadeIn(200); $(".modal-search-header input[name='q']").focus(); });
    $(".js-hide-modal-search, .btn-hide-modal-search").on("click", function(){ $(".modal-search-header").fadeOut(200); });

    // Search Form Submit
    $("#searchForm").on("submit", function(e){ 
        var query = $(this).find("input[name='q']").val().trim();
        if(query === "") { e.preventDefault(); }
    });

    // Mobile Home Dropdown Toggle
    $('.has-submenu > a').on('click', function(e) {
        e.preventDefault();
        $(this).parent().toggleClass('active');
        $(this).parent().find('.sub-menu-m').slideToggle(300);
    });
});
</script>

<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script>
    $('.js-pscroll').each(function(){
        $(this).css('position','relative'); $(this).css('overflow','hidden');
        var ps = new PerfectScrollbar(this, { wheelSpeed: 1, scrollingThreshold: 1000, wheelPropagation: false });
        $(window).on('resize', function(){ ps.update(); });
    });
</script>

</body>
</html>
