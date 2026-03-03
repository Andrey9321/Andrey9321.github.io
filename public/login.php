<?php
/**
 * Страница входа
 */

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/functions.php';

// Уже авторизован — на главную
if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Заполните все поля';
    } else {
        $stmt = $pdo->prepare('SELECT id, email, password_hash, first_name, last_name, phone, role FROM users WHERE email = ? AND is_active = 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = [
                'id'         => $user['id'],
                'email'      => $user['email'],
                'first_name' => $user['first_name'],
                'last_name'  => $user['last_name'],
                'phone'      => $user['phone'] ?? '',
                'role'       => $user['role'],
            ];
            redirect('index.php');
        } else {
            $error = 'Неверный email или пароль';
        }
    }
}

$pageTitle = 'Вход — MedForma';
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
        <h1 class="auth-title">Вход в аккаунт</h1>

        <?php if ($error): ?>
            <div class="auth-alert auth-alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <div class="auth-field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required autofocus
                       placeholder="example@mail.com">
            </div>

            <div class="auth-field">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required placeholder="••••••••">
            </div>

            <button type="submit" class="auth-submit">Войти</button>
        </form>

        <p class="auth-link">
            Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
