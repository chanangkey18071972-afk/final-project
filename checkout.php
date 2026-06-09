<?php
require_once 'includes/auth.php';
requireLogin();
$db = getDB();
$user = getCurrentUser($db);

$productId = (int)($_POST['product_id'] ?? $_GET['product_id'] ?? 0);
$sizeId = (int)($_POST['size_id'] ?? $_GET['size_id'] ?? 0);
$quantity = max(1, (int)($_POST['quantity'] ?? $_GET['quantity'] ?? 1));

if ($productId <= 0) redirect('index.php');

$stmt = $db->prepare('SELECT * FROM products WHERE product_id = ?');
$stmt->execute([$productId]);
$product = $stmt->fetch();
if (!$product) redirect('index.php');

$stmt = $db->prepare('SELECT * FROM product_size WHERE size_id = ? AND product_id = ?');
$stmt->execute([$sizeId, $productId]);
$size = $stmt->fetch();
if (!$size || $size['stock'] < $quantity) {
    $_SESSION['checkout_error'] = 'Invalid size or insufficient stock.';
    redirect('product.php?id=' . $productId);
}

$subtotal = (float)$product['price'] * $quantity;
$shipping = 10.00;
$total = $subtotal + $shipping;

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $phone = trim($_POST['contact_phone'] ?? '');
    $address = trim($_POST['delivery_address'] ?? '');
    $payment = $_POST['payment_method'] ?? 'Online Banking';

    if ($phone === '') {
        $error = 'Contact phone is required.';
    } else {
        $db->beginTransaction();
        try {
            $stmt = $db->prepare('
                INSERT INTO orders (user_id, total_price, contact_phone, delivery_address, payment_method, status)
                VALUES (?, ?, ?, ?, ?, "Pending")
            ');
            $stmt->execute([$user['user_id'], $total, $phone, $address, $payment]);
            $orderId = (int)$db->lastInsertId();

            $stmt = $db->prepare('
                INSERT INTO order_product (order_id, product_id, size_id, quantity, unit_price)
                VALUES (?, ?, ?, ?, ?)
            ');
            $stmt->execute([$orderId, $productId, $sizeId, $quantity, $product['price']]);

            $stmt = $db->prepare('UPDATE product_size SET stock = stock - ? WHERE size_id = ?');
            $stmt->execute([$quantity, $sizeId]);

            $db->commit();
            redirect('profile.php?ordered=1');
        } catch (Exception $e) {
            $db->rollBack();
            $error = 'Order failed. Please try again.';
        }
    }
}

$pageTitle = 'Checkout';
require_once 'includes/header.php';
?>

<div class="container">
    <h1 class="page-title">Checkout</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

    <form method="POST">
        <input type="hidden" name="product_id" value="<?= $productId ?>">
        <input type="hidden" name="size_id" value="<?= $sizeId ?>">
        <input type="hidden" name="quantity" value="<?= $quantity ?>">
        <input type="hidden" name="place_order" value="1">

        <div class="checkout-grid">
            <div>
                <div class="checkout-card">
                    <h2>Order Summary</h2>
                    <div class="order-item">
                        <img src="<?= e($product['image']) ?>" alt="" onerror="this.src='image/productImage/placeholder.svg'">
                        <div>
                            <strong><?= e($product['product_name']) ?></strong><br>
                            Brand: <?= e($product['brand'] ?? 'N/A') ?><br>
                            Size: <?= e($size['size']) ?> &bull; Qty: <?= $quantity ?><br>
                            <?= formatPrice((float)$product['price']) ?> each
                        </div>
                        <div><strong><?= formatPrice($subtotal) ?></strong></div>
                    </div>
                    <div class="info-row"><span>Subtotal</span><span><?= formatPrice($subtotal) ?></span></div>
                    <div class="info-row"><span>Shipping Fee</span><span><?= formatPrice($shipping) ?></span></div>
                    <div class="order-total">Total: <?= formatPrice($total) ?></div>
                </div>

                <div class="checkout-card">
                    <h2>Contact &amp; Delivery</h2>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="<?= e($user['email']) ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="delivery_address">Delivery Address</label>
                        <input type="text" id="delivery_address" name="delivery_address" value="<?= e($user['address'] ?? '') ?>" placeholder="Enter delivery address">
                    </div>
                    <div class="form-group">
                        <label for="contact_phone">Contact Phone *</label>
                        <input type="tel" id="contact_phone" name="contact_phone" required value="<?= e($user['phone'] ?? '') ?>" placeholder="e.g. 012-3456789">
                    </div>
                </div>
            </div>

            <div>
                <div class="checkout-card">
                    <h2>Payment Method</h2>
                    <div class="form-group">
                        <label><input type="radio" name="payment_method" value="Online Banking" checked> Online Banking</label>
                    </div>
                    <div class="form-group">
                        <label><input type="radio" name="payment_method" value="Touch n Go"> Touch 'n Go</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block" style="margin-top:1rem">Place Order</button>
                    <a href="product.php?id=<?= $productId ?>" class="btn btn-outline btn-block" style="margin-top:.5rem">Back to Product</a>
                </div>
            </div>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
