-- ============================================
-- MedForma - Начальные данные (seed)
-- Основано на текущем контенте сайта
-- ============================================

SET NAMES utf8mb4;

-- Категории (соответствуют меню на сайте)
INSERT INTO `categories` (`id`, `parent_id`, `slug`, `name`, `sort_order`, `is_active`) VALUES
(1, NULL, 'kostyumy', 'Костюмы', 1, 1),
(2, NULL, 'halaty', 'Халаты', 2, 1),
(3, NULL, 'topy', 'Топы', 3, 1),
(4, NULL, 'bryuki', 'Брюки', 4, 1),
(5, NULL, 'tolstovki', 'Толстовки', 5, 1),
(6, NULL, 'shapochki', 'Шапочки', 6, 1),
(7, NULL, 'obuv', 'Обувь', 7, 1),
(8, NULL, 'aktsii', 'Акции', 8, 1);

-- Товары (топ продаж + каталог + новые поступления)
INSERT INTO `products` (`category_id`, `slug`, `sku`, `name`, `description`, `price`, `old_price`, `currency`, `stock_quantity`, `is_featured`, `is_new`, `is_active`, `sales_count`) VALUES
(1, 'zhenskiy-medicinskiy-kostyum-belyy', 'MED-001', 'Женский медицинский костюм', 'Качественный медицинский костюм для женщин', 90.00, NULL, 'BYN', 50, 1, 1, 1, 120),
(2, 'zhenskiy-medicinskiy-halat-siniy', 'MED-002', 'Женский медицинский халат', 'Стильный медицинский халат', 80.00, NULL, 'BYN', 45, 1, 1, 1, 95),
(1, 'zhenskiy-medicinskiy-kostyum-babochka', 'MED-003', 'Женский медицинский костюм', 'Костюм с бабочкой', 100.00, NULL, 'BYN', 30, 1, 1, 1, 78),
(7, 'kroksy-zhenskie', 'MED-004', 'Кроксы женские', 'Удобная медицинская обувь', 90.00, NULL, 'BYN', 60, 1, 1, 1, 85),
(1, 'medicinskiy-kostyum-siniy', 'MED-005', 'Медицинский костюм', 'Синний медицинский костюм', 95.00, NULL, 'BYN', 40, 0, 0, 1, 45),
(2, 'medicinskiy-halat-belyy', 'MED-006', 'Медицинский халат', 'Белый медицинский халат', 85.00, NULL, 'BYN', 35, 0, 0, 1, 52),
(3, 'topy', 'MED-007', 'Топы', 'Медицинские топы', 75.00, NULL, 'BYN', 70, 0, 0, 1, 38),
(4, 'medicinskiy-top', 'MED-008', 'Медицинский топ', 'Удобный медицинский топ', 65.00, NULL, 'BYN', 55, 0, 0, 1, 28),
(5, 'medicinskaya-tolstovka', 'MED-009', 'Медицинская толстовка', 'Теплая толстовка для медиков', 85.00, NULL, 'BYN', 25, 0, 0, 1, 15),
(6, 'medicinskaya-shapochka', 'MED-010', 'Медицинская шапочка', 'Одноразовая медицинская шапочка', 15.00, NULL, 'BYN', 100, 0, 0, 1, 62),
(7, 'medicinskaya-obuv', 'MED-011', 'Медицинская обувь', 'Удобная обувь для медиков', 70.00, NULL, 'BYN', 40, 0, 0, 1, 22),
(1, 'medicinskiy-kostyum-chernyy', 'MED-012', 'Медицинский костюм черный', 'Черный медицинский костюм премиум качества', 92.00, 110.00, 'BYN', 35, 1, 0, 1, 65),
(1, 'medicinskiy-kostyum-zelenyy', 'MED-013', 'Медицинский костюм зеленый', 'Зеленый медицинский костюм', 88.00, NULL, 'BYN', 42, 0, 1, 1, 48),
(2, 'medicinskiy-halat-chernyy', 'MED-014', 'Медицинский халат черный', 'Черный медицинский халат', 82.00, NULL, 'BYN', 38, 0, 1, 1, 55),
(2, 'medicinskiy-halat-zelenyy', 'MED-015', 'Медицинский халат зеленый', 'Зеленый медицинский халат со скидкой', 79.00, 95.00, 'BYN', 40, 1, 0, 1, 72),
(2, 'medicinskiy-halat-rozovyy', 'MED-016', 'Медицинский халат розовый', 'Розовый медицинский халат', 83.00, NULL, 'BYN', 28, 0, 1, 1, 41),
(3, 'medicinskiy-top-belyy', 'MED-017', 'Медицинский топ белый', 'Белый медицинский топ', 68.00, NULL, 'BYN', 65, 0, 0, 1, 33),
(3, 'medicinskiy-top-siniy', 'MED-018', 'Медицинский топ синий', 'Синий медицинский топ', 72.00, NULL, 'BYN', 58, 0, 0, 1, 29),
(3, 'medicinskiy-top-chernyy', 'MED-019', 'Медицинский топ черный', 'Черный медицинский топ', 71.00, NULL, 'BYN', 52, 0, 0, 1, 26),
(4, 'medicinskie-bryuki-belye', 'MED-020', 'Медицинские брюки белые', 'Белые медицинские брюки', 78.00, NULL, 'BYN', 48, 0, 0, 1, 34),
(4, 'medicinskie-bryuki-chernye', 'MED-021', 'Медицинские брюки черные', 'Черные медицинские брюки', 79.00, NULL, 'BYN', 45, 0, 0, 1, 31),
(4, 'medicinskie-bryuki-sinie', 'MED-022', 'Медицинские брюки синие', 'Синие медицинские брюки', 77.00, NULL, 'BYN', 50, 0, 0, 1, 27),
(5, 'medicinskaya-tolstovka-siniy', 'MED-023', 'Медицинская толстовка синяя', 'Синяя медицинская толстовка', 88.00, NULL, 'BYN', 30, 0, 1, 1, 19),
(5, 'medicinskaya-tolstovka-chernyy', 'MED-024', 'Медицинская толстовка черная', 'Черная медицинская толстовка', 89.00, NULL, 'BYN', 28, 0, 0, 1, 16),
(5, 'medicinskaya-tolstovka-belyy', 'MED-025', 'Медицинская толстовка белая', 'Белая медицинская толстовка', 87.00, NULL, 'BYN', 32, 0, 0, 1, 14),
(6, 'medicinskaya-shapochka-belyy', 'MED-026', 'Медицинская шапочка белая', 'Белая медицинская шапочка', 16.00, NULL, 'BYN', 95, 0, 0, 1, 58),
(6, 'medicinskaya-shapochka-chernyy', 'MED-027', 'Медицинская шапочка черная', 'Черная медицинская шапочка', 16.50, NULL, 'BYN', 88, 0, 0, 1, 51),
(6, 'medicinskaya-shapochka-siniy', 'MED-028', 'Медицинская шапочка синяя', 'Синяя медицинская шапочка', 15.50, NULL, 'BYN', 92, 0, 0, 1, 47),
(7, 'medicinskie-tufli-belye', 'MED-029', 'Медицинские туфли белые', 'Белые медицинские туфли', 75.00, NULL, 'BYN', 35, 0, 1, 1, 25),
(7, 'medicinskie-tufli-chernye', 'MED-030', 'Медицинские туфли черные', 'Черные медицинские туфли', 76.00, NULL, 'BYN', 38, 0, 0, 1, 23),
(7, 'medicinskie-botinki', 'MED-031', 'Медицинские ботинки', 'Удобные медицинские ботинки', 82.00, NULL, 'BYN', 25, 0, 0, 1, 18),
(1, 'medicinskiy-kostyum-uniseks', 'MED-032', 'Медицинский костюм унисекс', 'Универсальный медицинский костюм', 95.00, NULL, 'BYN', 33, 0, 1, 1, 42),
(2, 'medicinskiy-halat-uniseks', 'MED-033', 'Медицинский халат унисекс', 'Универсальный медицинский халат', 84.00, NULL, 'BYN', 36, 0, 0, 1, 39),
(8, 'medicinskiy-kostyum-aktsiya', 'MED-034', 'Медицинский костюм акция', 'Медицинский костюм по специальной цене', 75.00, 95.00, 'BYN', 20, 1, 0, 1, 88),
(8, 'medicinskiy-halat-aktsiya', 'MED-035', 'Медицинский халат акция', 'Медицинский халат по специальной цене', 65.00, 85.00, 'BYN', 18, 1, 0, 1, 76);

