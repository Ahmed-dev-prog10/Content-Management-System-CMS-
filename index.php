<?php

include "admin/func/db.php";

/* Fetch Categories */
$sel_cat = $conn->query("SELECT id,slug, name, image FROM categories ORDER BY id DESC LIMIT 6 ");

/* Fetch Posts */
$sel_post = $conn->query("
    SELECT posts.*, categories.name AS cat_name 
    FROM posts
    LEFT JOIN categories ON posts.category_id = categories.id
    ORDER BY posts.id DESC
    LIMIT 6
");

?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>BlogHup</title>

  <!-- Bootstrap -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <!-- Font Awesome (or your icon font file) -->
  <link rel="stylesheet" href="css/icon.font.css">
  <!-- Main CSS -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  
<?php
include "inc/nav.php";
?>

<!-- Hero Section -->
<section class="hero d-flex align-items-center" id="home">
  <div class="container">
    <div class="row align-items-center gy-4">
      <!-- Left: title + subtitle -->
      <div class="col-lg-8">
        <h1 class="hero-title">Welcome to the Knowledge Hub</h1>
        <p class="hero-desc">A platform for well-researched articles on technology, health, business and more. Stay curious — stay updated.</p>
      </div>

      <!-- Right: search -->
      <div class="col-lg-4">
        <div class="search-wrapper">
          <div class="input-group">
            <input type="text" id="searchInput" class="form-control" placeholder="Search for a category...">

            <button id="searchBtn" class="btn btn-icon" aria-label="Search">
              <i class="fas fa-search"></i>
            </button>
          </div>
            <div id="searchResult" class="search-result-box"></div>

          <div class="hero-links mt-3 d-flex flex-wrap gap-2">
     
    <?php
$hero_cats = $conn->query("SELECT id, name FROM categories ORDER BY id DESC");
?>
<div class="hero-links mt-3 d-flex flex-wrap gap-2">

    <?php while($cat = $hero_cats->fetch_assoc()): ?>   
        <a href="categories.php?id=<?= $cat['id'] ?>"
           class="section-link btn-link">
           <?= $cat['name'] ?>
        </a>
    <?php endwhile; ?>
</div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Explore Categories -->
<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-center align-items-center mb-4">
      <h2 class="section-title">Explore Blogs</h2>
      <!-- Quick Action button -->
     </div>

   <div class="row g-4">

<?php 
$sel_cat->data_seek(0); // reset pointer
while($cat = $sel_cat->fetch_assoc()): 
?>
  <div class="col-md-4 category-card " data-name="<?= strtolower($cat['name']) ?>">
  <div class="custom-card fixed-card">

 <div class="img-wrap" >
      <img 
        src="admin/uploads/category/<?= $cat['image'] ?: 'noimage.jpg' ?>" 
        class="card-img-top" 
        alt="<?= $cat['name'] ?>"
      >
    </div>
    <h5><?= $cat['name'] ?></h5>
    <p>Explore all articles in <?= $cat['name'] ?>.</p>

    <a href="pages/page.php?slug=<?= $cat['slug'] ?>" class="btn btn-sm btn-main">
      Visit Blog
    </a>

  </div>
</div>


<?php endwhile; ?>

</div>


     
  </div>
</section>

<!-- About -->
<section class="about d-flex align-items-center" id="about">
  <div class="container">
    <div class="row gy-4 align-items-center">
      
      <!-- LEFT -->
      <div class="col-lg-6">
        <h2 class="section-title mb-3">Who We Are</h2>
        <p class="lead">
          We are a knowledge-driven blog that delivers reliable articles 
          across technology, business, lifestyle, science, health and more.
          Every article is reviewed to ensure clarity, credibility and value.
        </p>

        <ul class="about-list">
          <li>📌 Verified & well-researched articles</li>
          <li>📌 Weekly industry insights</li>
          <li>📌 Expert guidance & community contributions</li>
          <li>📌 No clickbait – just useful knowledge</li>
        </ul>

        <div class="mt-4">
          <a href="#" class="btn btn-main btn-sm">Become a Contributor</a>
          <a href="#" class="btn btn-outline btn-sm ms-2">Newsletter Signup</a>
        </div>
      </div>

      <!-- RIGHT -->
      <div class="col-lg-6">
        <div class="about-cards">
          
          <div class="mini-card">
            <h5>🎯 Our Mission</h5>
            <p>To make verified knowledge accessible to everyone in a simple and modern way.</p>
          </div>

          <div class="mini-card">
            <h5>🚀 Our Vision</h5>
            <p>A global platform where curiosity meets trusted, helpful information.</p>
          </div>

          <div class="mini-card">
            <h5>🧠 Why We Stand Out</h5>
            <p>Every article is curated, reviewed, and optimized for user value.</p>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- Latest Articles -->
<section class="latest-section">
  <div class="container h-100 d-flex flex-column">

    <h2 class="section-title text-center mb-4">Latest Articles</h2>

    <div class="row g-2 flex-grow-1 align-content-start">

      <?php while($post = $sel_post->fetch_assoc()): 
         ?>

      <div class="col-md-6 col-lg-4 post-col mb-4  "  >
  <div class="post-card">

    <div class="post-thumb">
      <img src="admin/uploads/images/<?= $post['image'] ?: 'noimage.jpg' ?>">
    </div>

    <span class="post-cat text-center"><?= $post['cat_name'] ?></span>

    <h4 class="post-title"><?= $post['title'] ?></h4>

    <div class="post-excerpt">
      <?= mb_strimwidth(strip_tags($post['short_desc']), 0, 180, "...") ?>
    </div>

 <a href="pages/read.php?slug=<?= $post['slug'] ?>" class="btn btn-sm btn-main">      Read More
    </a>

  </div>
</div>


      <?php endwhile; ?>

    </div>

  </div>
</section>


<!-- Contact -->
<section class="contact d-flex align-items-center" id="contact">
  <div class="container">
    <div class="row gy-5 align-items-center">

      <!-- LEFT: FORM -->
      <div class="col-lg-6">
        <h2 class="section-title mb-3">Get in Touch</h2>
        <p class="lead mb-4">
          Have a question or collaboration idea? Send us a message — we usually reply within 24 hours.
        </p>

        <form id="contactForm" class="contact-form p-4 shadow-sm rounded">
          <div class="mb-3 input-group">
            <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
            <input id="name" class="form-control" type="text" placeholder="Your name" required>
          </div>

          <div class="mb-3 input-group">
            <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
            <input id="email" class="form-control" type="email" placeholder="Your email" required>
          </div>

          <div class="mb-3 input-group">
            <span class="input-group-text bg-light"><i class="fas fa-comment"></i></span>
            <textarea id="message" class="form-control" rows="5" placeholder="Your message" required></textarea>
          </div>

          <button type="submit" class="btn btn-main w-100 mt-2">
            <i class="fas fa-paper-plane me-2"></i>Send Message
          </button>
        </form>
      </div>

      <!-- RIGHT: CONTACT INFO -->
      <div class="col-lg-6">
        <div class="contact-info p-4 shadow-sm rounded">
          <h4 class="mb-3">Other Ways to Reach Us</h4>

          <p class="d-flex align-items-center mb-2">
            <i class="fas fa-envelope contact-icon me-2"></i>
            hello@myblog.com
          </p>

          <p class="d-flex align-items-center mb-2">
            <i class="fab fa-whatsapp contact-icon me-2"></i>
            +20 100 000 0000
          </p>

          <p class="d-flex align-items-center">
            <i class="fas fa-share-alt contact-icon me-2"></i>
            Follow us:
            <a href="#" class="ms-2">Twitter</a> ·
            <a href="#" class="ms-1">Instagram</a>
          </p>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- Footer -->
<?php include "inc/footer.php" ?>


<!-- Bootstrap -->
<script src="js/bootstrap.bundle.min.js"></script>
<!-- Main JS -->
<script src="js/main.js"></script>
</body>
</html>
