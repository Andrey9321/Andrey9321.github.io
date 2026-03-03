<?php
/**
 * Админ-панель - Управление пользователями
 */

require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$action = $_GET['action'] ?? 'list';
$userId = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_user'])) {
        $id = (int)$_POST['user_id'];
        // Нельзя удалить самого себя
        $currentUser = getCurrentUser();
        if ($id != $currentUser['id']) {
            $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
            $stmt->execute([$id]);
            redirect('users.php?deleted=1');
        } else {
            redirect('users.php?error=self_delete');
        }
    }
    
    if (isset($_POST['toggle_active'])) {
        $id = (int)$_POST['user_id'];
        $currentUser = getCurrentUser();
        if ($id != $currentUser['id']) {
            $stmt = $pdo->prepare('UPDATE users SET is_active = NOT is_active WHERE id = ?');
            $stmt->execute([$id]);
            redirect('users.php?updated=1');
        } else {
            redirect('users.php?error=self_deactivate');
        }
    }
    
    if (isset($_POST['update_role'])) {
        $id = (int)$_POST['user_id'];
        $newRole = $_POST['role'] ?? 'customer';
        $currentUser = getCurrentUser();
        if ($id != $currentUser['id']) {
            $stmt = $pdo->prepare('UPDATE users SET role = ? WHERE id = ?');
            $stmt->execute([$newRole, $id]);
            redirect('users.php?updated=1');
        } else {
            redirect('users.php?error=self_role');
        }
    }
}

