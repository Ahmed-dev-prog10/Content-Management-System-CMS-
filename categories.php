<?php
include "admin/func/db.php";
$cats = $conn->query("SELECT * FROM categories ORDER BY id DESC");
$sel_cat = $conn->query("SELECT * FROM categories ");

?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>All Blogs</title>

  <!-- Bootstrap -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <!-- Font Awesome (or your icon pack) -->
  <link rel="stylesheet" href="css/icon.font.css">
  <!-- Category CSS -->
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/category.css">
</head>
<body>

<!-- NAV (reuse your navbar) -->
  <?php
    include "inc/nav.php";
  ?>

<!-- COVER -->
 <?php
// اتأكد إن مسار الاتصال صحيح عندك
include 'admin/func/db.php';

// جلب عدد الكاتجوري
$res = $conn->query("SELECT COUNT(*) AS total FROM categories");
$cats_count = ($res && $res->num_rows) ? $res->fetch_assoc()['total'] : 0;

 // جلب عدد البوستس
 
 // صورة الهيرو (لو عايز تخليها ثابتة غيّر المسار)
$hero_img = 'images/cat.jpg';
?>

<section class="allcats-hero">
  <div class="container">
    <div class="row align-items-center hero-row">
      <!-- left: content -->
      <div class="col-lg-7 col-md-7 col-12 hero-content-col">
        <h1 class="hero-title">Explore All Categories</h1>
        <p class="hero-paragraph">
          Browse curated topics across technology, health, business, lifestyle and more.
          Pick a category to find focused articles, guides and the latest updates.
        </p>
        <div class="hero-meta d-flex align-items-center gap-3">
          <span class="badge count-badge"><?= (int)$cats_count ?> Categories</span>

<div class="search-bar position-relative mb-3" style="max-width:350px;">
  
  <div class="input-group">
            <input type="text" id="searchInput" class="form-control" placeholder="Search for a category...">

            <button id="searchBtn" class="btn btn-icon" aria-label="Search">
              <i class="fas fa-search"></i>
            </button>
          </div>

  <!-- الاقتراحات -->
            <div id="searchResult" class="search-result-box"></div>

 
</div>


        </div>

      </div>
             <!--right: image -->
      <div class="col-lg-4 col-md-4 col-12 hero-img-col">
        <div class="hero-image-wrap">
          <img src="<?= $hero_img ?>" alt="All categories cover">
        </div>
      </div>

    </div>
  </div>
</section>
 
<!-- MAIN CONTENT -->
<section class="all-categories-cards container py-4">
  <div class="row g-4 ">

    <!-- CATEGORY CARD (Repeat dynamic from DB) -->
 <?php
 $get_cats = $conn->query("SELECT * FROM categories");
foreach($get_cats as $cat){

     $cat_id = $cat['id'];?>

<div class="col-md-6 col-lg-4  category-card " data-name="<?= strtolower($cat['name']) ?>">
      <article class="cat-card " >
        <div class="cat-thumb">
          <img src="admin/uploads/category/<?= $cat['image'] ?>" alt="Technology">
        </div>
 
        <div class="cat-body ">
          <h4 class="cat-title"><?= $cat['name'] ?></h4>
          <p class="cat-desc"><?= $cat['description'] ?></p>

          <div class="d-flex justify-content-between align-items-center mt-2">
            <span class="cat-count"><?php
            $get_count = $conn->query("SELECT COUNT(*) AS c FROM posts WHERE category_id = $cat_id");
             $count_row = $get_count->fetch_assoc();
                
$total_posts = $count_row['c'];
echo $total_posts;

              ?> Articles</span>
<a href="pages/page.php?slug=<?= $cat['slug'] ?>" class="btn btn-sm btn-main">Go to articals</a>
          </div>
        </div>
      </article>
    </div>

<?php
}

?>
   <!-- Duplicate dynamically -->
  </div>
</section>

<!-- FOOTER (reuse your footer or this one) -->
<?php
    include "inc/footer.php";
  ?>

<!-- SCRIPTS -->
<script src="js/bootstrap.bundle.min.js"></script>
<!-- <script src="js/category.js"></script> -->
<script src="js/main.js"></script>
 
</body>
</html>
