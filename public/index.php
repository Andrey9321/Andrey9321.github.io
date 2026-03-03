<?php
/**
 * Главная страница MedForma
 */

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/functions.php';

// Параметры фильтров для поиска
$query = trim($_GET['q'] ?? '');
$priceFrom = isset($_GET['price_from']) && $_GET['price_from'] !== '' ? (float) $_GET['price_from'] : null;
$priceTo = isset($_GET['price_to']) && $_GET['price_to'] !== '' ? (float) $_GET['price_to'] : null;
$onlySale = isset($_GET['only_sale']) && $_GET['only_sale'] == '1';
$sort = $_GET['sort'] ?? '';

// Загружаем настройки акции из БД
$promoSettings = [];
try {
    $promoRows = $pdo->query("SELECT setting_key, setting_value FROM site_settings")->fetchAll();
    foreach ($promoRows as $r) {
        $promoSettings[$r['setting_key']] = $r['setting_value'];
    }
} catch (Exception $e) {
    // таблица может не существовать
}
$promoEnabled = ($promoSettings['promo_enabled'] ?? '0') === '1';
$promoEndTime = $promoSettings['promo_end_time'] ?? '';
$promoText    = $promoSettings['promo_text'] ?? 'Акция заканчивается через:';

$pageTitle = 'Магазин одежды MedForma';
require_once __DIR__ . '/../includes/header.php';
?>

<script>
window.MEDFORMA_PROMO = {
    enabled: <?= json_encode($promoEnabled) ?>,
    endTime: <?= json_encode($promoEndTime) ?>,
    text: <?= json_encode($promoText) ?>
};
</script>

<!-- Слайдер баннеров -->
<div class="slider-container">
    <div class="slider">
        <a href="catalog.php?category=aktsii" class="slide-link">
            <div class="slide slide-1"></div>
        </a>
        <a href="catalog.php?category=aktsii" class="slide-link">
            <div class="slide slide-2"></div>
        </a>
        <a href="catalog.php?category=aktsii" class="slide-link">
            <div class="slide slide-3"></div>
        </a>
    </div>
    <div class="slider-controls">
        <button class="slider-btn prev-btn"><i class="fas fa-chevron-left"></i></button>
        <button class="slider-btn next-btn"><i class="fas fa-chevron-right"></i></button>
    </div>
    <div class="slider-dots">
        <div class="dot active" data-slide="0"></div>
        <div class="dot" data-slide="1"></div>
        <div class="dot" data-slide="2"></div>
    </div>
</div>

<script>
(function() {
    var container = document.querySelector('.slider-container');
    if (!container) return;
    var slider = container.querySelector('.slider');
    var prevBtn = container.querySelector('.prev-btn');
    var nextBtn = container.querySelector('.next-btn');
    var dots = container.querySelectorAll('.slider-dots .dot');
    var slides = container.querySelectorAll('.slide');
    if (!slider || !prevBtn || !nextBtn || slides.length === 0) return;

    var currentSlide = 0;
    var slideCount = slides.length;

    function goToSlide(i) {
        currentSlide = i;
        slider.style.transform = 'translateX(-' + (i * 100) + '%)';
        dots.forEach(function(d, idx) { d.classList.toggle('active', idx === i); });
    }

    function nextSlide() {
        goToSlide((currentSlide + 1) % slideCount);
    }
    function prevSlide() {
        goToSlide((currentSlide - 1 + slideCount) % slideCount);
    }

    var interval = null;
    
    function startAutoSlide() {
        if (interval) clearInterval(interval);
        interval = setInterval(function() {
            nextSlide();
        }, 5000);
    }
    
    function stopAutoSlide() {
        if (interval) {
            clearInterval(interval);
            interval = null;
        }
    }
    
    // Запускаем автопереключение
    startAutoSlide();
    
    prevBtn.onclick = function(e) { e.stopPropagation(); stopAutoSlide(); prevSlide(); startAutoSlide(); };
    nextBtn.onclick = function(e) { e.stopPropagation(); stopAutoSlide(); nextSlide(); startAutoSlide(); };
    dots.forEach(function(dot, i) {
        dot.onclick = function(e) { e.stopPropagation(); stopAutoSlide(); goToSlide(i); startAutoSlide(); };
    });
    slider.onmouseenter = stopAutoSlide;
    slider.onmouseleave = startAutoSlide;
    
    // Предотвращаем переход по ссылке при клике на кнопки/точки
    prevBtn.addEventListener('click', function(e) { e.stopPropagation(); });
    nextBtn.addEventListener('click', function(e) { e.stopPropagation(); });
    dots.forEach(function(dot) {
        dot.addEventListener('click', function(e) { e.stopPropagation(); });
    });
    
    // Останавливаем автопереключение при клике на слайд (но не на кнопки)
    slider.addEventListener('click', function(e) {
        if (!e.target.closest('.slider-btn') && !e.target.closest('.slider-dots')) {
            stopAutoSlide();
            setTimeout(startAutoSlide, 3000);
        }
    });
    
    window.mainSliderInitialized = true;
})();
</script>

