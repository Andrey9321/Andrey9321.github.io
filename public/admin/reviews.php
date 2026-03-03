<?php
/**
 * Админ-панель - Управление отзывами
 */

require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$action = $_GET['action'] ?? 'list';
$reviewId = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_review'])) {
        $id = (int)$_POST['review_id'];
        $stmt = $pdo->prepare('DELETE FROM product_reviews WHERE id = ?');
        $stmt->execute([$id]);
        redirect('reviews.php?deleted=1');
    }
}

// Список отзывов
if ($action === 'list') {
    $page = max(1, (int)($_GET['page'] ?? 1));
    $perPage = 20;
    $offset = ($page - 1) * $perPage;
    
    $stmt = $pdo->prepare("
        SELECT pr.*, 
               p.name as product_name,
               p.slug as product_slug,
               (SELECT path FROM product_images WHERE product_id = p.id ORDER BY is_main DESC LIMIT 1) as product_image,
               CASE 
                   WHEN u.id IS NOT NULL THEN CONCAT(COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, ''))
                   ELSE pr.author_name
               END as user_name
        FROM product_reviews pr
        LEFT JOIN products p ON p.id = pr.product_id
        LEFT JOIN users u ON u.id = pr.user_id
        ORDER BY pr.created_at DESC
        LIMIT {$perPage} OFFSET {$offset}
    ");
    $stmt->execute();
    $reviews = $stmt->fetchAll();
    
    // Общее количество
    $countStmt = $pdo->query('SELECT COUNT(*) as count FROM product_reviews');
    $total = $countStmt->fetch()['count'];
    $totalPages = ceil($total / $perPage);
}

$pageTitle = 'Управление отзывами — Админ-панель';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-page">
    <div class="admin-container">
        <div class="admin-page-header">
            <div>
                <h1 class="admin-title">Управление отзывами</h1>
                <p class="admin-breadcrumb">
                    <a href="index.php">Главная</a> / <span>Отзывы</span>
                </p>
            </div>
        </div>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="admin-alert admin-alert-success">
                Отзыв удален
            </div>
        <?php endif; ?>

        <?php if ($action === 'list'): ?>
            <!-- Статистика -->
            <div class="admin-stats" style="margin-bottom: 30px;">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-comments"></i></div>
                    <div class="stat-info">
                        <div class="stat-value"><?= $total ?></div>
                        <div class="stat-label">Всего отзывов</div>
                    </div>
                </div>
            </div>

            <div class="admin-section-header" style="margin-bottom: 16px;">
                <h2 class="admin-section-title" style="margin: 0;">Список отзывов</h2>
                <a href="export_reviews.php" class="action-btn action-btn-excel"><i class="fas fa-file-excel"></i> Сформировать отчёт</a>
            </div>

            <!-- Таблица отзывов -->
            <div class="admin-section" style="overflow-x: auto;">
                <table class="admin-table" style="min-width: 1100px;">
                    <thead>
                        <tr>
                            <th style="width: 50px;">ID</th>
                            <th style="width: 80px;">Изображение</th>
                            <th style="min-width: 150px;">Товар</th>
                            <th style="min-width: 120px;">Автор</th>
                            <th style="width: 100px;">Рейтинг</th>
                            <th style="min-width: 200px;">Отзыв</th>
                            <th style="width: 120px;">Дата</th>
                            <th style="width: 100px;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($reviews)): ?>
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 40px;">
                                    Отзывы не найдены
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($reviews as $review): ?>
                            <tr>
                                <td><?= $review['id'] ?></td>
                                <td>
                                    <?php if (!empty($review['product_image'])): ?>
                                        <img src="../<?= e($review['product_image']) ?>" alt="<?= e($review['product_name']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div style="width: 50px; height: 50px; background: #e9ecef; border-radius: 4px; display: none; align-items: center; justify-content: center; color: #999;">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php else: ?>
                                        <div style="width: 50px; height: 50px; background: #e9ecef; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #999;">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="../product.php?<?= $review['product_slug'] ? 'slug=' . e($review['product_slug']) : 'id=' . $review['product_id'] ?>" target="_blank" style="font-weight: 500;">
                                        <?= e($review['product_name']) ?>
                                    </a>
                                </td>
                                <td>
                                    <strong><?= e($review['user_name'] ?: $review['author_name']) ?></strong>
                                    <?php if ($review['user_id']): ?>
                                        <br><small style="color: #666;">Пользователь</small>
                                    <?php else: ?>
                                        <br><small style="color: #666;">Гость</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 5px;">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star" style="color: <?= $i <= $review['rating'] ? '#ffc107' : '#ddd' ?>; font-size: 14px;"></i>
                                        <?php endfor; ?>
                                        <span style="margin-left: 5px; font-weight: 600;"><?= $review['rating'] ?></span>
                                    </div>
                                </td>
                                <td style="max-width: 300px;">
                                    <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?= e($review['content']) ?>">
                                        <?= e(mb_substr($review['content'], 0, 100)) ?><?= mb_strlen($review['content']) > 100 ? '...' : '' ?>
                                    </div>
                                </td>
                                <td><?= date('d.m.Y H:i', strtotime($review['created_at'])) ?></td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="review_id" value="<?= $review['id'] ?>">
                                        <button type="submit" name="delete_review" class="admin-btn-icon btn-danger" title="Удалить">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <?php if ($totalPages > 1): ?>
                    <div class="admin-pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?= $page - 1 ?>">← Назад</a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php if ($i == 1 || $i == $totalPages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                                <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
                            <?php elseif ($i == $page - 3 || $i == $page + 3): ?>
                                <span>...</span>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <a href="?page=<?= $page + 1 ?>">Вперед →</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
