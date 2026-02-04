<?php include "nawbar.php"; ?>
<?php
include 'db.php';
$blogCategories = [];
$catSql = "SELECT * FROM categories ORDER BY id DESC";
$catRes = mysqli_query($conn, $catSql);
if ($catRes) {
	while ($row = mysqli_fetch_assoc($catRes)) {
		$blogCategories[] = $row;
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Blog</title>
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
	<link rel="stylesheet" type="text/css" href="vendor/perfect-scrollbar/perfect-scrollbar.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
<!--===============================================================================================-->
</head>
<?php
include 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<h2 style='text-align:center;margin-top:50px;'>Blog not found!</h2>");
}

$id = (int)$_GET['id'];
$sql = "SELECT * FROM blogs WHERE id = $id LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("<h2 style='text-align:center;margin-top:50px;'>Blog not found!</h2>");
}

$row = $result->fetch_assoc();
?>


<body class="animsition">

<!-- Breadcrumb -->
<div class="container">
    <div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
        <a href="index.php" class="stext-109 cl8 hov-cl1 trans-04">
            Home
            <i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
        </a>

        <a href="blog.php" class="stext-109 cl8 hov-cl1 trans-04">
            Blog
            <i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
        </a>

        <span class="stext-109 cl4">
            <?= htmlspecialchars($row['title']) ?>
        </span>
    </div>
</div>

<!-- Content page -->
<section class="bg0 p-t-52 p-b-20">
    <div class="container">
        <div class="row">
            <!-- Blog Content -->
            <div class="col-md-8 col-lg-9 p-b-80">
                <div class="p-r-45 p-r-0-lg">
                    
                    <!-- Image -->
                    <div class="wrap-pic-w how-pos5-parent">
                        <img src="uploads/<?= $row['image'] ?>" alt="IMG-BLOG" style="max-height:450px;width:100%;object-fit:cover;">
                        <div class="flex-col-c-m size-123 bg9 how-pos5">
                            <span class="ltext-107 cl2 txt-center">
                                <?= date('d', strtotime($row['created_at'])) ?>
                            </span>
                            <span class="stext-109 cl3 txt-center">
                                <?= date('M Y', strtotime($row['created_at'])) ?>
                            </span>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="p-t-32">
                        <span class="flex-w flex-m stext-111 cl2 p-b-19">
                            <span>
                                <span class="cl4">By</span> <?= htmlspecialchars($row['author']) ?>
                                <span class="cl12 m-l-4 m-r-6">|</span>
                            </span>

                            <span>
                                <?= date('d M, Y', strtotime($row['created_at'])) ?>
                                <span class="cl12 m-l-4 m-r-6">|</span>
                            </span>

                            <span>
                                <?= htmlspecialchars($row['category'] ?? 'General') ?>
                                <span class="cl12 m-l-4 m-r-6">|</span>
                            </span>

                            <span>0 Comments</span>
                        </span>

                        <h4 class="ltext-109 cl2 p-b-28">
                            <?= htmlspecialchars($row['title']) ?>
                        </h4>

                        <p class="stext-117 cl6 p-b-26">
                            <?= nl2br($row['content']) ?>
                        </p>
                    </div>

                    <!-- Tags (Optional) -->
                    <?php if (!empty($row['tags'])) { ?>
                    <div class="flex-w flex-t p-t-16">
                        <span class="size-216 stext-116 cl8 p-t-4">Tags</span>
                        <div class="flex-w size-217">
                            <?php
                            $tags = explode(',', $row['tags']);
                            foreach ($tags as $tag) {
                                echo '<a href="#" class="flex-c-m stext-107 cl6 size-301 bor7 p-lr-15 hov-tag1 trans-04 m-r-5 m-b-5">'
                                    . htmlspecialchars(trim($tag)) . '</a>';
                            }
                            ?>
                        </div>
                    </div>
                    <?php } ?>

                    <!-- Comment Form -->
                    <div class="p-t-40">
                        <h5 class="mtext-113 cl2 p-b-12">Leave a Comment</h5>
                        <p class="stext-107 cl6 p-b-40">
                            Your email address will not be published. Required fields are marked *
                        </p>

                  <?php
include 'db.php';

