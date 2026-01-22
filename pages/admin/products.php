<?php
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';


// Handle form submissions for product management
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    if (isset($_POST['add_product'])) {
        $title = trim($_POST['title']);
        $price = (float)$_POST['price'];
        $description = $_POST['description'];
        $image = handle_upload($_FILES['image']);
        $category_raw = isset($_POST['category_id']) ? $_POST['category_id'] : '';
        $category_param = 0;
        if ($category_raw !== '' && is_numeric($category_raw)) {
            $cid = (int)$category_raw;
            $check = $conn->prepare("SELECT id FROM categories WHERE id = ?");
            $check->bind_param("i", $cid);
            $check->execute();
            $check->store_result();
            if ($check->num_rows > 0) { $category_param = $cid; }
            $check->close();
        }
        $stmt = $conn->prepare("INSERT INTO products (title, price, category_id, description, image) VALUES (?, ?, NULLIF(?, 0), ?, ?)");
        $stmt->bind_param("sdiss", $title, $price, $category_param, $description, $image);
        $stmt->execute();
    } elseif (isset($_POST['delete_product'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

// Fetch products and categories
$products_result = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id");
$products = $products_result->fetch_all(MYSQLI_ASSOC);
$categories_result = $conn->query("SELECT * FROM categories");
$categories = $categories_result->fetch_all(MYSQLI_ASSOC);

?>

<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Add New Product</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <form method="POST" enctype="multipart/form-data" class="form-horizontal form-label-left">
                    <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">
                    <input type="hidden" name="add_product" value="1">

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Title</label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="text" name="title" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Price</label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Category</label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select name="category_id" class="form-control">
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>"><?= e($category['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Description</label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Image</label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="file" name="image" class="form-control">
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="form-group">
                        <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                            <button type="submit" class="btn btn-success">Add Product</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Existing Products</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><img src="<?= e(image_url($product['image']) ?: '/public/admin_template/images/media.jpg') ?>" class="w-12 h-12 object-cover"></td>
                                <td><?= e($product['title']) ?></td>
                                <td>Rp<?= number_format($product['price'], 2, ',', '.') ?></td>
                                <td><?= e($product['category_name']) ?></td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('Are you sure?')">
                                        <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">
                                        <input type="hidden" name="delete_product" value="1">
                                        <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
