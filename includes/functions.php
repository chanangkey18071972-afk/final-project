<?php
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function formatPrice(float $price): string {
    return 'RM ' . number_format($price, 2);
}

function getProductStock(PDO $db, int $productId): int {
    $stmt = $db->prepare('SELECT COALESCE(SUM(stock), 0) AS total FROM product_size WHERE product_id = ?');
    $stmt->execute([$productId]);
    return (int) $stmt->fetch()['total'];
}

function getProductRating(PDO $db, int $productId): array {
    $stmt = $db->prepare("
        SELECT rating, COUNT(*) AS cnt FROM reviews 
        WHERE product_id = ? GROUP BY rating
    ");
    $stmt->execute([$productId]);
    $counts = ['bad' => 0, 'medium' => 0, 'good' => 0];
    foreach ($stmt->fetchAll() as $row) {
        $counts[$row['rating']] = (int) $row['cnt'];
    }
    $total = array_sum($counts);
    return ['counts' => $counts, 'total' => $total];
}

function ratingLabel(string $rating): string {
    return match ($rating) {
        'good' => 'Good',
        'medium' => 'Medium',
        'bad' => 'Bad',
        default => ucfirst($rating),
    };
}

function ratingEmoji(string $rating): string {
    return match ($rating) {
        'good' => '&#128515;',
        'medium' => '&#128528;',
        'bad' => '&#128544;',
        default => '&#128528;',
    };
}

function statusBadgeClass(string $status): string {
    return match ($status) {
        'Pending' => 'badge-pending',
        'Processing' => 'badge-processing',
        'Shipped' => 'badge-shipped',
        'Completed' => 'badge-completed',
        default => 'badge-pending',
    };
}
