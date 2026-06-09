<?php
require_once 'includes/auth.php';
$db = getDB();

$era = $_GET['era'] ?? '';
$category = $_GET['category'] ?? '';

$sql = 'SELECT p.* FROM products p WHERE 1=1';
$params = [];

if ($era !== '' && in_array($era, ['GCS', 'TGV', 'Dadi Cinema'])) {
    $sql .= ' AND p.eras = ?';
    $params[] = $era;
}
if ($category !== '' && in_array($category, ['Top', 'Bottom', 'Accessories', 'Ticket'])) {
    $sql .= ' AND p.category = ?';
    $params[] = $category;
}
$sql .= ' ORDER BY p.eras, p.category, p.product_name';

$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$pageTitle = 'Shop - Ultraman Cinema Store';
require_once 'includes/header.php';
?>

<div class="container">
    <h1 class="page-title">Ultraman Cinema Collection</h1>
    <p style="color:var(--muted);margin-bottom:1.5rem">GCS &bull; TGV &bull; Dadi Cinema — merchandise &amp; movie tickets</p>

    <div class="filter-bar">
        <strong>Era:</strong>
        <a href="index.php" class="<?= $era === '' ? 'active' : '' ?>">All</a>
        <a href="?era=GCS" class="<?= $era === 'GCS' ? 'active' : '' ?>">GCS</a>
        <a href="?era=TGV" class="<?= $era === 'TGV' ? 'active' : '' ?>">TGV</a>
        <a href="?era=Dadi Cinema" class="<?= $era === 'Dadi Cinema' ? 'active' : '' ?>">Dadi Cinema</a>
    </div>
    <div class="filter-bar">
        <strong>Category:</strong>
        <a href="index.php<?= $era ? '?era=' . urlencode($era) : '' ?>" class="<?= $category === '' ? 'active' : '' ?>">All</a>
        <a href="?<?= http_build_query(array_filter(['era' => $era ?: null, 'category' => 'Top'])) ?>" class="<?= $category === 'Top' ? 'active' : '' ?>">Top</a>
        <a href="?<?= http_build_query(array_filter(['era' => $era ?: null, 'category' => 'Bottom'])) ?>" class="<?= $category === 'Bottom' ? 'active' : '' ?>">Bottom (Tickets)</a>
        <a href="?<?= http_build_query(array_filter(['era' => $era ?: null, 'category' => 'Accessories'])) ?>" class="<?= $category === 'Accessories' ? 'active' : '' ?>">Accessories</a>
    </div>

    <?php if (empty($products)): ?>
        <div class="alert alert-info">No products found.</div>
    <?php else: ?>
    <div class="product-grid">
        <?php foreach ($products as $p):
            $rating = getProductRating($db, $p['product_id']);
            $stock = getProductStock($db, $p['product_id']);
        ?>
        <a href="product.php?id=<?= $p['product_id'] ?>" class="product-card" style="text-decoration:none;color:inherit">
            <img src="<?= e($p['image']) ?>" alt="<?= e($p['product_name']) ?>" onerror="this.src='image/productImage/placeholder.svg'">
            <div class="product-card-body">
                <h3><?= e($p['product_name']) ?></h3>
                <div class="meta"><?= e($p['eras']) ?> &bull; <?= e($p['movie']) ?> &bull; <?= e($p['category']) ?></div>
                <div class="price"><?= formatPrice((float)$p['price']) ?></div>
                <div class="rating-summary">
                    <?php if ($rating['total'] > 0): ?>
                        <?= ratingEmoji('good') ?> <?= $rating['counts']['good'] ?>
                        <?= ratingEmoji('medium') ?> <?= $rating['counts']['medium'] ?>
                        <?= ratingEmoji('bad') ?> <?= $rating['counts']['bad'] ?>
                        (<?= $rating['total'] ?> reviews)
                    <?php else: ?>
                        No reviews yet
                    <?php endif; ?>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