-- Изображения товаров (пути соответствуют папке images)
INSERT INTO `product_images` (`product_id`, `path`, `alt`, `sort_order`, `is_main`) VALUES
(1, 'images/белыйхалат.png', 'Женский медицинский костюм', 0, 1),
(1, 'images/белыйхалатНовый.png', 'Женский медицинский костюм - вид 2', 1, 0),
(2, 'images/синийхалат.png', 'Женский медицинский халат', 0, 1),
(2, 'images/синийхалатНовинка.png', 'Женский медицинский халат - вид 2', 1, 0),
(3, 'images/халатбабочка.png', 'Женский медицинский костюм', 0, 1),
(3, 'images/халатбабочкаНовый.png', 'Женский медицинский костюм - вид 2', 1, 0),
(4, 'images/кроксы.png', 'Кроксы женские', 0, 1),
(4, 'images/кроксыНовый.png', 'Кроксы женские - вид 2', 1, 0),
(5, 'images/синий.png', 'Медицинский костюм', 0, 1),
(6, 'images/белый.png', 'Медицинский халат', 0, 1),
(7, 'images/черный.png', 'Топы', 0, 1),
(8, 'images/брюки.png', 'Медицинский топ', 0, 1),
(9, 'images/толстовки.png', 'Медицинская толстовка', 0, 1),
(10, 'images/шапки.png', 'Медицинская шапочка', 0, 1),
(11, 'images/кроксы1.png', 'Медицинская обувь', 0, 1),
(12, 'images/синий.png', 'Медицинский костюм черный', 0, 1),
(13, 'images/белыйхалат.png', 'Медицинский костюм зеленый', 0, 1),
(14, 'images/синийхалат.png', 'Медицинский халат черный', 0, 1),
(15, 'images/синийхалатНовинка.png', 'Медицинский халат зеленый', 0, 1),
(16, 'images/халатбабочка.png', 'Медицинский халат розовый', 0, 1),
(17, 'images/белый.png', 'Медицинский топ белый', 0, 1),
(18, 'images/синий.png', 'Медицинский топ синий', 0, 1),
(19, 'images/черный.png', 'Медицинский топ черный', 0, 1),
(20, 'images/брюки.png', 'Медицинские брюки белые', 0, 1),
(21, 'images/брюки.png', 'Медицинские брюки черные', 0, 1),
(22, 'images/брюки.png', 'Медицинские брюки синие', 0, 1),
(23, 'images/толстовки.png', 'Медицинская толстовка синяя', 0, 1),
(24, 'images/толстовки.png', 'Медицинская толстовка черная', 0, 1),
(25, 'images/толстовки.png', 'Медицинская толстовка белая', 0, 1),
(26, 'images/шапки.png', 'Медицинская шапочка белая', 0, 1),
(27, 'images/шапки.png', 'Медицинская шапочка черная', 0, 1),
(28, 'images/шапки.png', 'Медицинская шапочка синяя', 0, 1),
(29, 'images/кроксы.png', 'Медицинские туфли белые', 0, 1),
(30, 'images/кроксы1.png', 'Медицинские туфли черные', 0, 1),
(31, 'images/кроксыНовый.png', 'Медицинские ботинки', 0, 1),
(32, 'images/белыйхалатНовый.png', 'Медицинский костюм унисекс', 0, 1),
(33, 'images/халатбабочкаНовый.png', 'Медицинский халат унисекс', 0, 1),
(34, 'images/синий.png', 'Медицинский костюм акция', 0, 1),
(35, 'images/синийхалат.png', 'Медицинский халат акция', 0, 1);

