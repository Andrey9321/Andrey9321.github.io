<?php
/**
 * Публичная страница отзывов
 */

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/functions.php';

$stmt = $pdo->prepare('
    SELECT pr.id,
           pr.product_id,
           pr.author_name,
           pr.rating,
           pr.content,
           pr.created_at,
           p.name AS product_name,
           p.slug AS product_slug,
           CASE
               WHEN u.id IS NOT NULL THEN CONCAT(COALESCE(u.first_name, ""), " ", COALESCE(u.last_name, ""))
               ELSE pr.author_name
           END AS user_name
    FROM product_reviews pr
    LEFT JOIN products p ON p.id = pr.product_id
    LEFT JOIN users u ON u.id = pr.user_id
    ORDER BY pr.created_at DESC
');
$stmt->execute();
$reviews = $stmt->fetchAll();

$pageTitle = 'Отзывы покупателей — MedForma';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="product-reviews-section">
    <div class="product-reviews-container">
        <h1 class="reviews-title">Отзывы покупателей</h1>

        <div class="reviews-list">
            <?php if (empty($reviews)): ?>
                <p class="no-reviews">Пока нет отзывов.</p>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="review-item">
                        <div class="review-header">
                            <div class="review-author">
                                <strong><?= e(trim($review['user_name']) ?: $review['author_name']) ?></strong>
                                <span class="review-date"><?= date('d.m.Y', strtotime($review['created_at'])) ?></span>
                            </div>
                            <div class="review-rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?= $i <= (int)$review['rating'] ? 'active' : '' ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="review-content">
                            <?= nl2br(e($review['content'])) ?>
                        </div>
                        <?php if (!empty($review['product_name'])): ?>
                            <div style="margin-top:10px;">
                                <a href="product.php?<?= !empty($review['product_slug']) ? 'slug=' . e($review['product_slug']) : 'id=' . (int)$review['product_id'] ?>" style="color:#333152; font-weight:600; text-decoration:none;">
                                    Товар: <?= e($review['product_name']) ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
