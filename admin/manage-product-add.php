<?php
$basePath = '../';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$db = getDB();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['product_name'] ?? '');
    $eras = $_POST['eras'] ?? '';
    $movie = trim($_POST['movie'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $category = $_POST['category'] ?? '';
    $price = (float)($_POST['price'] ?? 0);
    $image = trim($_POST['image'] ?? 'image/productImage/placeholder.svg');
    $description = trim($_POST['description'] ?? '');
    $washing = trim($_POST['washing_instruction'] ?? '');
    $sizeGuide = trim($_POST['size_guide'] ?? '');
    $sizes = array_filter(array_map('trim', explode(',', $_POST['sizes'] ?? '')));
    $stock = (int)($_POST['stock'] ?? 0);

    if ($name === '' || $price <= 0) {
        $error = 'Product name and valid price are required.';
    } else {
        $stmt = $db->prepare('
            INSERT INTO products (product_name, eras, movie, brand, category, price, image, description, washing_instruction, size_guide)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([$name, $eras, $movie, $brand, $category, $price, $image, $description, $washing, $sizeGuide]);
        $productId = (int)$db->lastInsertId();

        if (!empty($sizes)) {
            $stmt = $db->prepare('INSERT INTO product_size (product_id, size, stock) VALUES (?, ?, ?)');
            foreach ($sizes as $sz) {
                $stmt->execute([$productId, $sz, $stock]);
            }
        } else {
            $stmt = $db->prepare('INSERT INTO product_size (product_id, size, stock) VALUES (?, "Standard", ?)');
            $stmt->execute([$productId, $stock]);
        }
        redirect('manage-product.php');
    }
}

$pageTitle = 'Add Product';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="form-card" style="max-width:640px">
        <h1 class="page-title">Add New Product</h1>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label for="product_name">Product Name *</label>
                    <input type="text" id="product_name" name="product_name" required>
                </div>
                <div class="form-group">
                    <label for="brand">Brand</label>
                    <input type="text" id="brand" name="brand">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="eras">Era (Cinema)</label>
                    <select id="eras" name="eras" required>
                        <option value="GCS">GCS</option>
                        <option value="TGV">TGV</option>
                        <option value="Dadi Cinema">Dadi Cinema</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" required>
                        <option value="Top">Top</option>
                        <option value="Bottom">Bottom (Ticket)</option>
                        <option value="Accessories">Accessories</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="movie">Movie</label>
                    <input type="text" id="movie" name="movie" placeholder="e.g. Ultraman Rising">
                </div>
                <div class="form-group">
                    <label for="price">Price (RM) *</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required>
                </div>
            </div>
            <div class="form-group">
                <label for="image">Image Path</label>
                <input type="text" id="image" name="image" value="image/productImage/placeholder.svg">
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"></textarea>
            </div>
            <div class="form-group">
                <label for="washing_instruction">Washing Instruction</label>
                <textarea id="washing_instruction" name="washing_instruction"></textarea>
            </div>
            <div class="form-group">
                <label for="size_guide">Size Guide</label>
                <textarea id="size_guide" name="size_guide"></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="sizes">Sizes (comma-separated)</label>
                    <input type="text" id="sizes" name="sizes" placeholder="S, M, L, XL">
                </div>
                <div class="form-group">
                    <label for="stock">Stock per Size</label>
                    <input type="number" id="stock" name="stock" value="20" min="0">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Add Product</button>
            <a href="manage-product.php" class="btn btn-outline" style="margin-left:.5rem">Cancel</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
