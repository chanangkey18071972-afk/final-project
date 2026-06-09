<?php
require_once 'includes/auth.php';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) redirect('index.php');

$stmt = $db->prepare('SELECT * FROM products WHERE product_id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) redirect('index.php');

$stmt = $db->prepare('SELECT * FROM product_size WHERE product_id = ? ORDER BY size');
$stmt->execute([$id]);
$sizes = $stmt->fetchAll();
$stock = getProductStock($db, $id);
$rating = getProductRating($db, $id);

$stmt = $db->prepare('
    SELECT r.*, u.username FROM reviews r 
    JOIN users u ON r.user_id = u.user_id 
    WHERE r.product_id = ? ORDER BY r.created_at DESC LIMIT 10
');
$stmt->execute([$id]);
$reviews = $stmt->fetchAll();

$filterRating = $_GET['rating'] ?? '';
if ($filterRating && in_array($filterRating, ['bad', 'medium', 'good'])) {
    $reviews = array_filter($reviews, fn($r) => $r['rating'] === $filterRating);
}

$stmt = $db->prepare('
    SELECT * FROM products 
    WHERE product_id != ? AND (eras = ? OR category = ?) 
    ORDER BY RAND() LIMIT 4
');
$stmt->execute([$id, $product['eras'], $product['category']]);
$related = $stmt->fetchAll();

$reviewError = '';
$reviewSuccess = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    requireLogin();
    $ratingVal = $_POST['rating'] ?? '';
    $comment = trim($_POST['comment'] ?? '');
    if (!in_array($ratingVal, ['bad', 'medium', 'good'])) {
        $reviewError = 'Please select a rating.';
    } else {
        $stmt = $db->prepare('INSERT INTO reviews (user_id, product_id, rating, comment) VALUES (?, ?, ?, ?)');
        $stmt->execute([$_SESSION['user_id'], $id, $ratingVal, $comment]);
        $reviewSuccess = 'Review submitted!';
        redirect('product.php?id=' . $id . '&reviewed=1');
    }
}

if (isset($_GET['reviewed'])) $reviewSuccess = 'Review submitted! Thank you.';

$pageTitle = $product['product_name'];
require_once 'includes/header.php';
?>

<div class="container">
    <div class="product-detail">
        <div>
            <img src="<?= e($product['image']) ?>" alt="<?= e($product['product_name']) ?>" onerror="this.src='image/productImage/placeholder.svg'">
        </div>
        <div class="product-info">
            <h1><?= e($product['product_name']) ?></h1>
            <div class="meta"><?= e($product['eras']) ?> &bull; <?= e($product['movie']) ?> &bull; <?= e($product['brand'] ?? 'N/A') ?></div>
            <div class="price-lg"><?= formatPrice((float)$product['price']) ?></div>
            <p><strong>Category:</strong> <?= e($product['category']) ?></p>
            <p><strong>Stock:</strong> <?= $stock ?> available</p>

            <div class="rating-summary" style="margin:1rem 0">
                <strong>Reviews:</strong>
                <?= ratingEmoji('good') ?> <?= $rating['counts']['good'] ?>
                <?= ratingEmoji('medium') ?> <?= $rating['counts']['medium'] ?>
                <?= ratingEmoji('bad') ?> <?= $rating['counts']['bad'] ?>
                (<?= $rating['total'] ?> total)
            </div>

            <?php if ($stock > 0): ?>
            <form method="POST" action="checkout.php" style="margin-top:1.5rem">
                <input type="hidden" name="product_id" value="<?= $id ?>">
                <div class="form-group">
                    <label for="size_id">Size</label>
                    <select name="size_id" id="size_id" required>
                        <?php foreach ($sizes as $s): ?>
                            <?php if ($s['stock'] > 0): ?>
                            <option value="<?= $s['size_id'] ?>"><?= e($s['size']) ?> (<?= $s['stock'] ?> in stock)</option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" max="10" required>
                </div>
                <button type="submit" class="btn btn-primary">Checkout</button>
            </form>
            <?php else: ?>
                <div class="alert alert-error">Out of stock</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="detail-tabs" style="margin-top:2.5rem">
        <h2>Details</h2>
        <div class="tab-content">
            <p><?= nl2br(e($product['description'] ?? 'No description available.')) ?></p>
            <h3 style="margin-top:1rem">GCS / TGV Info</h3>
            <p>Available at <strong><?= e($product['eras']) ?></strong> cinemas. Movie: <strong><?= e($product['movie']) ?></strong></p>
            <h3 style="margin-top:1rem">Washing Instructions</h3>
            <p><?= nl2br(e($product['washing_instruction'] ?? 'Refer to product label.')) ?></p>
            <h3 style="margin-top:1rem">Size Guide</h3>
            <p><?= nl2br(e($product['size_guide'] ?? 'See size options above.')) ?></p>
        </div>
    </div>

    <div style="margin-top:2rem">
        <h2>Reviews</h2>
        <div class="review-buttons">
            <a href="?id=<?= $id ?>" class="review-btn <?= $filterRating === '' ? 'active' : '' ?>">All</a>
            <a href="?id=<?= $id ?>&rating=good" class="review-btn <?= $filterRating === 'good' ? 'active' : '' ?>"><?= ratingEmoji('good') ?> Good</a>
            <a href="?id=<?= $id ?>&rating=medium" class="review-btn <?= $filterRating === 'medium' ? 'active' : '' ?>"><?= ratingEmoji('medium') ?> Medium</a>
            <a href="?id=<?= $id ?>&rating=bad" class="review-btn <?= $filterRating === 'bad' ? 'active' : '' ?>"><?= ratingEmoji('bad') ?> Bad</a>
        </div>

        <?php if ($reviewSuccess): ?><div class="alert alert-success"><?= e($reviewSuccess) ?></div><?php endif; ?>
        <?php if ($reviewError): ?><div class="alert alert-error"><?= e($reviewError) ?></div><?php endif; ?>

        <?php if (isLoggedIn()): ?>
        <div class="tab-content" style="margin-bottom:1rem">
            <form method="POST">
                <input type="hidden" name="submit_review" value="1">
                <div class="form-group">
                    <label>Your Rating</label>
                    <div class="review-buttons">
                        <label><input type="radio" name="rating" value="good" required> <?= ratingEmoji('good') ?> Good</label>
                        <label><input type="radio" name="rating" value="medium"> <?= ratingEmoji('medium') ?> Medium</label>
                        <label><input type="radio" name="rating" value="bad"> <?= ratingEmoji('bad') ?> Bad</label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="comment">Comment (optional)</label>
                    <textarea name="comment" id="comment" placeholder="Share your experience..."></textarea>
                </div>
                <button type="submit" class="btn btn-secondary">Submit Review</button>
            </form>
        </div>
        <?php else: ?>
            <p><a href="login-form.php">Login</a> to leave a review.</p>
        <?php endif; ?>

        <div class="tab-content review-list">
            <?php if (empty($reviews)): ?>
                <p>No reviews yet. Be the first!</p>
            <?php else: ?>
                <?php foreach ($reviews as $r): ?>
                <div class="review-item">
                    <strong><?= e($r['username']) ?></strong>
                    <?= ratingEmoji($r['rating']) ?> <?= ratingLabel($r['rating']) ?>
                    <span style="color:var(--muted);font-size:.85rem"><?= date('M j, Y', strtotime($r['created_at'])) ?></span>
                    <?php if ($r['comment']): ?><p><?= e($r['comment']) ?></p><?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($related)): ?>
    <div style="margin-top:3rem">
        <h2>You Might Also Like</h2>
        <div class="product-grid">
            <?php foreach ($related as $p): ?>
            <a href="product.php?id=<?= $p['product_id'] ?>" class="product-card" style="text-decoration:none;color:inherit">
                <img src="<?= e($p['image']) ?>" alt="<?= e($p['product_name']) ?>" onerror="this.src='image/productImage/placeholder.svg'">
                <div class="product-card-body">
                    <h3><?= e($p['product_name']) ?></h3>
                    <div class="price"><?= formatPrice((float)$p['price']) ?></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
