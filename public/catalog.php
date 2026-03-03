<?php
/**
 * Страница каталога по категориям
 * catalog.php?category=halaty
 */

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/cart.php';

$cartMessage = $_SESSION['cart_message'] ?? null;
if ($cartMessage) {
    unset($_SESSION['cart_message']);
}

$slug = $_GET['category'] ?? '';

$categorySlugs = [
    'kostyumy'  => ['name' => 'Костюмы', 'id' => 1],
    'halaty'    => ['name' => 'Халаты', 'id' => 2],
    'topy'      => ['name' => 'Топы', 'id' => 3],
    'bryuki'    => ['name' => 'Брюки', 'id' => 4],
    'tolstovki' => ['name' => 'Толстовки', 'id' => 5],
    'shapochki' => ['name' => 'Шапочки', 'id' => 6],
    'obuv'      => ['name' => 'Обувь', 'id' => 7],
    'aktsii'    => ['name' => 'Акции', 'id' => 8],
];

if (!isset($categorySlugs[$slug])) {
    redirect('index.php');
}

$categoryName = $categorySlugs[$slug]['name'];
$categoryId = $categorySlugs[$slug]['id'];

// Параметры фильтров
$query = trim($_GET['q'] ?? '');
$priceFrom = isset($_GET['price_from']) && $_GET['price_from'] !== '' ? (float) $_GET['price_from'] : null;
$priceTo = isset($_GET['price_to']) && $_GET['price_to'] !== '' ? (float) $_GET['price_to'] : null;
$onlySale = isset($_GET['only_sale']) && $_GET['only_sale'] == '1';
$sort = $_GET['sort'] ?? '';

// Если есть поисковый запрос, перенаправляем на страницу поиска
if (!empty($query)) {
    $searchParams = ['q' => $query];
    if ($priceFrom !== null) $searchParams['price_from'] = $priceFrom;
    if ($priceTo !== null) $searchParams['price_to'] = $priceTo;
    if ($onlySale) $searchParams['only_sale'] = '1';
    if ($sort) $searchParams['sort'] = $sort;
    
    redirect('search.php?' . http_build_query($searchParams));
}

// Построение SQL запроса с учетом фильтров (только для текущей категории, без поискового запроса)
$whereConditions = [];
$params = [];

if ($slug === 'aktsii') {
    $whereConditions[] = 'p.is_active = 1';
    $whereConditions[] = '(p.old_price IS NOT NULL OR p.is_featured = 1)';
} else {
    $whereConditions[] = 'p.category_id = ?';
    $params[] = $categoryId;
    $whereConditions[] = 'p.is_active = 1';
}

// Фильтр по цене от
if ($priceFrom !== null) {
    $whereConditions[] = 'p.price >= ?';
    $params[] = $priceFrom;
}

// Фильтр по цене до
if ($priceTo !== null) {
    $whereConditions[] = 'p.price <= ?';
    $params[] = $priceTo;
}

// Фильтр "только со скидкой"
if ($onlySale) {
    $whereConditions[] = 'p.old_price IS NOT NULL AND p.old_price > 0 AND p.old_price > p.price';
}

$orderBy = ($slug === 'aktsii') ? 'p.sales_count DESC' : 'p.id ASC';
if ($sort === 'price_asc') {
    $orderBy = 'p.price ASC';
} elseif ($sort === 'price_desc') {
    $orderBy = 'p.price DESC';
}

$sql = '
    SELECT p.id, p.name, p.price, p.old_price, p.currency, p.slug, p.is_featured, p.is_new
    FROM products p
    WHERE ' . implode(' AND ', $whereConditions) . '
    ORDER BY ' . $orderBy;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$products = $stmt->fetchAll();

$productsWithData = [];
foreach ($products as $product) {
    $name = $product['name'] ?: 'Товар';

    $imgStmt = $pdo->prepare('SELECT path, alt FROM product_images WHERE product_id = ? ORDER BY is_main DESC, sort_order ASC LIMIT 1');
    $imgStmt->execute([$product['id']]);
    $img = $imgStmt->fetch();
    $imagePath = $img ? $img['path'] : 'images/logo.png';
    $imageAlt = $img['alt'] ?? $name;

    $productsWithData[] = [
        'id'         => $product['id'],
        'name'       => $name,
        'price'      => $product['price'],
        'old_price'  => $product['old_price'],
        'currency'   => $product['currency'],
        'image'      => $imagePath,
        'alt'        => $imageAlt,
        'is_featured' => $product['is_featured'] ?? 0,
        'is_new'     => $product['is_new'] ?? 0,
    ];
}

$pageTitle = $categoryName . ' — MedForma';
require_once __DIR__ . '/../includes/header.php';
?>

<?php if ($cartMessage): ?>
<div class="cart-message"><?= e($cartMessage) ?></div>
<?php endif; ?>

