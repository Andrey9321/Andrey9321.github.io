<?php
/**
 * Страница детального просмотра товара
 * product.php?id=1 или product.php?slug=product-slug
 */

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/cart.php';

$productId = $_GET['id'] ?? null;
$productSlug = $_GET['slug'] ?? null;

if (!$productId && !$productSlug) {
    redirect('index.php');
}

// Получаем товар из БД
if ($productId) {
    $stmt = $pdo->prepare('
        SELECT p.*, c.name as category_name, c.slug as category_slug
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.id = ? AND p.is_active = 1
    ');
    $stmt->execute([$productId]);
} else {
    $stmt = $pdo->prepare('
        SELECT p.*, c.name as category_name, c.slug as category_slug
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.slug = ? AND p.is_active = 1
    ');
    $stmt->execute([$productSlug]);
}

$product = $stmt->fetch();

if (!$product) {
    redirect('index.php');
}

// Получаем размерную сетку для товара
$sizeChart = null;
if ($product['size_chart_id']) {
    $chartStmt = $pdo->prepare('SELECT * FROM size_charts WHERE id = ? AND is_active = 1');
    $chartStmt->execute([$product['size_chart_id']]);
    $sizeChart = $chartStmt->fetch();
} elseif ($product['category_id']) {
    // Если у товара нет своей размерной сетки, ищем по категории
    $categoryStmt = $pdo->prepare('
        SELECT sc.* FROM size_charts sc
        WHERE sc.category_id = ? AND sc.is_active = 1
        ORDER BY sc.sort_order ASC
        LIMIT 1
    ');
    $categoryStmt->execute([$product['category_id']]);
    $sizeChart = $categoryStmt->fetch();
}

// Если не найдена по категории, берем стандартную по типу категории
if (!$sizeChart && $product['category_id']) {
    $categoryTypeStmt = $pdo->prepare('
        SELECT c.slug FROM categories c WHERE c.id = ?
    ');
    $categoryTypeStmt->execute([$product['category_id']]);
    $categorySlug = $categoryTypeStmt->fetchColumn();
    
    $chartType = 'clothing'; // по умолчанию одежда
    if ($categorySlug === 'obuv' || strpos($categorySlug, 'обувь') !== false) {
        $chartType = 'shoes';
    }
    
    $defaultChartStmt = $pdo->prepare('
        SELECT * FROM size_charts 
        WHERE category_id IS NULL AND type = ? AND is_active = 1
        ORDER BY sort_order ASC
        LIMIT 1
    ');
    $defaultChartStmt->execute([$chartType]);
    $sizeChart = $defaultChartStmt->fetch();
}

// Получаем все изображения товара
$imgStmt = $pdo->prepare('
    SELECT path, alt, is_main, sort_order
    FROM product_images
    WHERE product_id = ?
    ORDER BY is_main DESC, sort_order ASC
');
$imgStmt->execute([$product['id']]);
$images = $imgStmt->fetchAll();

if (empty($images)) {
    $images = [['path' => 'images/logo.png', 'alt' => $product['name'], 'is_main' => 1]];
}

$mainImage = $images[0]['path'];
$mainImageAlt = $images[0]['alt'] ?? $product['name'];

// Получаем отзывы о товаре (все отзывы, так как новые автоматически одобряются)
$reviewsStmt = $pdo->prepare('
    SELECT pr.*, 
           CASE 
               WHEN u.id IS NOT NULL THEN CONCAT(COALESCE(u.first_name, ""), " ", COALESCE(u.last_name, ""))
               ELSE pr.author_name
           END as user_name
    FROM product_reviews pr
    LEFT JOIN users u ON u.id = pr.user_id
    WHERE pr.product_id = ?
    ORDER BY pr.created_at DESC
');
$reviewsStmt->execute([$product['id']]);
$reviews = $reviewsStmt->fetchAll();

// Вычисляем средний рейтинг
$avgRating = 0;
if (count($reviews) > 0) {
    $sumRating = array_sum(array_column($reviews, 'rating'));
    $avgRating = round($sumRating / count($reviews), 1);
}

$cartMessage = $_SESSION['cart_message'] ?? null;
if ($cartMessage) {
    unset($_SESSION['cart_message']);
}

// Обработка отправки отзыва (обычная форма POST)
$reviewMessage = null;
$reviewError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $reviewProductId = intval($_POST['product_id'] ?? 0);
    $reviewAuthorName = trim($_POST['author_name'] ?? '');
    $reviewRating = intval($_POST['rating'] ?? 0);
    $reviewContent = trim($_POST['content'] ?? '');
    
    if ($reviewProductId === $product['id'] && !empty($reviewAuthorName) && $reviewRating >= 1 && $reviewRating <= 5 && !empty($reviewContent)) {
        try {
            $userId = null;
            if (isLoggedIn()) {
                $user = getCurrentUser();
                $userId = $user['id'] ?? null;
            }
            
            $stmt = $pdo->prepare('
                INSERT INTO product_reviews (product_id, user_id, author_name, author_email, rating, content, is_approved)
                VALUES (?, ?, ?, ?, ?, ?, 1)
            ');
            $stmt->execute([$reviewProductId, $userId, $reviewAuthorName, '', $reviewRating, $reviewContent]);
            
            // Редирект на ту же страницу с сообщением об успехе
            $_SESSION['review_success'] = 'Спасибо за ваш отзыв!';
            $redirectUrl = 'product.php?' . ($productId ? 'id=' . $product['id'] : 'slug=' . $product['slug']);
            redirect($redirectUrl);
        } catch (Exception $e) {
            error_log('Review submission error: ' . $e->getMessage());
            $reviewError = 'Ошибка при сохранении отзыва. Попробуйте позже.';
        }
    } else {
        $reviewError = 'Заполните все поля правильно.';
    }
}

// Проверяем сообщение об успехе из сессии
if (isset($_SESSION['review_success'])) {
    $reviewMessage = $_SESSION['review_success'];
    unset($_SESSION['review_success']);
}

$pageTitle = $product['name'] . ' — MedForma';
require_once __DIR__ . '/../includes/header.php';
?>

<?php if ($cartMessage): ?>
<div class="cart-message"><?= e($cartMessage) ?></div>
<?php endif; ?>

<section class="product-detail-section">
    <div class="product-detail-container">
        <!-- Левая часть: Изображения -->
        <div class="product-images">
            <div class="product-main-image">
                <img src="<?= e($mainImage) ?>" alt="<?= e($mainImageAlt) ?>" id="mainProductImage">
                <div class="product-badges">
                    <?php if ($product['is_featured']): ?>
                        <span class="badge badge-bestseller">Хит продаж</span>
                    <?php endif; ?>
                    <?php if ($product['is_new']): ?>
                        <span class="badge badge-new">Новинка</span>
                    <?php endif; ?>
                </div>
                <?php if (count($images) > 1): ?>
                    <button class="image-nav-btn prev-image" onclick="changeImage(-1)">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="image-nav-btn next-image" onclick="changeImage(1)">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                <?php endif; ?>
            </div>
            <?php if (count($images) > 1): ?>
                <div class="product-thumbnails">
                    <?php foreach ($images as $index => $img): ?>
                        <div class="thumbnail <?= $index === 0 ? 'active' : '' ?>" onclick="setMainImage(<?= $index ?>)">
                            <img src="<?= e($img['path']) ?>" alt="<?= e($img['alt'] ?? $product['name']) ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="image-dots">
                    <?php foreach ($images as $index => $img): ?>
                        <div class="dot <?= $index === 0 ? 'active' : '' ?>" onclick="setMainImage(<?= $index ?>)"></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Правая часть: Информация о товаре -->
        <div class="product-info">
            <h1 class="product-title"><?= e($product['name']) ?></h1>
            
            <?php if ($product['sku']): ?>
                <p class="product-sku">Артикул: <?= e($product['sku']) ?></p>
            <?php endif; ?>

            <div class="product-price-block">
                <?php if ($product['old_price']): ?>
                    <span class="product-old-price"><?= (int) $product['old_price'] ?> BYN</span>
                    <span class="product-current-price"><?= (int) $product['price'] ?> BYN</span>
                <?php else: ?>
                    <span class="product-current-price"><?= (int) $product['price'] ?> BYN</span>
                <?php endif; ?>
            </div>

            <?php if ($product['description']): ?>
                <div class="product-description">
                    <h3>Описание</h3>
                    <p><?= nl2br(e($product['description'])) ?></p>
                </div>
            <?php endif; ?>

            <?php
            // Извлекаем доступные размеры из размерной сетки
            $availableSizes = [];
            if ($sizeChart) {
                $chartData = json_decode($sizeChart['chart_data'], true);
                if ($chartData && isset($chartData['rows']) && !empty($chartData['rows'])) {
                    // Берем первый столбец из каждой строки как размер
                    foreach ($chartData['rows'] as $row) {
                        if (!empty($row[0])) {
                            $availableSizes[] = $row[0];
                        }
                    }
                }
            }
            $hasSizes = !empty($availableSizes);
            ?>

            <?php if ($hasSizes): ?>
                <?php
                // Определяем размер по умолчанию
                // Сначала проверяем параметр size из URL (если перешли из корзины)
                $defaultSize = '';
                $urlSize = $_GET['size'] ?? '';
                if (!empty($urlSize) && in_array($urlSize, $availableSizes)) {
                    $defaultSize = $urlSize;
                } elseif (in_array('S', $availableSizes)) {
                    // Если нет размера в URL, ищем S
                    $defaultSize = 'S';
                } elseif (!empty($availableSizes)) {
                    // Если нет S, берем первый доступный
                    $defaultSize = $availableSizes[0];
                }
                ?>
                <div class="product-size-selector">
                    <label for="product-size" class="size-label">
                        <strong>Выберите размер *</strong>
                    </label>
                    <select name="size" id="product-size" class="product-size-select" required>
                        <?php foreach ($availableSizes as $size): ?>
                            <option value="<?= e($size) ?>" <?= $size === $defaultSize ? 'selected' : '' ?>><?= e($size) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="size-error-message" style="display: none; color: #dc3545; font-size: 14px; margin-top: 5px;">Пожалуйста, выберите размер</span>
                </div>
            <?php endif; ?>

            <?php if ($sizeChart): ?>
                <?php
                $chartData = json_decode($sizeChart['chart_data'], true);
                if ($chartData && isset($chartData['headers']) && isset($chartData['rows'])):
                ?>
                <div class="product-size-chart">
                    <h3 onclick="toggleSizeChart()">
                        <i class="fas fa-ruler"></i> Размерная сетка
                        <span class="size-chart-toggle">
                            <i class="fas fa-chevron-down"></i>
                        </span>
                    </h3>
                    <div class="size-chart-content" id="sizeChartContent" style="display: none;">
                        <p class="size-chart-name"><?= e($sizeChart['name']) ?></p>
                        <div class="size-chart-table-wrapper">
                            <table class="size-chart-table">
                                <thead>
                                    <tr>
                                        <?php foreach ($chartData['headers'] as $header): ?>
                                            <th><?= e($header) ?></th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($chartData['rows'] as $row): ?>
                                        <tr>
                                            <?php foreach ($row as $cell): ?>
                                                <td><?= e($cell) ?></td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (isLoggedIn()): ?>
                <div class="product-buttons-group">
                    <form class="add-to-cart-form-detail" method="POST" action="add-to-cart.php" id="addToCartForm">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="quantity" value="1">
                        <?php if ($hasSizes): ?>
                            <input type="hidden" name="size" id="form-size" value="<?= e($defaultSize ?? '') ?>">
                        <?php endif; ?>
                        <button type="submit" class="add-to-cart-btn-large">
                            <i class="fas fa-shopping-cart"></i> ДОБАВИТЬ В КОРЗИНУ
                        </button>
                    </form>
                    <form class="buy-now-form-detail" method="POST" action="add-to-cart.php" id="buyNowForm">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="buy_now" value="1">
                        <?php if ($hasSizes): ?>
                            <input type="hidden" name="size" id="form-size-buy" value="<?= e($defaultSize ?? '') ?>">
                        <?php endif; ?>
                        <button type="submit" class="buy-now-btn-large">
                            <i class="fas fa-bolt"></i> КУПИТЬ СЕЙЧАС
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <p class="login-required">Для добавления товара в корзину необходимо <a href="login.php">войти</a>.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Секция отзывов -->
<section class="product-reviews-section">
    <div class="product-reviews-container">
        <h2 class="reviews-title">Отзывы о товаре</h2>
        
        <!-- Статистика отзывов -->
        <div class="reviews-stats">
            <div class="reviews-rating">
                <div class="rating-value"><?= $avgRating > 0 ? $avgRating : '0' ?></div>
                <div class="rating-stars">
                    <?php
                    $fullStars = floor($avgRating);
                    $hasHalfStar = ($avgRating - $fullStars) >= 0.5;
                    for ($i = 1; $i <= 5; $i++):
                        if ($i <= $fullStars):
                    ?>
                        <i class="fas fa-star"></i>
                    <?php elseif ($i == $fullStars + 1 && $hasHalfStar): ?>
                        <i class="fas fa-star-half-alt"></i>
                    <?php else: ?>
                        <i class="far fa-star"></i>
                    <?php endif; endfor; ?>
                </div>
                <div class="reviews-count"><?= count($reviews) ?> <?= count($reviews) == 1 ? 'отзыв' : (count($reviews) < 5 ? 'отзыва' : 'отзывов') ?></div>
            </div>
        </div>

        <!-- Форма добавления отзыва -->
        <div class="add-review-form-wrapper">
            <h3>Оставить отзыв</h3>
            
            <?php if ($reviewMessage): ?>
                <div class="review-status review-success" style="display:block; color: #28a745; margin-bottom: 20px; padding: 10px; background: #d4edda; border-radius: 4px;">
                    <?= e($reviewMessage) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($reviewError): ?>
                <div class="review-status review-error" style="display:block; color: #dc3545; margin-bottom: 20px; padding: 10px; background: #f8d7da; border-radius: 4px;">
                    <?= e($reviewError) ?>
                </div>
            <?php endif; ?>
            
            <form id="add-review-form" class="add-review-form" method="POST" action="">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <input type="hidden" name="submit_review" value="1">
                <div class="form-group">
                    <label>Ваше имя *</label>
                    <input type="text" name="author_name" required value="<?= isLoggedIn() ? e(trim((getCurrentUser()['first_name'] ?? '') . ' ' . (getCurrentUser()['last_name'] ?? ''))) : '' ?>">
                </div>
                <div class="form-group">
                    <label>Оценка *</label>
                    <div class="rating-input">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" name="rating" id="rating-<?= $i ?>" value="<?= $i ?>" <?= $i == 5 ? 'checked' : '' ?> required>
                            <label for="rating-<?= $i ?>" class="star-label"><i class="far fa-star"></i></label>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="form-group">
                    <label>Ваш отзыв *</label>
                    <textarea name="content" rows="5" required placeholder="Расскажите о вашем опыте использования товара..."><?= isset($_POST['content']) ? e($_POST['content']) : '' ?></textarea>
                </div>
                <button type="submit" class="submit-review-btn">Отправить отзыв</button>
            </form>
        </div>

        <!-- Список отзывов -->
        <div class="reviews-list">
            <?php if (empty($reviews)): ?>
                <p class="no-reviews">Пока нет отзывов. Будьте первым, кто оставит отзыв!</p>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="review-item">
                        <div class="review-header">
                            <div class="review-author">
                                <strong><?= e($review['user_name'] ?: $review['author_name']) ?></strong>
                                <span class="review-date"><?= date('d.m.Y', strtotime($review['created_at'])) ?></span>
                            </div>
                            <div class="review-rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?= $i <= $review['rating'] ? 'active' : '' ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="review-content">
                            <?= nl2br(e($review['content'])) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
const productImages = <?= json_encode(array_column($images, 'path')) ?>;
let currentImageIndex = 0;

function setMainImage(index) {
    currentImageIndex = index;
    document.getElementById('mainProductImage').src = productImages[index];
    
    // Обновляем активные миниатюры и точки
    document.querySelectorAll('.thumbnail').forEach((thumb, i) => {
        thumb.classList.toggle('active', i === index);
    });
    document.querySelectorAll('.image-dots .dot').forEach((dot, i) => {
        dot.classList.toggle('active', i === index);
    });
}

function changeImage(direction) {
    currentImageIndex += direction;
    if (currentImageIndex < 0) {
        currentImageIndex = productImages.length - 1;
    } else if (currentImageIndex >= productImages.length) {
        currentImageIndex = 0;
    }
    setMainImage(currentImageIndex);
}

</script>

<!-- Рекомендуемые товары -->
<section class="recommended-products-section">
    <h2 class="recommended-title">Рекомендуемые товары</h2>
    <div class="recommended-products-container">
        <button class="carousel-btn prev-carousel-btn" onclick="moveCarousel(-1)">
            <i class="fas fa-chevron-left"></i>
        </button>
        <div class="recommended-products-slider" id="recommendedSlider">
            <?php
            // Получаем рекомендуемые товары (топ продаж и новинки)
            $stmt = $pdo->prepare('
                SELECT p.id, p.name, p.price, p.old_price, p.currency, p.is_featured, p.is_new
                FROM products p
                WHERE p.is_active = 1 
                AND (p.is_featured = 1 OR p.is_new = 1)
                AND p.id != ?
                ORDER BY p.is_featured DESC, p.sales_count DESC
                LIMIT 10
            ');
            $stmt->execute([$product['id']]);
            $recommendedProducts = $stmt->fetchAll();
            
            foreach ($recommendedProducts as $recProduct):
                $recImgStmt = $pdo->prepare('SELECT path, alt FROM product_images WHERE product_id = ? ORDER BY is_main DESC, sort_order ASC LIMIT 1');
                $recImgStmt->execute([$recProduct['id']]);
                $recImg = $recImgStmt->fetch();
                $recImagePath = $recImg ? $recImg['path'] : 'images/logo.png';
                $recImageAlt = $recImg['alt'] ?? $recProduct['name'];
                
                // Вычисляем процент скидки
                $discountPercent = 0;
                if ($recProduct['old_price'] && $recProduct['old_price'] > $recProduct['price']) {
                    $discountPercent = round((($recProduct['old_price'] - $recProduct['price']) / $recProduct['old_price']) * 100);
                }
            ?>
            <div class="recommended-product-card">
                <a href="product.php?id=<?= $recProduct['id'] ?>" class="recommended-product-link">
                    <div class="product-image-wrapper">
                        <img src="<?= e($recImagePath) ?>" alt="<?= e($recImageAlt) ?>" class="recommended-product-image">
                        <div class="product-badges">
                            <?php if ($recProduct['is_featured']): ?>
                                <span class="badge badge-bestseller">Хит продаж</span>
                            <?php endif; ?>
                            <?php if ($recProduct['is_new']): ?>
                                <span class="badge badge-new">Новинка</span>
                            <?php endif; ?>
                            <?php if ($discountPercent > 0): ?>
                                <span class="badge badge-discount">-<?= $discountPercent ?>%</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <h3 class="recommended-product-name"><?= e($recProduct['name']) ?></h3>
                    <div class="recommended-product-price">
                        <?php if ($recProduct['old_price']): ?>
                            <span class="recommended-old-price"><?= (int) $recProduct['old_price'] ?> BYN</span>
                            <span class="recommended-current-price"><?= (int) $recProduct['price'] ?> BYN</span>
                        <?php else: ?>
                            <span class="recommended-current-price"><?= (int) $recProduct['price'] ?> BYN</span>
                        <?php endif; ?>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <button class="carousel-btn next-carousel-btn" onclick="moveCarousel(1)">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
</section>

<script>
// Функция для переключения размерной сетки
function toggleSizeChart() {
    var content = document.getElementById('sizeChartContent');
    var toggleSpan = document.querySelector('.size-chart-toggle');
    if (!content) return;
    if (content.style.display === 'none' || content.style.display === '') {
        content.style.display = 'block';
        if (toggleSpan) toggleSpan.classList.add('open');
    } else {
        content.style.display = 'none';
        if (toggleSpan) toggleSpan.classList.remove('open');
    }
}

// Валидация выбора размера
(function() {
    const sizeSelect = document.getElementById('product-size');
    const addToCartForm = document.getElementById('addToCartForm');
    const buyNowForm = document.getElementById('buyNowForm');
    const formSizeInput = document.getElementById('form-size');
    const formSizeBuyInput = document.getElementById('form-size-buy');
    const sizeErrorMsg = document.querySelector('.size-error-message');
    
    if (!sizeSelect) return; // Если нет выбора размера, выходим
    
    // Инициализируем скрытые поля значением по умолчанию при загрузке страницы
    // Проверяем параметр size из URL или используем выбранное значение
    const urlParams = new URLSearchParams(window.location.search);
    const urlSize = urlParams.get('size');
    const defaultSize = urlSize && Array.from(sizeSelect.options).some(opt => opt.value === urlSize) 
        ? urlSize 
        : sizeSelect.value;
    
    // Устанавливаем выбранный размер в select, если он есть в URL
    if (urlSize && Array.from(sizeSelect.options).some(opt => opt.value === urlSize)) {
        sizeSelect.value = urlSize;
    }
    
    // Обновляем скрытые поля
    if (defaultSize && formSizeInput) {
        formSizeInput.value = defaultSize;
    }
    if (defaultSize && formSizeBuyInput) {
        formSizeBuyInput.value = defaultSize;
    }
    
    // Обновляем скрытые поля при изменении размера
    sizeSelect.addEventListener('change', function() {
        const selectedSize = this.value;
        if (formSizeInput) formSizeInput.value = selectedSize;
        if (formSizeBuyInput) formSizeBuyInput.value = selectedSize;
        
        // Скрываем сообщение об ошибке при выборе размера
        if (sizeErrorMsg) {
            sizeErrorMsg.style.display = 'none';
        }
        
        // Убираем класс ошибки
        this.classList.remove('error');
    });
    
    // Валидация для формы "Добавить в корзину"
    if (addToCartForm) {
        addToCartForm.addEventListener('submit', function(e) {
            const selectedSize = sizeSelect.value;
            // Обновляем скрытое поле перед отправкой
            if (formSizeInput && selectedSize) {
                formSizeInput.value = selectedSize;
            }
            
            if (!selectedSize || selectedSize === '') {
                e.preventDefault();
                e.stopPropagation();
                
                // Показываем сообщение об ошибке
                if (sizeErrorMsg) {
                    sizeErrorMsg.style.display = 'block';
                }
                
                // Добавляем класс ошибки
                sizeSelect.classList.add('error');
                sizeSelect.focus();
                
                // Прокручиваем к полю выбора размера
                sizeSelect.scrollIntoView({ behavior: 'smooth', block: 'center' });
                
                return false;
            }
        });
    }
    
    // Валидация для формы "Купить сейчас"
    if (buyNowForm) {
        buyNowForm.addEventListener('submit', function(e) {
            const selectedSize = sizeSelect.value;
            // Обновляем скрытое поле перед отправкой
            if (formSizeBuyInput && selectedSize) {
                formSizeBuyInput.value = selectedSize;
            }
            
            if (!selectedSize || selectedSize === '') {
                e.preventDefault();
                e.stopPropagation();
                
                // Показываем сообщение об ошибке
                if (sizeErrorMsg) {
                    sizeErrorMsg.style.display = 'block';
                }
                
                // Добавляем класс ошибки
                sizeSelect.classList.add('error');
                sizeSelect.focus();
                
                // Прокручиваем к полю выбора размера
                sizeSelect.scrollIntoView({ behavior: 'smooth', block: 'center' });
                
                return false;
            }
        });
    }
})();

let carouselPosition = 0;
const carouselStep = 1;

function moveCarousel(direction) {
    const slider = document.getElementById('recommendedSlider');
    const cards = slider.querySelectorAll('.recommended-product-card');
    const cardWidth = cards[0] ? cards[0].offsetWidth + 20 : 280; // ширина карточки + gap
    
    carouselPosition += direction * carouselStep;
    const maxPosition = Math.max(0, cards.length - 4); // показываем 4 карточки за раз
    
    if (carouselPosition < 0) carouselPosition = 0;
    if (carouselPosition > maxPosition) carouselPosition = maxPosition;
    
    slider.style.transform = `translateX(-${carouselPosition * cardWidth}px)`;
}

// Обработка формы отзывов
(function() {
    const form = document.getElementById('add-review-form');
    const statusEl = document.getElementById('review-status');
    const ratingInputs = form.querySelectorAll('input[name="rating"]');
    const starLabels = form.querySelectorAll('.star-label');
    
    // Функция для обновления отображения звезд
    function updateStars(rating) {
        // ratingInputs идут в обратном порядке: 5, 4, 3, 2, 1
        // starLabels тоже в обратном порядке: индекс 0 = звезда 5, индекс 1 = звезда 4, и т.д.
        starLabels.forEach(function(label, index) {
            const star = label.querySelector('i');
            // Индекс 0 соответствует рейтингу 5, индекс 1 - рейтингу 4, и т.д.
            const starRating = 5 - index;
            if (starRating <= rating) {
                star.className = 'fas fa-star';
            } else {
                star.className = 'far fa-star';
            }
        });
    }
    
    // Обновление звезд при выборе рейтинга
    ratingInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            const rating = parseInt(this.value);
            updateStars(rating);
        });
        
        // Обновление при наведении на звезду
        const label = input.nextElementSibling;
        if (label) {
            label.addEventListener('mouseenter', function() {
                const rating = parseInt(input.value);
                updateStars(rating);
            });
        }
    });
    
    // Возврат к выбранному рейтингу при уходе мыши
    const ratingContainer = form.querySelector('.rating-input');
    if (ratingContainer) {
        ratingContainer.addEventListener('mouseleave', function() {
            const checkedRating = form.querySelector('input[name="rating"]:checked');
            if (checkedRating) {
                const rating = parseInt(checkedRating.value);
                updateStars(rating);
            }
        });
    }
    
    // Инициализация звезд при загрузке
    const checkedRating = form.querySelector('input[name="rating"]:checked');
    if (checkedRating) {
        const rating = parseInt(checkedRating.value);
        updateStars(rating);
    }
    
    // Форма теперь отправляется обычным способом (POST), JavaScript только для звездочек
})();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