<?php
require_once __DIR__ . '/../includes/cart.php';
$cartMessage = $_SESSION['cart_message'] ?? null;
if ($cartMessage) {
    unset($_SESSION['cart_message']);
}
?>
<?php if ($cartMessage): ?>
<div class="cart-message"><?= e($cartMessage) ?></div>
<?php endif; ?>

<!-- Поиск с фильтрами -->
<section class="catalog-section catalog-page">
    <div class="search-form-container">
        <div class="search-wrapper">
            <form method="GET" action="search.php" class="search-form" id="search-form">
                <div class="search-main-row">
                    <i class="fas fa-search search-icon"></i>
                    <input 
                        type="text" 
                        name="q" 
                        value="<?= e($query) ?>" 
                        placeholder="Поиск во всех товарах..." 
                        class="search-input"
                    >
                </div>
            </form>
            <button type="button" class="filter-toggle-btn" id="filter-toggle-btn" aria-expanded="false" title="Фильтры">
                <i class="fas fa-filter"></i>
            </button>
        </div>
        
        <!-- Затемнение фона -->
        <div class="filter-modal-overlay" id="filter-modal-overlay"></div>
        
        <!-- Модальное окно фильтров -->
        <div class="filter-modal" id="filter-modal">
            <div class="filter-modal-content">
                <div class="filter-modal-header">
                    <h3>Фильтры</h3>
                    <button type="button" class="filter-modal-close" id="filter-modal-close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form method="GET" action="search.php" class="filter-form" id="filter-form">
                    <input type="hidden" name="q" value="<?= e($query) ?>">
                    <div class="filter-row">
                        <div class="filter-group">
                            <label for="filter-price-from">Цена от:</label>
                            <input 
                                type="number" 
                                name="price_from" 
                                id="filter-price-from" 
                                class="filter-input" 
                                placeholder="0"
                                value="<?= $priceFrom !== null ? (int) $priceFrom : '' ?>"
                                min="0"
                                step="1"
                            >
                        </div>
                        
                        <div class="filter-group">
                            <label for="filter-price-to">Цена до:</label>
                            <input 
                                type="number" 
                                name="price_to" 
                                id="filter-price-to" 
                                class="filter-input" 
                                placeholder="9999"
                                value="<?= $priceTo !== null ? (int) $priceTo : '' ?>"
                                min="0"
                                step="1"
                            >
                        </div>
                        
                        <div class="filter-group filter-checkbox-group">
                            <label class="filter-checkbox-label">
                                <input 
                                    type="checkbox" 
                                    name="only_sale" 
                                    value="1" 
                                    class="filter-checkbox"
                                    <?= $onlySale ? 'checked' : '' ?>
                                >
                                <span>Только со скидкой</span>
                            </label>
                        </div>
                        
                        <div class="filter-group">
                            <label for="filter-sort">Сортировка:</label>
                            <select 
                                name="sort" 
                                id="filter-sort" 
                                class="filter-input"
                            >
                                <option value="">По умолчанию</option>
                                <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Цена: сначала дешевые</option>
                                <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Цена: сначала дорогие</option>
                            </select>
                        </div>
                        
                        <div class="filter-group filter-actions">
                            <button type="submit" class="filter-apply-btn">
                                <i class="fas fa-filter"></i> Применить
                            </button>
                            <a href="index.php<?= !empty($query) ? '?q=' . urlencode($query) : '' ?>" class="filter-reset-btn">
                                <i class="fas fa-times"></i> Сбросить
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
// Управление модальным окном фильтров на главной странице
document.addEventListener('DOMContentLoaded', function() {
    const filterToggleBtn = document.getElementById('filter-toggle-btn');
    const filterModal = document.getElementById('filter-modal');
    const filterModalOverlay = document.getElementById('filter-modal-overlay');
    const filterModalClose = document.getElementById('filter-modal-close');
    const hasActiveFilters = <?= json_encode($priceFrom !== null || $priceTo !== null || $onlySale || $sort !== '') ?>;
    
    function openFilterModal() {
        if (filterModal) filterModal.classList.add('active');
        if (filterModalOverlay) filterModalOverlay.classList.add('active');
        if (filterToggleBtn) {
            filterToggleBtn.classList.add('active');
            filterToggleBtn.setAttribute('aria-expanded', 'true');
        }
        document.body.style.overflow = 'hidden';
    }
    
    function closeFilterModal() {
        if (filterModal) filterModal.classList.remove('active');
        if (filterModalOverlay) filterModalOverlay.classList.remove('active');
        if (filterToggleBtn) {
            filterToggleBtn.classList.remove('active');
            filterToggleBtn.setAttribute('aria-expanded', 'false');
        }
        document.body.style.overflow = '';
    }
    
    // Открытие модального окна фильтров
    if (filterToggleBtn) {
        filterToggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            if (isExpanded) {
                closeFilterModal();
            } else {
                openFilterModal();
            }
        });
    }
    
    // Закрытие модального окна через кнопку закрытия
    if (filterModalClose) {
        filterModalClose.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeFilterModal();
        });
    }
    
    // Закрытие при клике на затемнение
    if (filterModalOverlay) {
        filterModalOverlay.addEventListener('click', function(e) {
            e.preventDefault();
            closeFilterModal();
        });
    }
    
    // Закрытие при клике вне модального окна
    document.addEventListener('click', function(e) {
        if (filterModal && filterModal.classList.contains('active')) {
            if (!filterModal.contains(e.target) && !filterToggleBtn.contains(e.target)) {
                closeFilterModal();
            }
        }
    });
    
    // Предотвращаем закрытие при клике внутри модального окна
    if (filterModal) {
        filterModal.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }
    
    // Закрытие модального окна после применения фильтров
    const filterForm = document.getElementById('filter-form');
    if (filterForm) {
        filterForm.addEventListener('submit', function() {
            setTimeout(function() {
                closeFilterModal();
            }, 100);
        });
    }
    
    // Валидация цены
    const priceFromInput = document.getElementById('filter-price-from');
    const priceToInput = document.getElementById('filter-price-to');
    
    if (priceFromInput && priceToInput) {
        function validatePrice() {
            const from = parseFloat(priceFromInput.value);
            const to = parseFloat(priceToInput.value);
            
            if (from && to && from > to) {
                priceToInput.setCustomValidity('Цена "до" должна быть больше цены "от"');
            } else {
                priceToInput.setCustomValidity('');
            }
        }
        
        priceFromInput.addEventListener('input', validatePrice);
        priceToInput.addEventListener('input', validatePrice);
    }
    
    // Обработка отправки формы поиска
    const searchInput = document.querySelector('#search-form .search-input');
    const searchForm = document.getElementById('search-form');
    
    if (searchInput && searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Получаем значения фильтров из модального окна
            const filterForm = document.getElementById('filter-form');
            const searchParams = new URLSearchParams();
            const query = searchInput.value.trim();
            
            if (query) {
                searchParams.set('q', query);
            }
            
            if (filterForm) {
                const filterFormData = new FormData(filterForm);
                const priceFrom = filterFormData.get('price_from') || '';
                const priceTo = filterFormData.get('price_to') || '';
                const onlySale = filterFormData.get('only_sale') || '';
                const sort = filterFormData.get('sort') || '';
                
                if (priceFrom) {
                    searchParams.set('price_from', priceFrom);
                }
                if (priceTo) {
                    searchParams.set('price_to', priceTo);
                }
                if (onlySale) {
                    searchParams.set('only_sale', onlySale);
                }
                if (sort) {
                    searchParams.set('sort', sort);
                }
            }
            
            // Перенаправляем на страницу поиска с параметрами
            window.location.href = 'search.php?' + searchParams.toString();
        });
    }
});
</script>