-- Баннеры слайдера
INSERT INTO `banners` (`image_path`, `link`, `title`, `sort_order`, `is_active`) VALUES
('images/slaid1.png', NULL, 'Баннер 1', 1, 1),
('images/slaid2.png', NULL, 'Баннер 2', 2, 1),
('images/slaid3.png', NULL, 'Баннер 3', 3, 1);

-- Магазин (блок "Наш магазин в Гродно")
INSERT INTO `shops` (`name`, `address`, `phone`, `work_hours`, `map_url`, `image_path`, `sort_order`, `is_active`) VALUES
('MedForma Гродно', 'г. Гродно, ул. Советская, 1', '+375 (152) 72-00-00', 'Ежедневно с 10:00 до 20:00', 'https://maps.google.com/?q=Гродно', 'images/место.png', 1, 1);

-- Социальные сети (из футера)
INSERT INTO `social_links` (`platform`, `url`, `icon`, `sort_order`, `is_active`) VALUES
('instagram', 'https://instagram.com/medforma', 'fa-brands fa-instagram', 1, 1),
('facebook', 'https://facebook.com/medforma', 'fa-brands fa-facebook', 2, 1),
('viber', 'https://viber.com/medforma', 'fa-brands fa-viber', 3, 1),
('telegram', 'https://t.me/medforma', 'fa-brands fa-telegram', 4, 1),
('whatsapp', 'https://wa.me/380671983377', 'fa-brands fa-square-whatsapp', 5, 1);

-- Информационные страницы (из футера)
INSERT INTO `pages` (`slug`, `title`, `sort_order`, `is_active`) VALUES
('dostavka-i-oplata', 'Доставка и оплата', 1, 1),
('garantiya-i-vozvrat', 'Гарантия и возврат', 2, 1),
('korporativnym-klientam', 'Корпоративным клиентам', 3, 1),
('o-nas', 'О нас', 4, 1),
('kontakty', 'Контакты', 5, 1),
('politika-konfidencialnosti', 'Политика конфиденциальности', 6, 1),
('dogovor-oferty', 'Договор оферты', 7, 1);

-- Настройки сайта
INSERT INTO `settings` (`key`, `value`, `type`, `group`) VALUES
('site_name', 'MedForma', 'string', 'general'),
('site_phone', '+38 (067) 198-33-77', 'string', 'contacts'),
('site_phone_header', '+375 (29) 53-28-557', 'string', 'contacts'),
('site_email', 'info@medforma.ua', 'string', 'contacts'),
('default_currency', 'BYN', 'string', 'general'),
('free_shipping_min', '50', 'integer', 'shipping'),
('cookie_text', 'Мы используем cookie для улучшения работы сайта', 'text', 'general');

-- Настройки акции (таймер на главной)
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('promo_enabled', '1'),
('promo_text', 'Акция заканчивается через:'),
('promo_end_time', '2026-12-31T23:59');