<section class="catalog-section catalog-page" id="catalog-section">
    <h1 class="section-title"><?= e($categoryName) ?></h1>

    <!-- Поиск с фильтрами -->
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
                <form method="GET" action="<?= !empty($query) ? 'search.php' : 'catalog.php' ?>" class="filter-form" id="filter-form">
                    <?php if (empty($query)): ?>
                        <input type="hidden" name="category" value="<?= e($slug) ?>">
                    <?php else: ?>
                        <input type="hidden" name="q" value="<?= e($query) ?>">
                    <?php endif; ?>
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
                            <a href="catalog.php?category=<?= e($slug) ?>" class="filter-reset-btn">
                                <i class="fas fa-times"></i> Сбросить
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php if (empty($productsWithData)): ?>
        <p class="catalog-empty">В этой категории пока нет товаров.</p>
    <?php else: ?>
        <div class="catalog-grid">
            <?php foreach ($productsWithData as $product): ?>
                <div class="catalog-card large product-card-block">
                    <a href="product.php?id=<?= $product['id'] ?>" class="product-link">
                        <div class="product-image-wrapper">
                            <img src="<?= e($product['image']) ?>" alt="<?= e($product['alt']) ?>" class="catalog-image">
                            <div class="product-badges">
                                <?php if ($product['is_featured']): ?>
                                    <span class="badge badge-bestseller">Хит продаж</span>
                                <?php endif; ?>
                                <?php if ($product['is_new']): ?>
                                    <span class="badge badge-new">Новинка</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <h3 class="catalog-item-name"><?= e($product['name']) ?></h3>
                        <p class="catalog-item-price">
                            <?php if ($product['old_price']): ?>
                                <span class="old-price"><?= (int) $product['old_price'] ?> BYN</span>
                                <span class="sale-price"><?= (int) $product['price'] ?> BYN</span>
                            <?php else: ?>
                                <?= (int) $product['price'] ?> BYN
                            <?php endif; ?>
                        </p>
                    </a>
                    <?php if (isLoggedIn()): ?>
                        <div class="product-card-buttons">
                            <form class="add-to-cart-form" method="POST" action="add-to-cart.php" onclick="event.stopPropagation();">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> В корзину</button>
                            </form>
                            <form class="buy-now-form" method="POST" action="add-to-cart.php" onclick="event.stopPropagation();">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <input type="hidden" name="quantity" value="1">
                                <input type="hidden" name="buy_now" value="1">
                                <button type="submit" class="buy-now-btn"><i class="fas fa-bolt"></i> Купить сейчас</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<script>
// Отключаем автоматическое восстановление позиции прокрутки браузером
if ('scrollRestoration' in history) {
    history.scrollRestoration = 'manual';
}

// Управление модальным окном фильтров
document.addEventListener('DOMContentLoaded', function() {
    const filterToggleBtn = document.getElementById('filter-toggle-btn');
    const filterModal = document.getElementById('filter-modal');
    const filterModalOverlay = document.getElementById('filter-modal-overlay');
    const filterModalClose = document.getElementById('filter-modal-close');
    const hasActiveFilters = <?= json_encode($priceFrom !== null || $priceTo !== null || $onlySale) ?>;
    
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
                
                if (priceFrom) {
                    searchParams.set('price_from', priceFrom);
                }
                if (priceTo) {
                    searchParams.set('price_to', priceTo);
                }
                if (onlySale) {
                    searchParams.set('only_sale', onlySale);
                }
            }
            
            // Перенаправляем на страницу поиска с параметрами (поиск по всем категориям)
            window.location.href = 'search.php?' + searchParams.toString();
        });
    }
});

// Прокручиваем страницу к началу при загрузке категории
(function() {
    let scrollExecuted = false;
    
    function scrollToCatalog() {
        // Предотвращаем множественные вызовы
        if (scrollExecuted) return;
        scrollExecuted = true;
        
        // Небольшая задержка для завершения рендеринга
        setTimeout(function() {
            const catalogSection = document.getElementById('catalog-section');
            const headerWrapper = document.querySelector('.header-wrapper');
            
            if (catalogSection && headerWrapper) {
                const headerHeight = headerWrapper.offsetHeight;
                const sectionTop = catalogSection.getBoundingClientRect().top + window.pageYOffset;
                
                // Прокручиваем к началу секции с учетом высоты header
                const scrollPosition = Math.max(0, sectionTop - headerHeight - 20);
                
                // Используем requestAnimationFrame для плавной прокрутки без тряски
                requestAnimationFrame(function() {
                    window.scrollTo({
                        top: scrollPosition,
                        behavior: 'instant'
                    });
                });
            } else {
                // Если элементы еще не готовы, просто прокручиваем вверх
                requestAnimationFrame(function() {
                    window.scrollTo({
                        top: 0,
                        behavior: 'instant'
                    });
                });
            }
        }, 100);
    }
    
    // Отключаем автоматическое восстановление позиции прокрутки браузером
    if ('scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
    }
    
    // Прокручиваем сразу вверх
    window.scrollTo({
        top: 0,
        behavior: 'instant'
    });
    
    // Выполняем прокрутку после загрузки DOM
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', scrollToCatalog);
    } else {
        scrollToCatalog();
    }
})();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