<!-- Топ продаж -->
<section class="top-sales">
    <h2 class="top-sales-title">Топ продаж</h2>
    <div class="products-slider">
        <?php
        $stmt = $pdo->prepare('
            SELECT p.id, p.name, p.price, p.old_price, p.currency, p.is_featured, p.is_new
            FROM products p
            WHERE p.is_active = 1 AND p.is_featured = 1
            ORDER BY p.sales_count DESC
            LIMIT 8
        ');
        $stmt->execute();
        $topProducts = $stmt->fetchAll();
        
        foreach ($topProducts as $p):
            $imgStmt = $pdo->prepare('SELECT path, alt FROM product_images WHERE product_id = ? ORDER BY is_main DESC, sort_order ASC LIMIT 1');
            $imgStmt->execute([$p['id']]);
            $img = $imgStmt->fetch();
            $imagePath = $img ? $img['path'] : 'images/logo.png';
            $imageAlt = $img['alt'] ?? $p['name'];
        ?>
        <div class="product-card">
            <a href="product.php?id=<?= $p['id'] ?>" class="product-link">
                <div class="product-image-wrapper">
                    <img src="<?= e($imagePath) ?>" alt="<?= e($imageAlt) ?>" class="product-image">
                    <div class="product-badges">
                        <?php if ($p['is_featured']): ?>
                            <span class="badge badge-bestseller">Хит продаж</span>
                        <?php endif; ?>
                        <?php if ($p['is_new']): ?>
                            <span class="badge badge-new">Новинка</span>
                        <?php endif; ?>
                    </div>
                </div>
                <h3 class="product-name"><?= e($p['name']) ?></h3>
                <p class="product-price">
                    <?php if ($p['old_price']): ?>
                        <span class="old-price"><?= (int) $p['old_price'] ?> BYN</span>
                        <span class="sale-price"><?= (int) $p['price'] ?> BYN</span>
                    <?php else: ?>
                        <?= (int) $p['price'] ?> BYN
                    <?php endif; ?>
                </p>
            </a>
            <?php if (isLoggedIn()): ?>
            <div class="product-card-buttons">
                <form class="add-to-cart-form" method="POST" action="add-to-cart.php" onclick="event.stopPropagation();">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> В корзину</button>
                </form>
                <form class="buy-now-form" method="POST" action="add-to-cart.php" onclick="event.stopPropagation();">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="buy_now" value="1">
                    <button type="submit" class="buy-now-btn"><i class="fas fa-bolt"></i> Купить сейчас</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Каталог -->
<section class="catalog-section">
    <h2 class="section-title">Каталог</h2>
    <div class="catalog-row large-cards">
        <?php
        $stmt = $pdo->prepare('
            SELECT p.id, p.name, p.price, p.old_price, p.currency, p.is_featured, p.is_new
            FROM products p
            WHERE p.is_active = 1
            ORDER BY p.id ASC
            LIMIT 3
        ');
        $stmt->execute();
        $catalogLarge = $stmt->fetchAll();
        
        foreach ($catalogLarge as $p):
            $imgStmt = $pdo->prepare('SELECT path, alt FROM product_images WHERE product_id = ? ORDER BY is_main DESC, sort_order ASC LIMIT 1');
            $imgStmt->execute([$p['id']]);
            $img = $imgStmt->fetch();
            $imagePath = $img ? $img['path'] : 'images/logo.png';
            $imageAlt = $img['alt'] ?? $p['name'];
        ?>
        <div class="catalog-card large">
            <a href="product.php?id=<?= $p['id'] ?>" class="product-link">
                <div class="product-image-wrapper">
                    <img src="<?= e($imagePath) ?>" alt="<?= e($imageAlt) ?>" class="catalog-image">
                    <div class="product-badges">
                        <?php if ($p['is_featured']): ?>
                            <span class="badge badge-bestseller">Хит продаж</span>
                        <?php endif; ?>
                        <?php if ($p['is_new']): ?>
                            <span class="badge badge-new">Новинка</span>
                        <?php endif; ?>
                    </div>
                </div>
                <h3 class="catalog-item-name"><?= e($p['name']) ?></h3>
                <p class="catalog-item-price">
                    <?php if ($p['old_price']): ?>
                        <span class="old-price"><?= (int) $p['old_price'] ?> BYN</span>
                        <span class="sale-price"><?= (int) $p['price'] ?> BYN</span>
                    <?php else: ?>
                        <?= (int) $p['price'] ?> BYN
                    <?php endif; ?>
                </p>
            </a>
            <?php if (isLoggedIn()): ?>
            <div class="product-card-buttons">
                <form class="add-to-cart-form" method="POST" action="add-to-cart.php" onclick="event.stopPropagation();">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> В корзину</button>
                </form>
                <form class="buy-now-form" method="POST" action="add-to-cart.php" onclick="event.stopPropagation();">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="buy_now" value="1">
                    <button type="submit" class="buy-now-btn"><i class="fas fa-bolt"></i> Купить сейчас</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="catalog-row small-cards">
        <?php
        $stmt = $pdo->prepare('
            SELECT p.id, p.name, p.price, p.old_price, p.currency, p.is_featured, p.is_new
            FROM products p
            WHERE p.is_active = 1
            ORDER BY p.id ASC
            LIMIT 4 OFFSET 3
        ');
        $stmt->execute();
        $catalogSmall = $stmt->fetchAll();
        
        foreach ($catalogSmall as $p):
            $imgStmt = $pdo->prepare('SELECT path, alt FROM product_images WHERE product_id = ? ORDER BY is_main DESC, sort_order ASC LIMIT 1');
            $imgStmt->execute([$p['id']]);
            $img = $imgStmt->fetch();
            $imagePath = $img ? $img['path'] : 'images/logo.png';
            $imageAlt = $img['alt'] ?? $p['name'];
        ?>
        <div class="catalog-card small">
            <a href="product.php?id=<?= $p['id'] ?>" class="product-link">
                <div class="product-image-wrapper">
                    <img src="<?= e($imagePath) ?>" alt="<?= e($imageAlt) ?>" class="catalog-image">
                    <div class="product-badges">
                        <?php if ($p['is_featured']): ?>
                            <span class="badge badge-bestseller">Хит продаж</span>
                        <?php endif; ?>
                        <?php if ($p['is_new']): ?>
                            <span class="badge badge-new">Новинка</span>
                        <?php endif; ?>
                    </div>
                </div>
                <h3 class="catalog-item-name"><?= e($p['name']) ?></h3>
            </a>
            <?php if (isLoggedIn()): ?>
            <div class="product-card-buttons">
                <form class="add-to-cart-form" method="POST" action="add-to-cart.php" onclick="event.stopPropagation();">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> В корзину</button>
                </form>
                <form class="buy-now-form" method="POST" action="add-to-cart.php" onclick="event.stopPropagation();">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="buy_now" value="1">
                    <button type="submit" class="buy-now-btn"><i class="fas fa-bolt"></i> Купить сейчас</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="top-sales">
    <h2 class="top-sales-title">Новые поступления</h2>
    <div class="products-slider">
        <?php
        $stmt = $pdo->prepare('
            SELECT p.id, p.name, p.price, p.old_price, p.currency, p.is_featured, p.is_new
            FROM products p
            WHERE p.is_active = 1 AND p.is_new = 1
            ORDER BY p.created_at DESC
            LIMIT 8
        ');
        $stmt->execute();
        $newProducts = $stmt->fetchAll();
        
        foreach ($newProducts as $p):
            $imgStmt = $pdo->prepare('SELECT path, alt FROM product_images WHERE product_id = ? ORDER BY is_main DESC, sort_order ASC LIMIT 1');
            $imgStmt->execute([$p['id']]);
            $img = $imgStmt->fetch();
            $imagePath = $img ? $img['path'] : 'images/logo.png';
            $imageAlt = $img['alt'] ?? $p['name'];
        ?>
        <div class="product-card">
            <a href="product.php?id=<?= $p['id'] ?>" class="product-link">
                <div class="product-image-wrapper">
                    <img src="<?= e($imagePath) ?>" alt="<?= e($imageAlt) ?>" class="product-image">
                    <div class="product-badges">
                        <?php if ($p['is_featured']): ?>
                            <span class="badge badge-bestseller">Хит продаж</span>
                        <?php endif; ?>
                        <?php if ($p['is_new']): ?>
                            <span class="badge badge-new">Новинка</span>
                        <?php endif; ?>
                    </div>
                </div>
                <h3 class="product-name"><?= e($p['name']) ?></h3>
                <p class="product-price">
                    <?php if ($p['old_price']): ?>
                        <span class="old-price"><?= (int) $p['old_price'] ?> BYN</span>
                        <span class="sale-price"><?= (int) $p['price'] ?> BYN</span>
                    <?php else: ?>
                        <?= (int) $p['price'] ?> BYN
                    <?php endif; ?>
                </p>
            </a>
            <?php if (isLoggedIn()): ?>
            <div class="product-card-buttons">
                <form class="add-to-cart-form" method="POST" action="add-to-cart.php" onclick="event.stopPropagation();">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> В корзину</button>
                </form>
                <form class="buy-now-form" method="POST" action="add-to-cart.php" onclick="event.stopPropagation();">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="buy_now" value="1">
                    <button type="submit" class="buy-now-btn"><i class="fas fa-bolt"></i> Купить сейчас</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Блок с информацией о магазине -->
<?php
// Загружаем данные магазина из БД
$shopStmt = $pdo->query('SELECT name, address, phone, work_hours, map_url, image_path FROM shops WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 1');
$shop = $shopStmt->fetch();
if (!$shop) {
    // Значения по умолчанию, если магазин не найден в БД
    $shop = [
        'name' => 'Наш магазин в Гродно',
        'address' => 'г. Гродно, ул. Советская, 1',
        'phone' => '+38 (067) 198-33-77',
        'work_hours' => 'Ежедневно с 10:00 до 20:00',
        'map_url' => 'https://maps.app.goo.gl/exv3nHpZcYWPLr3D6',
        'image_path' => 'images/место.png'
    ];
}
?>
<section class="shop-info-section" id="shop-info-section">
    <div class="shop-info-container">
        <div class="shop-info-text">
            <h2><?= e($shop['name']) ?></h2>
            <p class="shop-address"><a href="#shop-info-section" class="shop-address-link" onclick="event.preventDefault(); document.getElementById('shop-info-section').scrollIntoView({behavior: 'smooth', block: 'start'}); return false;"><strong><?= htmlspecialchars($shop['address'], ENT_QUOTES, 'UTF-8') ?></strong></a></p>
            <p class="shop-phone"><?= e($shop['phone']) ?></p>
            <p class="shop-hours"><?= e($shop['work_hours']) ?></p>
            <button class="map-button" onclick="window.open('<?= htmlspecialchars($shop['map_url'], ENT_QUOTES, 'UTF-8') ?>', '_blank'); return false;">Посмотреть на карте</button>
        </div>
        <div class="shop-info-image">
            <img src="<?= e($shop['image_path']) ?>" alt="Фото магазина">
        </div>
    </div>
</section>


<?php require_once __DIR__ . '/../includes/footer.php'; ?>
