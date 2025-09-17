<?php
/*
هبدا جلسة session عادي بعدهابدي اتاكد ان كانت فاضية يضيف جواتها الامثلة هاي عشان يظهر لuser كيف النمط
*/
session_start();
if (empty($_SESSION['products'])) {
    $_SESSION['products'] = [
        [
            'id' => 1,
            'name' => 'Mobile Phone',
            'description' => '128GB, Midnight Black',
            'price' => 799.99,
            'category' => 'Electronics'
        ],
        [
            'id' => 2,
            'name' => 'T-Shirt',
            'description' => 'Cotton t-shirt, medium size',
            'price' => 19.99,
            'category' => 'Clothing'
        ]
    ];
}
$products = $_SESSION['products'];
$categories = ['Electronics', 'Clothing', 'Books', 'Home', 'Other'];
$errors = [];
$submittedData = ['name' => '', 'description' => '', 'price' => '', 'category' => ''];
/*
هان بس بدي من السيرفر اخد البيانات الي اجتني من الفورم واخزنها واخزنها بدون مسافات
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price_raw = trim($_POST['price']);
    $category = trim($_POST['category']);

  //هان خزنت البيانات 
    $submittedData = [
        'name' => $name,
        'description' => $description,
        'price' => $price_raw,
        'category' => $category
    ];
    // جزئية التحقق من البيانات 
    //هان بدي اتاكد ما في اشي فاضي +الاسم لازم يكزن اكبر من 2
    if ($name === '' || strlen($name) < 2) {
    $errors['name'] = 'Name is required (at least 2 characters).';
    }
    if ($description === '') {
        $errors['description'] = 'Description is required.';
    }
    if ($price_raw === '' || !is_numeric($price_raw) || $price_raw <= 0) {
        $errors['price'] = 'Price must be a valid positive number.';
    }
    if ($category === '' || !in_array($category, $categories)) {
        $errors['category'] = 'Please select a valid category.';
    }
// مصفوفة الاخطاء
/*
اول اشي لو ما في خطا راح يدخل ع جملةIF
راح يضيف منيج جديد راح يعطيه id عشوائي بس ما راح يتكرر وباقي الاسم والسعر النوع والوصف 
*/
    if (empty($errors)) {
    $products[] = [
        'id' => uniqid(),
        'name' => $name,
        'description' => $description,
        'price' => round((float)$price_raw, 2),
        'category' => $category
    ];
    // يخزن البيانات ويحدث الجلسة عشان يستقبل منتج جديد
    //عند اضافة المنتج بشكل صحيح راح تظهر انو تمام الاضافة بنجاح
    $_SESSION['products'] = $products;
    $_SESSION['success'] = 'Product added successfully.';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
}
$successMessage = $_SESSION['success'] ?? null;
if ($successMessage) {
    unset($_SESSION['success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Product Inventory - PHP Assignment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body class="bg-light">
  <div class="container my-4">
    <h1 class="mb-4 text-center">Product Inventory</h1>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">There are errors in the form — please correct them below.</div>
    <?php endif; ?>

    <?php if ($successMessage): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($successMessage) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <div class="row">
      <!-- Products table -->
      <div class="col-lg-8 mb-4">
        <div class="card shadow-sm">
          <div class="card-header">
            Products List (<?= count($products) ?>)
          </div>
          <div class="card-body p-0">
            <table class="table table-striped table-bordered mb-0">
              <thead class="table-light">
                <tr>
                  <th style="width:60px;">#</th>
                  <th>Name</th>
                  <th>Description</th>
                  <th>Category</th>
                  <th class="text-end">Price (USD)</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($products as $p): ?>
                  <tr>
                    <td><?= htmlspecialchars($p['id']) ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= htmlspecialchars($p['description']) ?></td>
                    <td><?= htmlspecialchars($p['category']) ?></td>
                    <td class="text-end"><?= number_format($p['price'], 2) ?></td>
                  </tr>
                <?php endforeach; ?>
                <?php if (empty($products)): ?>
                  <tr><td colspan="5" class="text-center">No products yet.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Add product form -->
      <div class="col-lg-4 mb-4">
        <div class="card shadow-sm">
          <div class="card-header">Add New Product</div>
          <div class="card-body">
            <form method="post" novalidate>
              <input type="hidden" name="add_product" value="1">

              <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text"
                       name="name"
                       class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                       value="<?= htmlspecialchars($submittedData['name'] ?? '') ?>">
                <?php if (isset($errors['name'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($errors['name']) ?></div>
                <?php endif; ?>
              </div>

              <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" rows="3" class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= htmlspecialchars($submittedData['description'] ?? '') ?></textarea>
                <?php if (isset($errors['description'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($errors['description']) ?></div>
                <?php endif; ?>
              </div>

              <div class="mb-3">
                <label class="form-label">Price (USD)</label>
                <input type="number" step="0.01" min="0" name="price"
                       class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                       value="<?= htmlspecialchars($submittedData['price'] ?? '') ?>">
                <?php if (isset($errors['price'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($errors['price']) ?></div>
                <?php endif; ?>
              </div>

              <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select <?= isset($errors['category']) ? 'is-invalid' : '' ?>">
                  <option value="">-- Select Category --</option>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>" <?= (isset($submittedData['category']) && $submittedData['category'] === $cat) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($cat) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <?php if (isset($errors['category'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($errors['category']) ?></div>
                <?php endif; ?>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-primary">Add Product</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>