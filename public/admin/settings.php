<?php
/**
 * Админ-панель — Настройки акции (таймер)
 */

require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$success = '';
$error   = '';

// ---------- Сохранение ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $promoEnabled = isset($_POST['promo_enabled']) ? '1' : '0';
    $promoText    = trim($_POST['promo_text'] ?? 'Акция заканчивается через:');
    $promoEnd     = trim($_POST['promo_end_time'] ?? '');

    if ($promoEnd === '') {
        $error = 'Укажите дату и время окончания акции.';
    } else {
        // Обновляем каждый ключ
        $stmt = $pdo->prepare("
            INSERT INTO site_settings (setting_key, setting_value)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ");
        $stmt->execute(['promo_enabled',  $promoEnabled]);
        $stmt->execute(['promo_text',     $promoText]);
        $stmt->execute(['promo_end_time', $promoEnd]);

        $success = 'Настройки акции сохранены!';
    }
}

// ---------- Чтение ----------
$rows = $pdo->query("SELECT setting_key, setting_value FROM site_settings")->fetchAll();
$settings = [];
foreach ($rows as $r) {
    $settings[$r['setting_key']] = $r['setting_value'];
}

$promoEnabled = ($settings['promo_enabled'] ?? '1') === '1';
$promoText    = $settings['promo_text']     ?? 'Акция заканчивается через:';
$promoEnd     = $settings['promo_end_time'] ?? date('Y-m-d\TH:i', strtotime('+24 hours'));

$pageTitle = 'Настройки — MedForma';
$adminCurrentPage = 'settings';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-page">
    <div class="admin-container">
        <div class="admin-page-header">
            <div>
                <h1 class="admin-title">Настройки акции</h1>
                <p class="admin-breadcrumb">
                    <a href="index.php">Главная</a> / Настройки
                </p>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="admin-alert admin-alert-success">
                <i class="fas fa-check-circle"></i> <?= e($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="admin-alert admin-alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= e($error) ?>
            </div>
        <?php endif; ?>

        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">
                    <i class="fas fa-clock"></i> Таймер обратного отсчёта
                </h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" class="admin-form">
                    <!-- Включить / выключить -->
                    <div class="admin-form-group">
                        <label class="admin-checkbox-label">
                            <input type="checkbox" name="promo_enabled" value="1"
                                   <?= $promoEnabled ? 'checked' : '' ?>>
                            <span class="admin-checkbox-custom"></span>
                            Показывать таймер акции на сайте
                        </label>
                    </div>

                    <!-- Текст -->
                    <div class="admin-form-group">
                        <label class="admin-label" for="promo_text">Текст акции</label>
                        <input type="text" id="promo_text" name="promo_text"
                               class="admin-input" value="<?= e($promoText) ?>"
                               placeholder="Акция заканчивается через:">
                    </div>

                    <!-- Дата/время окончания -->
                    <div class="admin-form-group">
                        <label class="admin-label" for="promo_end_time">Дата и время окончания акции</label>
                        <input type="datetime-local" id="promo_end_time" name="promo_end_time"
                               class="admin-input" value="<?= e($promoEnd) ?>" required>
                        <p class="admin-help-text">
                            Таймер будет отсчитывать время до указанной даты. После окончания таймер скроется.
                        </p>
                    </div>

                    <!-- Быстрые кнопки -->
                    <div class="admin-form-group">
                        <label class="admin-label">Быстрая установка</label>
                        <div class="promo-quick-btns">
                            <button type="button" class="admin-btn admin-btn-outline" onclick="setPromoHours(1)">+1 час</button>
                            <button type="button" class="admin-btn admin-btn-outline" onclick="setPromoHours(6)">+6 часов</button>
                            <button type="button" class="admin-btn admin-btn-outline" onclick="setPromoHours(12)">+12 часов</button>
                            <button type="button" class="admin-btn admin-btn-outline" onclick="setPromoHours(24)">+24 часа</button>
                            <button type="button" class="admin-btn admin-btn-outline" onclick="setPromoHours(48)">+2 дня</button>
                            <button type="button" class="admin-btn admin-btn-outline" onclick="setPromoHours(168)">+7 дней</button>
                        </div>
                    </div>

                    <!-- Предпросмотр -->
                    <div class="admin-form-group">
                        <label class="admin-label">Предпросмотр</label>
                        <div class="promo-preview">
                            <div class="sale-countdown" style="margin:0;">
                                <h3 id="preview-text">🔥 <?= e($promoText) ?></h3>
                                <div class="countdown-timer">
                                    <span class="hours" id="preview-h">--</span>:<span class="minutes" id="preview-m">--</span>:<span class="seconds" id="preview-s">--</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="admin-form-actions">
                        <button type="submit" class="admin-btn admin-btn-primary">
                            <i class="fas fa-save"></i> Сохранить настройки
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.promo-quick-btns {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.promo-quick-btns .admin-btn {
    padding: 8px 16px;
    font-size: 13px;
}
.admin-btn-outline {
    background: transparent;
    border: 1px solid #333152;
    color: #333152;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
}
.admin-btn-outline:hover {
    background: #333152;
    color: #fff;
}
.promo-preview {
    border-radius: 12px;
    overflow: hidden;
}
.admin-checkbox-label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    font-size: 15px;
    color: #333;
}
.admin-checkbox-label input[type="checkbox"] {
    width: 20px;
    height: 20px;
    accent-color: #333152;
}
.admin-help-text {
    margin-top: 6px;
    font-size: 13px;
    color: #888;
}
.admin-form-actions {
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}
</style>

<script>
// Быстрая установка часов
function setPromoHours(hours) {
    var now = new Date();
    now.setHours(now.getHours() + hours);
    var y = now.getFullYear();
    var m = String(now.getMonth() + 1).padStart(2, '0');
    var d = String(now.getDate()).padStart(2, '0');
    var h = String(now.getHours()).padStart(2, '0');
    var min = String(now.getMinutes()).padStart(2, '0');
    document.getElementById('promo_end_time').value = y + '-' + m + '-' + d + 'T' + h + ':' + min;
    updatePreview();
}

// Обновление предпросмотра
function updatePreview() {
    var endStr = document.getElementById('promo_end_time').value;
    var textVal = document.getElementById('promo_text').value || 'Акция заканчивается через:';
    document.getElementById('preview-text').textContent = '🔥 ' + textVal;

    if (!endStr) {
        document.getElementById('preview-h').textContent = '--';
        document.getElementById('preview-m').textContent = '--';
        document.getElementById('preview-s').textContent = '--';
        return;
    }

    var endDate = new Date(endStr);
    var now = new Date();
    var diff = Math.max(0, Math.floor((endDate - now) / 1000));
    var hh = Math.floor(diff / 3600);
    var mm = Math.floor((diff % 3600) / 60);
    var ss = diff % 60;
    document.getElementById('preview-h').textContent = String(hh).padStart(2, '0');
    document.getElementById('preview-m').textContent = String(mm).padStart(2, '0');
    document.getElementById('preview-s').textContent = String(ss).padStart(2, '0');
}

document.getElementById('promo_end_time').addEventListener('change', updatePreview);
document.getElementById('promo_text').addEventListener('input', updatePreview);

// Первоначальное обновление и таймер
updatePreview();
setInterval(updatePreview, 1000);
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
