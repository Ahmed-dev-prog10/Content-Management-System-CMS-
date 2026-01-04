 <?php
include "admin/func/db.php";
 
// جلب الكاتجوري
$cats = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>share article</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
 </head>
<body>
 
<div class="container py-4">

    <h3 class="fw-bold mb-4">Add New Post</h3>
<?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
    <div id="successMsg" class="alert alert-success alert-dismissible fade show" role="alert">
       ✅ Your post has been successfully submitted! Waiting for admin approval
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <script>
        // اخفاء الرسالة بعد 5 ثواني
        setTimeout(function() {
            var msg = document.getElementById('successMsg');
            if(msg) {
                // Bootstrap 5 طريقة لإغلاق الـ alert
                var bsAlert = bootstrap.Alert.getOrCreateInstance(msg);
                bsAlert.close();
            }
        }, 4000);
    </script>
<?php endif; ?>

    <form action="admin/user_post.php" 
      method="POST" 
      enctype="multipart/form-data" 
      class="row g-3">

    <!-- Title -->
    <div class="col-12">
        <label class="form-label fw-semibold">Post Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>
     <div class="col-12">
        <label class="form-label fw-se-mibold">short_des</label>
        <input type="text" name="short_desc" class="form-control" required>
    </div>
    <div class="col-12">
    <label class="form-label fw-semibold">Author Name</label>
    <input type="text" name="author" class="form-control" required>
</div>


    <!-- Category -->
    <div class="col-12">
        <label class="form-label fw-semibold">Category</label>
        <select name="category_id" class="form-control" required>
            <option value="">-- Select Category --</option>
            <?php while($row = $cats->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <!-- Image -->
    <div class="col-12">
        <label class="form-label fw-semibold">Post Image (optional)</label>
        <input type="file" name="image" class="form-control">
    </div>

    <!-- Content (text) -->
    <div class="col-12">
        <label class="form-label fw-semibold">Write Content (optional)</label>
        <textarea name="content_text" rows="6" class="form-control"
                  placeholder="Write your article here..."></textarea>
    </div>

    <!-- Content (file upload) -->
    <div class="col-12">
        <label class="form-label fw-semibold">
            Or Upload Content File (PDF / DOC / DOCX / TXT)
        </label>
        <input type="file" name="content_file" class="form-control">
    </div>

    <!-- Submit -->
    <div class="col-12">
        <button class="btn btn-primary" name="add_post">Save Post</button>
    </div>

</form>


</div>
<script src=" js/bootstrap.bundle.min.js"></script>

</body>
</html>
