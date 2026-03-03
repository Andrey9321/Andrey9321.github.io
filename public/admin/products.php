<?php
/**
 * Админ-панель - Управление товарами
 */

require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$action = $_GET['action'] ?? 'list';
$productId = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Обработка удаления товара
if ($action === 'delete' && $productId) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
        try {
            $pdo->beginTransaction();
            
            // Удаляем изображения товара
            $stmt = $pdo->prepare('DELETE FROM product_images WHERE product_id = ?');
            $stmt->execute([$productId]);
            
            // Удаляем товар
            $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
            $stmt->execute([$productId]);
            
            $pdo->commit();
            redirect('products.php?deleted=1');
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Ошибка при удалении товара: ' . $e->getMessage();
        }
    }
}

// Обработка формы добавления/редактирования
if ($action === 'add' || $action === 'edit') {
    $errors = [];
    $data = [
        'name' => '',
        'slug' => '',
        'sku' => '',
        'description' => '',
        'category_id' => '',
        'price' => '',
        'old_price' => '',
        'stock_quantity' => '0',
        'is_in_stock' => 1,
        'is_featured' => 0,
        'is_new' => 0,
        'is_active' => 1,
    ];
    
    // Загружаем категории
    $stmt = $pdo->query('SELECT id, name FROM categories WHERE is_active = 1 ORDER BY name');
    $categories = $stmt->fetchAll();
    
    // Загружаем данные товара и изображения для редактирования
    $productImages = [];
    if ($action === 'edit' && $productId) {
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        
        if (!$product) {
            redirect('products.php');
        }
        
        $data = array_merge($data, $product);
        
        $imgStmt = $pdo->prepare('SELECT id, path, alt, is_main, sort_order FROM product_images WHERE product_id = ? ORDER BY is_main DESC, sort_order ASC');
        $imgStmt->execute([$productId]);
        $productImages = $imgStmt->fetchAll();
    }
    
    // Обработка формы
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data['name'] = trim($_POST['name'] ?? '');
        $data['slug'] = trim($_POST['slug'] ?? '');
        $data['sku'] = trim($_POST['sku'] ?? '');
        $data['description'] = trim($_POST['description'] ?? '');
        $data['category_id'] = (int)($_POST['category_id'] ?? 0);
        $data['price'] = (float)($_POST['price'] ?? 0);
        $data['old_price'] = !empty($_POST['old_price']) ? (float)$_POST['old_price'] : null;
        $data['stock_quantity'] = (int)($_POST['stock_quantity'] ?? 0);
        $data['is_in_stock'] = isset($_POST['is_in_stock']) ? 1 : 0;
        $data['is_featured'] = isset($_POST['is_featured']) ? 1 : 0;
        $data['is_new'] = isset($_POST['is_new']) ? 1 : 0;
        $data['is_active'] = isset($_POST['is_active']) ? 1 : 0;
        
        // Валидация
        if (empty($data['name'])) {
            $errors[] = 'Введите название товара';
        }
        if (empty($data['slug'])) {
            $errors[] = 'Введите URL товара (slug)';
        }
        if (empty($data['category_id'])) {
            $errors[] = 'Выберите категорию';
        }
        if ($data['price'] <= 0) {
            $errors[] = 'Введите корректную цену';
        }
        
        // Проверка уникальности slug
        if (empty($errors)) {
            $stmt = $pdo->prepare('SELECT id FROM products WHERE slug = ? AND id != ?');
            $stmt->execute([$data['slug'], $productId ?: 0]);
            if ($stmt->fetch()) {
                $errors[] = 'Товар с таким URL уже существует';
            }
        }
        
        // Сохранение
        if (empty($errors)) {
            try {
                $pdo->beginTransaction();
                
                if ($action === 'add') {
                    $stmt = $pdo->prepare('
                        INSERT INTO products (
                            name, slug, sku, description, category_id, price, old_price,
                            currency, stock_quantity, is_in_stock, is_featured, is_new, is_active
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ');
                    $stmt->execute([
                        $data['name'],
                        $data['slug'],
                        $data['sku'] ?: null,
                        $data['description'] ?: null,
                        $data['category_id'],
                        $data['price'],
                        $data['old_price'],
                        'BYN',
                        $data['stock_quantity'],
                        $data['is_in_stock'],
                        $data['is_featured'],
                        $data['is_new'],
                        $data['is_active'],
                    ]);
                    $productId = (int)$pdo->lastInsertId();
                } else {
                    $stmt = $pdo->prepare('
                        UPDATE products SET
                            name = ?, slug = ?, sku = ?, description = ?, category_id = ?,
                            price = ?, old_price = ?, currency = ?, stock_quantity = ?, is_in_stock = ?,
                            is_featured = ?, is_new = ?, is_active = ?
                        WHERE id = ?
                    ');
                    $stmt->execute([
                        $data['name'],
                        $data['slug'],
                        $data['sku'] ?: null,
                        $data['description'] ?: null,
                        $data['category_id'],
                        $data['price'],
                        $data['old_price'],
                        'BYN',
                        $data['stock_quantity'],
                        $data['is_in_stock'],
                        $data['is_featured'],
                        $data['is_new'],
                        $data['is_active'],
                        $productId,
                    ]);
                }
                
                // Загрузка изображения товара
                $uploadError = false;
                if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    $maxSize = 5 * 1024 * 1024; // 5 MB
                    
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
                    finfo_close($finfo);
                    
                    if (!in_array($mime, $allowed)) {
                        $errors[] = 'Допустимые форматы: JPG, PNG, GIF, WebP';
                        $uploadError = true;
                    } elseif ($_FILES['image']['size'] > $maxSize) {
                        $errors[] = 'Максимальный размер файла: 5 МБ';
                        $uploadError = true;
                    } else {
                        $imagesDir = __DIR__ . '/../images';
                        if (!is_dir($imagesDir)) {
                            mkdir($imagesDir, 0755, true);
                        }
                        
                        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                        $ext = strtolower($ext);
                        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                            $ext = 'jpg';
                        }
                        $newName = 'product-' . $productId . '-' . time() . '.' . $ext;
                        $uploadPath = $imagesDir . '/' . $newName;
                        
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                            $pdo->prepare('UPDATE product_images SET is_main = 0 WHERE product_id = ?')->execute([$productId]);
                            $imagePath = 'images/' . $newName;
                            $imgStmt = $pdo->prepare('INSERT INTO product_images (product_id, path, alt, sort_order, is_main) VALUES (?, ?, ?, 0, 1)');
                            $imgStmt->execute([$productId, $imagePath, $data['name']]);
                        } else {
                            $errors[] = 'Не удалось сохранить файл';
                            $uploadError = true;
                        }
                    }
                }
                
                if (!$uploadError) {
                    $pdo->commit();
                    redirect('products.php?action=edit&id=' . $productId . '&saved=1');
                } else {
                    $pdo->rollBack();
                }
            } catch (Exception $e) {
                $pdo->rollBack();
                $errors[] = 'Ошибка при сохранении: ' . $e->getMessage();
            }
        }
    }
}