// 🔹 Blog data fetch
$blog_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$blog_sql = "SELECT * FROM blogs WHERE id = $blog_id";
$blog_result = $conn->query($blog_sql);
$blog = $blog_result->fetch_assoc();

// 🔹 Comment submit handling
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $comment = $conn->real_escape_string($_POST['comment']);

    if (!empty($name) && !empty($email) && !empty($comment)) {
        $sql = "INSERT INTO comments (blog_id, name, email, comment)
                VALUES ('$blog_id', '$name', '$email', '$comment')";

        if ($conn->query($sql)) {
            $message = "<div style='color:green; margin-bottom:10px;'>✅ Your comment has been submitted successfully!</div>";
        } else {
            $message = "<div style='color:red; margin-bottom:10px;'>❌ Error: " . htmlspecialchars($conn->error) . "</div>";
        }
    } else {
        $message = "<div style='color:red; margin-bottom:10px;'>❗ All fields are required.</div>";
    }
}

// 🔹 Fetch existing comments
$comments_sql = "SELECT * FROM comments WHERE blog_id = $blog_id ORDER BY created_at DESC";
$comments_result = $conn->query($comments_sql);
?>



<!-- Blog Content -->
<h2><?= htmlspecialchars($blog['title']) ?></h2>
<p><?= nl2br(htmlspecialchars($blog['content'])) ?></p>

<hr>

<!-- Show Message -->
<?= $message ?>

<!-- Comment Form -->
<form method="POST">
    <div class="bor19 m-b-20">
        <textarea class="stext-111 cl2 plh3 size-124 p-lr-18 p-tb-15"
                  name="comment"
                  placeholder="Comment..." required></textarea>
    </div>

    <div class="bor19 size-218 m-b-20">
        <input class="stext-111 cl2 plh3 size-116 p-lr-18"
               type="text" name="name" placeholder="Name *" required>
    </div>

    <div class="bor19 size-218 m-b-20">
        <input class="stext-111 cl2 plh3 size-116 p-lr-18"
               type="email" name="email" placeholder="Email *" required>
    </div>

    <button class="flex-c-m stext-101 cl0 size-125 bg3 bor2 hov-btn3 p-lr-15 trans-04">
        Post Comment
    </button>
</form>

<hr>



</body>
</html>

                    </div>

                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4 col-lg-3 p-b-80">
                <div class="side-menu">
                    <!-- Search -->
                    <div class="bor17 of-hidden pos-relative">
                        <input class="stext-103 cl2 plh4 size-116 p-l-28 p-r-55" type="text" name="search" placeholder="Search">
                        <button class="flex-c-m size-122 ab-t-r fs-18 cl4 hov-cl1 trans-04">
                            <i class="zmdi zmdi-search"></i>
                        </button>
                    </div>

                    <!-- Categories -->
                    <div class="p-t-55">
                        <h4 class="mtext-112 cl2 p-b-33">Categories</h4>
                        <ul>
                            <?php
                            $categories = $conn->query("SELECT DISTINCT category FROM blogs");
                            if ($categories->num_rows > 0) {
                                while ($cat = $categories->fetch_assoc()) {
                                    echo '<li class="bor18"><a href="blog.php?category=' .
                                        urlencode($cat['category']) . '" class="dis-block stext-115 cl6 hov-cl1 trans-04 p-tb-8 p-lr-4">' .
                                        htmlspecialchars($cat['category']) . '</a></li>';
                                }
                            } else {
                                echo '<li class="bor18"><a href="#" class="dis-block stext-115 cl6 p-tb-8 p-lr-4">No categories</a></li>';
                            }
                            ?>
                        </ul>
                    </div>

                    <!-- Recent Blogs -->
                    <div class="p-t-65">
                        <h4 class="mtext-112 cl2 p-b-33">Recent Blogs</h4>
                        <ul>
                            <?php
                            $recent = $conn->query("SELECT id,title FROM blogs WHERE id != $id ORDER BY created_at DESC LIMIT 5");
                            while ($r = $recent->fetch_assoc()) {
                                echo '<li class="p-b-7"><a href="blog-detail.php?id=' . $r['id'] . '" class="stext-115 cl6 hov-cl1 trans-04">'
                                    . htmlspecialchars($r['title']) . '</a></li>';
                            }
                            ?>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>





  <?php include "footer.php"; ?>	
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

</body>
</html>