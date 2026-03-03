<?php
/**
 * Страница регистрации
 */

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];
$data = [
    'first_name' => '',
    'last_name'  => '',
    'email'      => '',
    'phone'      => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['first_name'] = trim($_POST['first_name'] ?? '');
    $data['last_name']  = trim($_POST['last_name'] ?? '');
    $data['email']      = trim($_POST['email'] ?? '');
    $data['phone']      = trim($_POST['phone'] ?? '');
    $password           = $_POST['password'] ?? '';
    $password_confirm   = $_POST['password_confirm'] ?? '';

    // Валидация
    if (empty($data['first_name'])) {
        $errors[] = 'Введите имя';
    } elseif (mb_strlen($data['first_name']) > 100) {
        $errors[] = 'Имя слишком длинное';
    }

    if (empty($data['last_name'])) {
        $errors[] = 'Введите фамилию';
    } elseif (mb_strlen($data['last_name']) > 100) {
        $errors[] = 'Фамилия слишком длинная';
    }

    if (empty($data['email'])) {
        $errors[] = 'Введите email';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный email';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$data['email']]);
        if ($stmt->fetch()) {
            $errors[] = 'Этот email уже занят';
        }
    }

    if (empty($password)) {
        $errors[] = 'Введите пароль';
    } elseif (mb_strlen($password) < 6) {
        $errors[] = 'Пароль должен быть не менее 6 символов';
    }

    if ($password !== $password_confirm) {
        $errors[] = 'Пароли не совпадают';
    }

    if (empty($errors)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (email, password_hash, first_name, last_name, phone, role) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['email'],
            $passwordHash,
            $data['first_name'],
            $data['last_name'],
            $data['phone'] ?: null,
            'customer',
        ]);

        $userId = (int) $pdo->lastInsertId();
        $_SESSION['user_id'] = $userId;
        $_SESSION['user'] = [
            'id'         => $userId,
            'email'      => $data['email'],
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'phone'      => $data['phone'] ?? '',
            'role'       => 'customer',
        ];

        redirect('index.php');
    }
}

$pageTitle = 'Регистрация — MedForma';
require_once __DIR__ . '/../includes/header.php';
?>
<style>.main-content { margin-top: 0 !important; }</style>

<div class="auth-page">
    <!-- Декоративные элементы фона -->
    <div class="auth-bg-circle"></div>
    <div class="auth-bg-circle"></div>
    <div class="auth-bg-circle"></div>
    <div class="auth-bg-circle"></div>
    <div class="auth-floating-icons">
        <i class="fas fa-plus auth-floating-icon"></i>
        <i class="fas fa-heartbeat auth-floating-icon"></i>
        <i class="fas fa-stethoscope auth-floating-icon"></i>
        <i class="fas fa-user-md auth-floating-icon"></i>
        <i class="fas fa-medkit auth-floating-icon"></i>
        <i class="fas fa-hospital auth-floating-icon"></i>
        <i class="fas fa-pills auth-floating-icon"></i>
        <i class="fas fa-tshirt auth-floating-icon"></i>
    </div>
    
    <div class="auth-container">
        <h1 class="auth-title">Регистрация</h1>

        <?php if (!empty($errors)): ?>
            <div class="auth-alert auth-alert-error">
                <?= e(implode('<br>', $errors)) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <div class="auth-row">
                <div class="auth-field">
                    <label for="first_name">Имя</label>
                    <input type="text" id="first_name" name="first_name" value="<?= e($data['first_name']) ?>"
                           required placeholder="Иван">
                </div>
                <div class="auth-field">
                    <label for="last_name">Фамилия</label>
                    <input type="text" id="last_name" name="last_name" value="<?= e($data['last_name']) ?>"
                           required placeholder="Иванов">
                </div>
            </div>

            <div class="auth-field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($data['email']) ?>"
                       required placeholder="example@mail.com">
            </div>

            <div class="auth-field">
                <label for="phone">Телефон (необязательно)</label>
                <input type="tel" id="phone" name="phone" value="<?= e($data['phone']) ?>" placeholder="+375(XX)-XXX-XX-XX"
                       placeholder="+38 (067) 123-45-67">
            </div>

            <div class="auth-field">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required minlength="6"
                       placeholder="Минимум 6 символов">
            </div>

            <div class="auth-field">
                <label for="password_confirm">Подтверждение пароля</label>
                <input type="password" id="password_confirm" name="password_confirm" required
                       placeholder="Повторите пароль">
            </div>

            <button type="submit" class="auth-submit">Зарегистрироваться</button>
        </form>

        <p class="auth-link">
            Уже есть аккаунт? <a href="login.php">Войти</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