// Список товаров
if ($action === 'list') {
    $search = $_GET['search'] ?? '';
    $sort   = $_GET['sort'] ?? '';
    $page = max(1, (int)($_GET['page'] ?? 1));
    $perPage = 20;
    $offset = ($page - 1) * $perPage;
    
    $where = [];
    $params = [];
    
    if ($search) {
        $where[] = '(p.name LIKE ? OR p.sku LIKE ?)';
        $params[] = "%{$search}%";
        $params[] = "%{$search}%";
    }
    
    $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    
    $orderBy = 'p.created_at DESC';
    if ($sort === 'price_asc') {
        $orderBy = 'p.price ASC';
    } elseif ($sort === 'price_desc') {
        $orderBy = 'p.price DESC';
    }
    
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name,
            (SELECT path FROM product_images WHERE product_id = p.id ORDER BY is_main DESC LIMIT 1) as image_path
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        {$whereClause}
        ORDER BY {$orderBy}
        LIMIT {$perPage} OFFSET {$offset}
    ");
    $stmt->execute($params);
    $products = $stmt->fetchAll();
    
    // Общее количество
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM products p {$whereClause}");
    $stmt->execute($params);
    $total = $stmt->fetch()['count'];
    $totalPages = ceil($total / $perPage);
}

$pageTitle = 'Управление товарами — Админ-панель';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-page">
    <div class="admin-container">
        <div class="admin-page-header">
            <div>
                <h1 class="admin-title">Товары</h1>
                <p class="admin-breadcrumb"><a href="index.php">Главная</a> &gt; Товары</p>
            </div>
            <div class="admin-page-actions">
                <a href="?action=add" class="admin-btn-icon btn-add" title="Добавить"><i class="fas fa-plus"></i></a>
                <a href="index.php" class="admin-btn-icon btn-copy" title="Копировать"><i class="fas fa-copy"></i></a>
            </div>
        </div>

        <?php if ($action === 'list'): ?>
            <?php if (isset($_GET['deleted'])): ?>
                <div class="admin-alert admin-alert-success">Товар успешно удален</div>
            <?php endif; ?>
            
            <div class="admin-toolbar">
                <form method="GET" class="admin-search" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center;">
                    <input type="text" name="search" placeholder="Наименование" value="<?= e($search) ?>" class="admin-search-input">
                    <input type="text" name="model" placeholder="Модель" class="admin-search-input">
                    <input type="text" name="price" placeholder="Цена" class="admin-search-input">
                    <input type="text" name="quantity" placeholder="Количество" class="admin-search-input">
                    <select class="admin-search-input" name="status" style="max-width: 120px;">
                        <option value="">Статус</option>
                        <option value="1">Включено</option>
                        <option value="0">Отключено</option>
                    </select>
                    <select class="admin-search-input" name="sort" style="max-width: 160px;">
                        <option value="">Сортировка</option>
                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Цена ↑</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Цена ↓</option>
                    </select>
                    <button type="submit" class="admin-search-btn"><i class="fas fa-filter"></i> Фильтр</button>
                    <a href="?action=add" class="btn-primary"><i class="fas fa-plus"></i> Добавить</a>
                    <a href="export_products.php" class="action-btn action-btn-excel"><i class="fas fa-file-excel"></i> Сформировать отчёт</a>
                </form>
            </div>

            <div class="admin-section-header" style="margin-bottom: 12px;">
                <h2 class="admin-section-title" style="font-size: 16px; margin: 0;"><i class="fas fa-list"></i> Список товаров</h2>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th><input type="checkbox" aria-label="Выбрать все"></th>
                        <th>Изображение</th>
                        <th>Наименование товара</th>
                        <th>Модель</th>
                        <th>Цена на сайте</th>
                        <th>Количество</th>
                        <th>Статус</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 40px;">
                                Товары не найдены
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): 
                            $imgPath = null;
                            if (!empty($product['image_path'])) {
                                // Путь в БД: images/product-1.jpg
                                // Для админ-панели нужен: ../images/product-1.jpg
                                $imgPath = '../' . $product['image_path'];
                            }
                        ?>
                        <tr>
                            <td><input type="checkbox" value="<?= $product['id'] ?>"></td>
                            <td>
                                <?php if ($imgPath): ?>
                                    <img src="<?= e($imgPath) ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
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
                                <strong><?= e($product['name']) ?></strong>
                                <?php if ($product['is_featured']): ?>
                                    <span class="badge badge-featured">Топ</span>
                                <?php endif; ?>
                                <?php if ($product['is_new']): ?>
                                    <span class="badge badge-new">Новинка</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($product['sku'] ?: '—') ?></td>
                            <td>
                                <?php if ($product['old_price']): ?>
                                    <span class="price-old"><?= number_format($product['old_price'], 0, ',', ' ') ?> BYN</span><br>
                                    <span class="price-new"><?= number_format($product['price'], 0, ',', ' ') ?> BYN</span>
                                <?php else: ?>
                                    <?= number_format($product['price'], 0, ',', ' ') ?> BYN
                                <?php endif; ?>
                            </td>
                            <td><span class="qty-badge"><?= $product['stock_quantity'] ?></span></td>
                            <td>
                                <?php if ($product['is_active']): ?>
                                    <span class="badge badge-success">Включено</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Отключено</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="?action=edit&id=<?= $product['id'] ?>" class="admin-btn-icon btn-edit" title="Редактировать"><i class="fas fa-pencil-alt"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php if ($totalPages > 1): ?>
                <div class="admin-pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&sort=<?= urlencode($sort) ?>" 
                           class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

        <?php elseif ($action === 'add' || $action === 'edit'): ?>
            <!-- Форма добавления/редактирования -->
            <?php if (isset($_GET['saved'])): ?>
                <div class="admin-alert admin-alert-success">Товар успешно сохранен</div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
                <div class="admin-alert admin-alert-error">
                    <?= implode('<br>', array_map('e', $errors)) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="admin-form" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="image">Изображение товара</label>
                    <?php if (!empty($productImages)): 
                        $mainImg = $productImages[0];
                    ?>
                        <div class="product-image-preview">
                            <img src="../<?= e($mainImg['path']) ?>" alt="<?= e($mainImg['alt'] ?? $data['name']) ?>" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 1px solid #dee2e6;">
                            <p class="form-help">Текущее изображение</p>
                        </div>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
                    <small class="form-help">Форматы: JPG, PNG, GIF, WebP. Макс. 5 МБ. <?= !empty($productImages) ? 'Выберите новый файл, чтобы заменить.' : '' ?></small>
                </div>

                <div class="form-group">
                    <label for="name">Название товара *</label>
                    <input type="text" id="name" name="name" value="<?= e($data['name']) ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="slug">URL (slug) *</label>
                        <input type="text" id="slug" name="slug" value="<?= e($data['slug']) ?>" required>
                        <small>Например: medical-halat-white</small>
                    </div>
                    <div class="form-group">
                        <label for="sku">Артикул</label>
                        <input type="text" id="sku" name="sku" value="<?= e($data['sku']) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="category_id">Категория *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Выберите категорию</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $data['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                <?= e($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Описание</label>
                    <textarea id="description" name="description" rows="5"><?= e($data['description']) ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Цена *</label>
                        <input type="number" id="price" name="price" step="0.01" value="<?= $data['price'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="old_price">Старая цена</label>
                        <input type="number" id="old_price" name="old_price" step="0.01" value="<?= $data['old_price'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="stock_quantity">Количество на складе</label>
                        <input type="number" id="stock_quantity" name="stock_quantity" value="<?= $data['stock_quantity'] ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_in_stock" value="1" <?= $data['is_in_stock'] ? 'checked' : '' ?>>
                        В наличии
                    </label>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_featured" value="1" <?= $data['is_featured'] ? 'checked' : '' ?>>
                        Топ продаж
                    </label>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_new" value="1" <?= $data['is_new'] ? 'checked' : '' ?>>
                        Новинка
                    </label>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_active" value="1" <?= $data['is_active'] ? 'checked' : '' ?>>
                        Активен
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Сохранить</button>
                    <a href="products.php" class="btn-secondary">Отмена</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

    </main>
    </div><!-- .admin-layout -->
</body>
</html>
