<?php
if (!defined('MEDFORMA_INIT')) {
    require_once dirname(__DIR__) . '/includes/init.php';
}
$currentUser = getCurrentUser();
$pageTitle = $pageTitle ?? 'Магазин одежды MedForma';
$isAdminPage = strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') !== false;
$adminBase = $isAdminPage ? '../' : '';
$adminCurrentPage = $isAdminPage ? basename($_SERVER['PHP_SELF'], '.php') : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= $adminBase ?>styles.css?v=19">
    <link rel="stylesheet" href="<?= $adminBase ?>css/auth.css?v=5">
    <?php if ($isAdminPage): ?>
    <link rel="stylesheet" href="<?= $adminBase ?>css/admin.css?v=3">
    <?php endif; ?>
    <script src="<?= $adminBase ?>script.js?v=13" defer></script>
    <script>window.MEDFORMA_API_BASE = <?= json_encode(rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
    <?php if ($isAdminPage): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var btn = document.querySelector('.admin-mobile-menu-btn');
        var sidebar = document.querySelector('.admin-sidebar');
        if (btn && sidebar) {
            btn.addEventListener('click', function() { sidebar.classList.toggle('open'); });
        }
    });
    </script>
    <?php endif; ?>
</head>
<body<?= $isAdminPage ? ' class="admin-panel-active"' : '' ?>>
    <?php if ($isAdminPage): ?>
    <div class="admin-layout">
        <button class="admin-mobile-menu-btn" aria-label="Меню"><i class="fas fa-bars"></i></button>
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <a href="index.php" class="admin-sidebar-logo">
                    <span class="admin-logo-med">Med</span><span class="admin-logo-forma">Forma</span>
                </a>
            </div>
            <nav class="admin-nav">
                <a href="index.php" class="admin-nav-item <?= $adminCurrentPage === 'index' ? 'active' : '' ?>">
                    <i class="fas fa-cog"></i>
                    <span>Панель управления</span>
                </a>
                <a href="products.php" class="admin-nav-item <?= in_array($adminCurrentPage, ['products', 'product']) ? 'active' : '' ?>">
                    <i class="fas fa-box"></i>
                    <span>Товары</span>
                </a>
                <a href="orders.php" class="admin-nav-item <?= $adminCurrentPage === 'orders' ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Продажи</span>
                </a>
                <a href="reviews.php" class="admin-nav-item <?= $adminCurrentPage === 'reviews' ? 'active' : '' ?>">
                    <i class="fas fa-comments"></i>
                    <span>Отзывы</span>
                </a>
                <a href="users.php" class="admin-nav-item <?= $adminCurrentPage === 'users' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i>
                    <span>Пользователи</span>
                </a>
                <a href="settings.php" class="admin-nav-item <?= $adminCurrentPage === 'settings' ? 'active' : '' ?>">
                    <i class="fas fa-sliders-h"></i>
                    <span>Настройки</span>
                </a>
                <a href="<?= $adminBase ?>index.php" class="admin-nav-item admin-nav-exit">
                    <i class="fas fa-home"></i>
                    <span>На сайт</span>
                </a>
            </nav>
        </aside>
        <main class="admin-main">
    <?php else: ?>
    <div class="header-wrapper">
        <div class="top-header">
            <div class="header-container">
                <?php if (!$isAdminPage): ?>
                <div class="left-section">
                    <div class="contact-info">
                        <button class="address-btn" onclick="event.preventDefault(); const el = document.getElementById('shop-info-section'); if(el) el.scrollIntoView({behavior: 'smooth', block: 'start'});">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Адрес</span>
                        </button>
                        <a class="address-btn" href="reviews.php">
                            <i class="fas fa-comment-dots"></i>
                            <span>Отзывы</span>
                        </a>
                    </div>
                </div>
                <?php else: ?>
                <div class="left-section"></div>
                <?php endif; ?>

                <?php if (!$isAdminPage): ?>
                <div class="logo">
                    <a href="index.php">
                        <img src="images/logo.png" alt="Логотип">
                    </a>
                </div>
                <?php endif; ?>

                <div class="right-section">
                    <?php if (!$isAdminPage): ?>
                    <div class="header-search">
                        <form class="header-search-form" action="search.php" method="GET">
                            <input 
                                type="text" 
                                name="q" 
                                class="header-search-input" 
                                placeholder="Поиск..." 
                                value="<?= e($_GET['q'] ?? '') ?>"
                            >
                            <button type="submit" class="header-search-btn" aria-label="Поиск">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    <?php endif; ?>
                    <?php if ($currentUser): ?>
                        <?php if (!$isAdminPage): ?>
                            <?php if ($currentUser['role'] === 'admin'): ?>
                                <a href="admin/index.php" class="icon-btn auth-btn" title="Админ-панель" style="background: #ff6b6b; color: white;">
                                    <i class="fas fa-cog"></i>
                                    <span class="auth-user-name">Админ</span>
                                </a>
                            <?php endif; ?>
                            <a href="profile.php" class="icon-btn auth-btn" title="Профиль">
                                <i class="fas fa-user"></i>
                                <span class="auth-user-name"><?= e($currentUser['first_name']) ?></span>
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="login.php" class="icon-btn auth-btn" aria-label="Войти" title="Войти">
                            <i class="fas fa-user"></i>
                        </a>
                        <a href="register.php" class="icon-btn auth-btn auth-register" title="Регистрация">
                            <i class="fas fa-user-plus"></i>
                        </a>
                    <?php endif; ?>
                    <?php if ($currentUser && !$isAdminPage): ?>
                        <a href="cart.php" class="icon-btn cart-link auth-btn" aria-label="Корзина" title="Корзина">
                            <i class="fas fa-shopping-cart"></i>
                            <?php
                            require_once dirname(__DIR__) . '/includes/cart.php';
                            $cartCount = getCartCount($pdo);
                            if ($cartCount > 0): ?>
                                <span class="cart-count"><?= $cartCount ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (!$isAdminPage): ?>
        <div class="categories-menu">
            <nav class="categories-nav">
                <ul class="categories-list">
                    <li><a href="catalog.php?category=kostyumy">КОСТЮМЫ</a></li>
                    <li><a href="catalog.php?category=halaty">ХАЛАТЫ</a></li>
                    <li><a href="catalog.php?category=topy">ТОПЫ</a></li>
                    <li><a href="catalog.php?category=bryuki">БРЮКИ</a></li>
                    <li><a href="catalog.php?category=tolstovki">ТОЛСТОВКИ</a></li>
                    <li><a href="catalog.php?category=shapochki">ШАПОЧКИ</a></li>
                    <li><a href="catalog.php?category=obuv">ОБУВЬ</a></li>
                    <li><a href="catalog.php?category=aktsii">АКЦИИ</a></li>
                </ul>
            </nav>
        </div>

        <button class="mobile-menu-btn"><i class="fas fa-bars"></i> Меню</button>
        <?php endif; ?>
    </div>

    <main class="main-content">
    <?php endif; ?>
