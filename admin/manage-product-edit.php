<?php
$basePath = '../';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
$stmt = $db->prepare('SELECT * FROM products WHERE product_id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) redirect('manage-product.php');

$stmt = $db->prepare('SELECT * FROM product_size WHERE product_id = ?');
$stmt->execute([$id]);
$sizes = $stmt->fetchAll();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['product_name'] ?? '');
    $eras = $_POST['eras'] ?? '';
    $movie = trim($_POST['movie'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $category = $_POST['category'] ?? '';
    $price = (float)($_POST['price'] ?? 0);
    $image = trim($_POST['image'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $washing = trim($_POST['washing_instruction'] ?? '');
    $sizeGuide = trim($_POST['size_guide'] ?? '');

    if ($name === '' || $price <= 0) {
        $error = 'Product name and valid price are required.';
    } else {
        $stmt = $db->prepare('
            UPDATE products SET product_name=?, eras=?, movie=?, brand=?, category=?, price=?, image=?, description=?, washing_instruction=?, size_guide=?
            WHERE product_id=?
        ');
        $stmt->execute([$name, $eras, $movie, $brand, $category, $price, $image, $description, $washing, $sizeGuide, $id]);

        if (isset($_POST['size_stock']) && is_array($_POST['size_stock'])) {
            $stmt = $db->prepare('UPDATE product_size SET stock = ? WHERE size_id = ? AND product_id = ?');
            foreach ($_POST['size_stock'] as $sizeId => $stock) {
                $stmt->execute([(int)$stock, (int)$sizeId, $id]);
            }
        }
        redirect('manage-product.php');
    }
}

$pageTitle = 'Edit Product';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="form-card" style="max-width:640px">
        <h1 class="page-title">Edit Product #<?= $id ?></h1>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label for="product_name">Product Name *</label>
                    <input type="text" id="product_name" name="product_name" required value="<?= e($product['product_name']) ?>">
                </div>
                <div class="form-group">
                    <label for="brand">Brand</label>
                    <input type="text" id="brand" name="brand" value="<?= e($product['brand'] ?? '') ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="eras">Era</label>
                    <select id="eras" name="eras">
                        <?php foreach (['GCS', 'TGV', 'Dadi Cinema'] as $e): ?>
                        <option value="<?= $e ?>" <?= $product['eras'] === $e ? 'selected' : '' ?>><?= $e ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category">
                        <?php foreach (['Top', 'Bottom', 'Accessories'] as $c): ?>
                        <option value="<?= $c ?>" <?= $product['category'] === $c ? 'selected' : '' ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="movie">Movie</label>
                    <input type="text" id="movie" name="movie" value="<?= e($product['movie']) ?>">
                </div>
                <div class="form-group">
                    <label for="price">Price (RM)</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required value="<?= $product['price'] ?>">
                </div>
            </div>
            <div class="form-group">
                <label for="image">Image Path</label>
                <input type="text" id="image" name="image" value="<?= e($product['image']) ?>">
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?= e($product['description'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label for="washing_instruction">Washing Instruction</label>
                <textarea id="washing_instruction" name="washing_instruction"><?= e($product['washing_instruction'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label for="size_guide">Size Guide</label>
                <textarea id="size_guide" name="size_guide"><?= e($product['size_guide'] ?? '') ?></textarea>
            </div>

            <?php if (!empty($sizes)): ?>
            <h3 style="margin:1rem 0 .5rem">Size &amp; Stock</h3>
            <?php foreach ($sizes as $s): ?>
            <div class="form-row">
                <div class="form-group">
                    <label>Size: <?= e($s['size']) ?></label>
                    <input type="number" name="size_stock[<?= $s['size_id'] ?>]" value="<?= $s['stock'] ?>" min="0">
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary">Save</button>
            <a href="manage-product.php" class="btn btn-outline" style="margin-left:.5rem">Cancel</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
