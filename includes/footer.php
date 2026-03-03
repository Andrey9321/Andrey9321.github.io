    </main>

    <?php if (!isset($isAdminPage) || !$isAdminPage): ?>
    <?php
    // Загружаем ссылки на социальные сети из БД
    $socialStmt = $pdo->query('SELECT platform, url, icon FROM social_links WHERE is_active = 1 ORDER BY sort_order ASC');
    $socialLinks = $socialStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Создаем массив для быстрого доступа по платформе
    $socialMap = [];
    foreach ($socialLinks as $link) {
        $socialMap[$link['platform']] = $link;
    }
    ?>
    <div class="footer">
        <div class="footer_items">
            <div class="footer_item">
                <div class="nav_logo">
                    <a href="index.php">
                        <img src="images/logoW.png" alt="MedForma">
                    </a>
                </div>
            </div>

            <div class="footer_item">
                <h6>Каталог</h6>
                <ul>
                    <li><a href="catalog.php?category=kostyumy">Костюмы</a></li>
                    <li><a href="catalog.php?category=halaty">Халаты</a></li>
                    <li><a href="catalog.php?category=topy">Топы</a></li>
                    <li><a href="catalog.php?category=bryuki">Брюки</a></li>
                    <li><a href="catalog.php?category=tolstovki">Толстовки</a></li>
                    <li><a href="catalog.php?category=shapochki">Шапочки</a></li>
                    <li><a href="catalog.php?category=obuv">Обувь</a></li>
                </ul>
            </div>

            <div class="footer_item">
                <h6>Информация</h6>
                <ul>
                    <li><a href="index.php">Доставка и оплата</a></li>
                    <li><a href="index.php">Гарантия и возврат</a></li>
                    <li><a href="index.php">Корпоративным клиентам</a></li>
                    <li><a href="index.php">О нас</a></li>
                    <li><a href="index.php">Контакты</a></li>
                    <li><a href="index.php">Политика конфиденциальности</a></li>
                    <li><a href="index.php">Договор оферты</a></li>
                </ul>
            </div>

            <div class="magazin_info">
                <div class="magazin__title"><h6>Контакты</h6></div>
                <div class="magazin_about">
                    <p>г. Гродно, ул. Советская, 1</p>
                    <p>Ежедневно с 10:00 до 20:00</p>
                    <p>+38 (067) 198-33-77</p>
                </div>
                <div class="magazin_social">
                    <?php if (isset($socialMap['instagram'])): ?>
                        <a href="<?= e($socialMap['instagram']['url']) ?>" target="_blank" rel="noopener noreferrer" title="Instagram">
                            <i class="<?= e($socialMap['instagram']['icon']) ?>"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (isset($socialMap['facebook'])): ?>
                        <a href="<?= e($socialMap['facebook']['url']) ?>" target="_blank" rel="noopener noreferrer" title="Facebook">
                            <i class="<?= e($socialMap['facebook']['icon']) ?>"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (isset($socialMap['viber'])): ?>
                        <a href="<?= e($socialMap['viber']['url']) ?>" target="_blank" rel="noopener noreferrer" title="Viber">
                            <i class="<?= e($socialMap['viber']['icon']) ?>"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (isset($socialMap['telegram'])): ?>
                        <a href="<?= e($socialMap['telegram']['url']) ?>" target="_blank" rel="noopener noreferrer" title="Telegram">
                            <i class="<?= e($socialMap['telegram']['icon']) ?>"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (isset($socialMap['whatsapp'])): ?>
                        <a href="<?= e($socialMap['whatsapp']['url']) ?>" target="_blank" rel="noopener noreferrer" title="WhatsApp">
                            <i class="<?= e($socialMap['whatsapp']['icon']) ?>"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="footer_end">
            <p>© 2022 MedForma</p>
            <p>Разработка интернет-магазина: Walnut</p>
        </div>
    </div>
    <?php endif; ?>

</body>
</html>