// Список пользователей
if ($action === 'list') {
    $search = $_GET['search'] ?? '';
    $roleFilter = $_GET['role'] ?? '';
    $page = max(1, (int)($_GET['page'] ?? 1));
    $perPage = 20;
    $offset = ($page - 1) * $perPage;
    
    $where = [];
    $params = [];
    
    if ($search) {
        $where[] = '(u.email LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ? OR u.phone LIKE ?)';
        $searchParam = "%{$search}%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
    }
    
    if ($roleFilter && in_array($roleFilter, ['customer', 'admin'])) {
        $where[] = 'u.role = ?';
        $params[] = $roleFilter;
    }
    
    $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    
    $stmt = $pdo->prepare("
        SELECT u.*,
               (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as orders_count
        FROM users u
        {$whereClause}
        ORDER BY u.created_at DESC
        LIMIT {$perPage} OFFSET {$offset}
    ");
    $stmt->execute($params);
    $users = $stmt->fetchAll();
    
    // Общее количество
    $countStmt = $pdo->prepare("SELECT COUNT(*) as count FROM users u {$whereClause}");
    $countStmt->execute($params);
    $total = $countStmt->fetch()['count'];
    $totalPages = ceil($total / $perPage);
    
    // Статистика
    $statsStmt = $pdo->query('SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN role = "customer" THEN 1 ELSE 0 END) as customers,
        SUM(CASE WHEN role = "admin" THEN 1 ELSE 0 END) as admins,
        SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active
    FROM users');
    $stats = $statsStmt->fetch();
}

$pageTitle = 'Управление пользователями — Админ-панель';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-page">
    <div class="admin-container">
        <div class="admin-page-header">
            <div>
                <h1 class="admin-title">Управление пользователями</h1>
                <p class="admin-breadcrumb">
                    <a href="index.php">Главная</a> / <span>Пользователи</span>
                </p>
            </div>
        </div>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="admin-alert admin-alert-success">
                Пользователь удален
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['updated'])): ?>
            <div class="admin-alert admin-alert-success">
                Данные пользователя обновлены
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="admin-alert admin-alert-error">
                <?php if ($_GET['error'] === 'self_delete'): ?>
                    Нельзя удалить самого себя
                <?php elseif ($_GET['error'] === 'self_deactivate'): ?>
                    Нельзя деактивировать самого себя
                <?php elseif ($_GET['error'] === 'self_role'): ?>
                    Нельзя изменить роль самого себя
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($action === 'list'): ?>
            <!-- Статистика -->
            <div class="admin-stats" style="margin-bottom: 30px;">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <div class="stat-value"><?= $stats['total'] ?></div>
                        <div class="stat-label">Всего пользователей</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="color: #007bff;"><i class="fas fa-user"></i></div>
                    <div class="stat-info">
                        <div class="stat-value"><?= $stats['customers'] ?></div>
                        <div class="stat-label">Покупателей</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="color: #28a745;"><i class="fas fa-user-check"></i></div>
                    <div class="stat-info">
                        <div class="stat-value"><?= $stats['active'] ?></div>
                        <div class="stat-label">Активных</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="color: #ffc107;"><i class="fas fa-user-shield"></i></div>
                    <div class="stat-info">
                        <div class="stat-value"><?= $stats['admins'] ?></div>
                        <div class="stat-label">Администраторов</div>
                    </div>
                </div>
            </div>

            <!-- Поиск и фильтры -->
            <div class="admin-section" style="margin-bottom: 20px;">
                <form method="GET" class="admin-form" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label for="search">Поиск</label>
                        <input type="text" id="search" name="search" value="<?= e($search) ?>" placeholder="Email, имя, телефон...">
                    </div>
                    <div class="form-group" style="width: 150px;">
                        <label for="role">Роль</label>
                        <select id="role" name="role">
                            <option value="">Все роли</option>
                            <option value="customer" <?= $roleFilter === 'customer' ? 'selected' : '' ?>>Покупатель</option>
                            <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Администратор</option>
                        </select>
                    </div>
                    <div class="form-group" style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label style="opacity: 0; height: 0; margin: 0; padding: 0; line-height: 0; overflow: hidden;">Действия</label>
                        <span style="display: inline-flex; align-items: center; gap: 10px;">
                            <button type="submit" class="btn-primary">Найти</button>
                            <?php if ($search || $roleFilter): ?>
                                <a href="users.php" class="btn-small">Сбросить</a>
                            <?php endif; ?>
                            <a href="export_users.php" class="action-btn action-btn-excel"><i class="fas fa-file-excel"></i> Сформировать отчёт</a>
                        </span>
                    </div>
                </form>
            </div>

            <!-- Таблица пользователей -->
            <div class="admin-section" style="overflow-x: auto;">
                <table class="admin-table" style="min-width: 1000px;">
                    <thead>
                        <tr>
                            <th style="width: 50px;">ID</th>
                            <th style="min-width: 200px;">Имя</th>
                            <th style="min-width: 200px;">Email</th>
                            <th style="min-width: 150px;">Телефон</th>
                            <th style="width: 120px;">Роль</th>
                            <th style="width: 100px;">Заказов</th>
                            <th style="width: 100px;">Статус</th>
                            <th style="width: 120px;">Дата регистрации</th>
                            <th style="width: 150px;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="9" style="text-align: center; padding: 40px;">
                                    Пользователи не найдены
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php 
                            $currentUser = getCurrentUser();
                            foreach ($users as $user): 
                            ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td>
                                    <strong><?= e($user['first_name'] . ' ' . $user['last_name']) ?></strong>
                                </td>
                                <td><?= e($user['email']) ?></td>
                                <td><?= e($user['phone'] ?: '—') ?></td>
                                <td>
                                    <?php
                                    $roleLabels = [
                                        'customer' => 'Покупатель',
                                        'admin' => 'Администратор'
                                    ];
                                    $roleColors = [
                                        'customer' => 'badge-info',
                                        'admin' => 'badge-danger'
                                    ];
                                    ?>
                                    <span class="badge <?= $roleColors[$user['role']] ?? 'badge-info' ?>">
                                        <?= $roleLabels[$user['role']] ?? $user['role'] ?>
                                    </span>
                                </td>
                                <td><?= $user['orders_count'] ?></td>
                                <td>
                                    <?php if ($user['is_active']): ?>
                                        <span class="badge badge-success">Активен</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Неактивен</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d.m.Y', strtotime($user['created_at'])) ?></td>
                                <td>
                                    <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                        <?php if ($user['id'] != $currentUser['id']): ?>
                                            <!-- Изменить роль -->
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                <select name="role" onchange="this.form.submit()" style="padding: 4px 8px; font-size: 12px; border-radius: 4px; border: 1px solid #ddd;">
                                                    <option value="customer" <?= $user['role'] === 'customer' ? 'selected' : '' ?>>Покупатель</option>
                                                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Админ</option>
                                                </select>
                                                <input type="hidden" name="update_role" value="1">
                                            </form>
                                            
                                            <!-- Активировать/деактивировать -->
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                <button type="submit" name="toggle_active" class="admin-btn-icon <?= $user['is_active'] ? 'btn-warning' : 'btn-success' ?>" title="<?= $user['is_active'] ? 'Деактивировать' : 'Активировать' ?>">
                                                    <i class="fas fa-<?= $user['is_active'] ? 'ban' : 'check' ?>"></i>
                                                </button>
                                            </form>
                                            
                                            <!-- Удалить -->
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                <button type="submit" name="delete_user" class="admin-btn-icon btn-danger" title="Удалить">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span style="color: #999; font-size: 12px;">Вы</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <?php if ($totalPages > 1): ?>
                    <div class="admin-pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?= $page - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $roleFilter ? '&role=' . urlencode($roleFilter) : '' ?>">← Назад</a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php if ($i == 1 || $i == $totalPages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                                <a href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $roleFilter ? '&role=' . urlencode($roleFilter) : '' ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
                            <?php elseif ($i == $page - 3 || $i == $page + 3): ?>
                                <span>...</span>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <a href="?page=<?= $page + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $roleFilter ? '&role=' . urlencode($roleFilter) : '' ?>">Вперед →</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
