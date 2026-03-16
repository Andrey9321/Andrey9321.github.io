-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Мар 16 2026 г., 23:07
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `medforma`
--

-- --------------------------------------------------------

--
-- Структура таблицы `banners`
--

CREATE TABLE `banners` (
  `id` int(10) UNSIGNED NOT NULL,
  `image_path` varchar(500) NOT NULL,
  `link` varchar(500) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `sort_order` tinyint(3) UNSIGNED DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `banners`
--

INSERT INTO `banners` (`id`, `image_path`, `link`, `title`, `sort_order`, `is_active`, `start_date`, `end_date`, `created_at`, `updated_at`) VALUES
(1, 'images/slaid1.png', NULL, 'Баннер 1', 1, 1, NULL, NULL, '2026-02-08 18:04:42', '2026-02-08 18:04:42'),
(2, 'images/slaid2.png', NULL, 'Баннер 2', 2, 1, NULL, NULL, '2026-02-08 18:04:42', '2026-02-08 18:04:42'),
(3, 'images/slaid3.png', NULL, 'Баннер 3', 3, 1, NULL, NULL, '2026-02-08 18:04:42', '2026-02-08 18:04:42');

-- --------------------------------------------------------

--
-- Структура таблицы `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `cart_session_id` varchar(64) NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `variant_id` int(10) UNSIGNED DEFAULT NULL,
  `size` varchar(50) DEFAULT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_session_id`, `product_id`, `variant_id`, `size`, `quantity`, `price`, `created_at`) VALUES
(5, 'user_1', 11, NULL, NULL, 1, 700.00, '2026-02-09 07:54:14');

-- --------------------------------------------------------

--
-- Структура таблицы `cart_sessions`
--

CREATE TABLE `cart_sessions` (
  `id` varchar(64) NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `cart_sessions`
--

INSERT INTO `cart_sessions` (`id`, `user_id`, `created_at`, `updated_at`) VALUES
('user_1', NULL, '2026-02-08 18:48:24', '2026-02-08 18:48:24'),
('user_2', 2, '2026-02-09 08:00:15', '2026-02-09 08:00:15'),
('user_3', 3, '2026-02-09 08:59:09', '2026-02-09 08:59:09'),
('user_4', 4, '2026-02-11 09:09:27', '2026-02-11 09:09:27'),
('user_5', 5, '2026-02-12 10:03:39', '2026-02-12 10:03:39');

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL,
  `slug` varchar(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `sort_order` tinyint(3) UNSIGNED DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `slug`, `name`, `meta_title`, `meta_description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, 'kostyumy', 'Костюмы', NULL, NULL, 1, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24'),
(2, NULL, 'halaty', 'Халаты', NULL, NULL, 2, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24'),
(3, NULL, 'topy', 'Топы', NULL, NULL, 3, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24'),
(4, NULL, 'bryuki', 'Брюки', NULL, NULL, 4, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24'),
(5, NULL, 'tolstovki', 'Толстовки', NULL, NULL, 5, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24'),
(6, NULL, 'shapochki', 'Шапочки', NULL, NULL, 6, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24'),
(7, NULL, 'obuv', 'Обувь', NULL, NULL, 7, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24'),
(8, NULL, 'aktsii', 'Акции', NULL, NULL, 8, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24');

-- --------------------------------------------------------

--
-- Структура таблицы `feedback`
--

CREATE TABLE `feedback` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','replied','archived') DEFAULT 'new',
  `admin_reply` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `replied_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `feedback`
--

INSERT INTO `feedback` (`id`, `user_id`, `name`, `email`, `message`, `status`, `admin_reply`, `created_at`, `replied_at`) VALUES
(1, 2, 'ывавы', 'yrkandrey@gmail.com', 'asdfsa', 'new', NULL, '2026-02-09 19:10:07', NULL),
(2, 2, 'sdfds', 'mesarez229@gmail.com', 'dsfdsf', 'new', NULL, '2026-02-09 19:10:56', NULL),
(3, 2, 'dsfdsfds', 'sonyalyanova22@gmail.com', 'sdfdsfdsf', 'new', NULL, '2026-02-09 19:13:24', NULL),
(4, 4, 'петя', 'gamerrayx851@gmail.com', 'хуйня полня', 'new', NULL, '2026-02-11 09:11:12', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `order_number` varchar(50) NOT NULL,
  `status` enum('new','confirmed','processing','shipped','delivered','cancelled','refunded') DEFAULT 'new',
  `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `payment_method` enum('cash','card','online','cod','bank_transfer') DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `shipping_cost` decimal(10,2) DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `currency` varchar(3) DEFAULT 'UAH',
  `customer_name` varchar(200) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `shipping_address` text NOT NULL,
  `comment` text DEFAULT NULL,
  `admin_comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_number`, `status`, `payment_status`, `payment_method`, `subtotal`, `discount`, `shipping_cost`, `total`, `currency`, `customer_name`, `customer_email`, `customer_phone`, `shipping_address`, `comment`, `admin_comment`, `created_at`, `updated_at`) VALUES
(1, 2, 'ORD-20260209-6049', 'cancelled', 'pending', 'cash', 1000.00, 0.00, 0.00, 1000.00, 'UAH', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+375295328557', 'гродно советских пограничников 17', 'первый заказ', NULL, '2026-02-09 08:05:47', '2026-02-09 09:09:55'),
(2, 2, 'ORD-20260209-0025', 'delivered', 'pending', 'cash', 800.00, 0.00, 0.00, 800.00, 'UAH', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+375295328557', 'мчмсчмчс', NULL, NULL, '2026-02-09 08:07:58', '2026-02-09 09:09:51'),
(3, 2, 'ORD-20260209-7268', 'shipped', 'pending', 'cash', 800.00, 0.00, 0.00, 800.00, 'UAH', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+375295328557', 'влповадлп', NULL, NULL, '2026-02-09 08:22:37', '2026-02-09 09:09:43'),
(4, 2, 'ORD-20260209-9264', 'processing', 'pending', 'cash', 800.00, 0.00, 0.00, 800.00, 'UAH', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+375295328557', 'вапвыа', NULL, NULL, '2026-02-09 08:33:41', '2026-02-09 09:09:34'),
(5, 2, 'ORD-20260209-0899', 'confirmed', 'pending', 'cash', 1000.00, 0.00, 0.00, 1000.00, 'UAH', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+375295328557', 'sdfdsfds', 'jec', NULL, '2026-02-09 08:40:24', '2026-02-09 09:09:29'),
(6, 2, 'ORD-20260209-7118', 'delivered', 'pending', 'cash', 800.00, 0.00, 0.00, 800.00, 'UAH', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+375295328557', 'выавыаыв', NULL, NULL, '2026-02-09 10:08:08', '2026-02-12 13:21:58'),
(7, 4, 'ORD-20260211-7856', 'cancelled', 'pending', 'cash', 800.00, 0.00, 0.00, 800.00, 'UAH', 'Петя Петько', 'gamerrayx851@gmail.com', '+375295328557', 'gtkn', NULL, NULL, '2026-02-11 09:10:01', '2026-02-11 13:32:03'),
(8, 2, 'ORD-20260211-3616', 'delivered', 'pending', 'cash', 800.00, 0.00, 0.00, 800.00, 'UAH', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+345564654', 'вавы', NULL, NULL, '2026-02-11 13:32:55', '2026-02-12 13:22:38'),
(9, 2, 'ORD-20260212-0658', 'shipped', 'pending', 'cash', 800.00, 0.00, 0.00, 800.00, 'UAH', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+375295328557', 'выавы', NULL, NULL, '2026-02-12 09:18:09', '2026-02-15 22:02:02'),
(10, 5, 'ORD-20260212-8456', 'confirmed', 'pending', 'cash', 800.00, 0.00, 0.00, 800.00, 'UAH', 'Михаил Онисько', 'mesarez229@gmail.com', '+375295328557', 'Гродно', NULL, NULL, '2026-02-12 10:05:05', '2026-02-15 22:01:55'),
(11, 4, 'ORD-20260212-9708', 'shipped', 'pending', 'card', 1199.00, 0.00, 0.00, 1199.00, 'UAH', 'Петя Петько', 'gamerrayx851@gmail.com', '+375255447891', 'Вильнюс', 'Срочно', NULL, '2026-02-12 13:07:58', '2026-02-12 13:21:50'),
(12, 4, 'ORD-20260212-0588', 'delivered', 'pending', 'cash', 999999.00, 0.00, 0.00, 999999.00, 'UAH', 'Петя Петько', 'gamerrayx851@gmail.com', '+375259015858', 'Сочи', NULL, NULL, '2026-02-12 13:10:58', '2026-02-12 13:21:41'),
(13, 2, 'ORD-20260216-3665', 'shipped', 'pending', 'cash', 1199.00, 0.00, 0.00, 1199.00, 'UAH', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+3752295328557', 'лондон', NULL, NULL, '2026-02-15 22:13:35', '2026-02-15 22:19:24'),
(14, 2, 'ORD-20260216-5863', 'shipped', 'pending', 'cash', 850.00, 0.00, 0.00, 850.00, 'UAH', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+3752295328557', 'бортм', NULL, NULL, '2026-02-15 22:15:40', '2026-02-15 22:19:37'),
(15, 2, 'ORD-20260216-2304', 'cancelled', 'pending', 'cash', 850.00, 0.00, 0.00, 850.00, 'UAH', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+3752295328557', 'лл', NULL, NULL, '2026-02-15 22:18:11', '2026-02-15 22:19:51'),
(16, 5, 'ORD-20260216-2853', 'new', 'pending', 'cash', 800.00, 0.00, 0.00, 800.00, 'UAH', 'Михаил Онисько', 'mesarez229@gmail.com', '+375295328557', 'дд', NULL, NULL, '2026-02-16 06:17:40', '2026-02-16 06:17:40'),
(17, 2, 'ORD-20260216-2910', 'new', 'pending', 'cash', 800.00, 0.00, 0.00, 800.00, 'UAH', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+3752295328557', 'ддд', NULL, NULL, '2026-02-16 06:23:24', '2026-02-16 06:23:24'),
(18, 2, 'ORD-20260216-5890', 'new', 'pending', 'cash', 800.00, 0.00, 0.00, 800.00, 'UAH', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+3752295328557', 'Гродно', NULL, NULL, '2026-02-16 07:04:02', '2026-02-16 07:04:02'),
(19, 2, 'ORD-20260226-8413', 'delivered', 'pending', 'cash', 1650.00, 0.00, 0.00, 1650.00, 'UAH', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+3752295328557', 'Гродно', NULL, NULL, '2026-02-26 06:41:52', '2026-02-26 06:42:54'),
(20, 2, 'ORD-20260302-5686', 'new', 'pending', 'cash', 150.00, 0.00, 0.00, 150.00, 'BYN', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+3752295328557', 'Гродно', NULL, NULL, '2026-03-02 10:21:27', '2026-03-02 10:21:27'),
(21, 2, 'ORD-20260304-5370', 'new', 'pending', 'cash', 85.00, 0.00, 0.00, 85.00, 'BYN', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+3752295328557', 'н', NULL, NULL, '2026-03-03 21:25:58', '2026-03-03 21:25:58'),
(22, 2, 'ORD-20260304-5089', 'new', 'pending', 'cash', 85.00, 0.00, 0.00, 85.00, 'BYN', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+3752295328557', 'р', NULL, NULL, '2026-03-03 21:52:36', '2026-03-03 21:52:36'),
(23, 2, 'ORD-20260304-4433', 'new', 'pending', 'cash', 80.00, 0.00, 0.00, 80.00, 'BYN', 'Андрей Юркевич', 'yrkandrey@gmail.com', '+3752295328557', 'ГРодно', 'Осторожно', NULL, '2026-03-04 11:21:24', '2026-03-04 11:21:24');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `variant_id` int(10) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_sku` varchar(50) DEFAULT NULL,
  `size` varchar(50) DEFAULT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `variant_id`, `product_name`, `product_sku`, `size`, `quantity`, `price`, `total`) VALUES
(1, 1, 3, NULL, 'Женский медицинский костюм', 'MED-003', NULL, 1, 1000.00, 1000.00),
(2, 2, 2, NULL, 'Женский медицинский халат', 'MED-002', NULL, 1, 800.00, 800.00),
(3, 3, 2, NULL, 'Женский медицинский халат', 'MED-002', NULL, 1, 800.00, 800.00),
(4, 4, 2, NULL, 'Женский медицинский халат', 'MED-002', NULL, 1, 800.00, 800.00),
(5, 5, 3, NULL, 'Женский медицинский костюм', 'MED-003', NULL, 1, 1000.00, 1000.00),
(6, 6, 2, NULL, 'Женский медицинский халат', 'MED-002', NULL, 1, 800.00, 800.00),
(7, 7, 2, NULL, 'Медицинский халат', 'MED-002', NULL, 1, 800.00, 800.00),
(8, 8, 2, NULL, 'Медицинский халат', 'MED-002', NULL, 1, 800.00, 800.00),
(9, 9, 2, NULL, 'Медицинский халат', 'MED-002', NULL, 1, 800.00, 800.00),
(10, 10, 2, NULL, 'Медицинский халат', 'MED-002', NULL, 1, 800.00, 800.00),
(11, 11, 19, NULL, 'Медицинский костюм', 'MED-018', NULL, 1, 1199.00, 1199.00),
(12, 12, 11, NULL, 'Медицинская обувь', 'MED-011', NULL, 1, 999999.00, 999999.00),
(13, 13, 19, NULL, 'Медицинский костюм', 'MED-018', 'XXL', 1, 1199.00, 1199.00),
(14, 14, 6, NULL, 'Медицинский халат', 'MED-006', 'S', 1, 850.00, 850.00),
(15, 15, 6, NULL, 'Медицинский халат', 'MED-006', '', 1, 850.00, 850.00),
(16, 16, 2, NULL, 'Медицинский халат', 'MED-002', 'S', 1, 800.00, 800.00),
(17, 17, 2, NULL, 'Медицинский халат', 'MED-002', 'S', 1, 800.00, 800.00),
(18, 18, 2, NULL, 'Медицинский халат', 'MED-002', '', 1, 800.00, 800.00),
(19, 19, 2, NULL, 'Медицинский халат', 'MED-002', 'S', 1, 800.00, 800.00),
(20, 19, 9, NULL, 'Медицинская толстовка', 'MED-009', NULL, 1, 850.00, 850.00),
(21, 20, 10, NULL, 'Медицинская шапочка', 'MED-010', NULL, 1, 150.00, 150.00),
(22, 21, 6, NULL, 'Медицинский халат', 'MED-006', '', 1, 85.00, 85.00),
(23, 22, 9, NULL, 'Медицинская толстовка', 'MED-009', 'S', 1, 85.00, 85.00),
(24, 23, 2, NULL, 'Медицинский халат', 'MED-002', NULL, 1, 80.00, 80.00);

-- --------------------------------------------------------

--
-- Структура таблицы `pages`
--

CREATE TABLE `pages` (
  `id` int(10) UNSIGNED NOT NULL,
  `slug` varchar(100) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `sort_order` tinyint(3) UNSIGNED DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `pages`
--

INSERT INTO `pages` (`id`, `slug`, `title`, `content`, `meta_title`, `meta_description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'dostavka-i-oplata', 'Доставка и оплата', NULL, NULL, NULL, 1, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24'),
(2, 'garantiya-i-vozvrat', 'Гарантия и возврат', NULL, NULL, NULL, 2, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24'),
(3, 'korporativnym-klientam', 'Корпоративным клиентам', NULL, NULL, NULL, 3, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24'),
(4, 'o-nas', 'О нас', NULL, NULL, NULL, 4, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24'),
(5, 'kontakty', 'Контакты', NULL, NULL, NULL, 5, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24'),
(6, 'politika-konfidencialnosti', 'Политика конфиденциальности', NULL, NULL, NULL, 6, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24'),
(7, 'dogovor-oferty', 'Договор оферты', NULL, NULL, NULL, 7, 1, '2026-02-08 18:04:42', '2026-02-09 07:20:24');

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `size_chart_id` int(10) UNSIGNED DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `currency` varchar(3) DEFAULT 'UAH',
  `stock_quantity` int(10) UNSIGNED DEFAULT 0,
  `is_in_stock` tinyint(1) DEFAULT 1,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_new` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `sales_count` int(10) UNSIGNED DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `category_id`, `size_chart_id`, `slug`, `sku`, `name`, `description`, `meta_title`, `meta_description`, `price`, `old_price`, `currency`, `stock_quantity`, `is_in_stock`, `is_featured`, `is_new`, `is_active`, `sales_count`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'zhenskiy-medicinskiy-kostyum-belyy', 'MED-001', 'Медицинский костюм', 'Качественный медицинский костюм для женщин', NULL, NULL, 90.00, NULL, 'UAH', 50, 1, 0, 0, 1, 120, '2026-02-08 18:04:42', '2026-03-02 10:30:38'),
(2, 2, NULL, 'W-medicinskiy-halat-siniy', 'MED-002', 'Медицинский халат', 'Стильный медицинский халат', NULL, NULL, 80.00, NULL, 'UAH', 45, 1, 0, 0, 1, 95, '2026-02-08 18:04:42', '2026-03-02 10:30:38'),
(3, 1, NULL, 'zhenskiy-medicinskiy-kostyum-babochka', 'MED-003', 'Медицинский костюм', 'Костюм с бабочкой', NULL, NULL, 100.00, NULL, 'UAH', 30, 1, 0, 0, 1, 78, '2026-02-08 18:04:42', '2026-03-02 10:30:38'),
(4, 7, NULL, 'kroksy-zhenskie', 'MED-004', 'Кроксы женские', 'Удобная медицинская обувь', NULL, NULL, 90.00, NULL, 'UAH', 60, 1, 0, 0, 1, 85, '2026-02-08 18:04:42', '2026-03-02 10:30:38'),
(5, 1, NULL, 'W-medicinskiy-kostyum-blue-black', 'MED-005', 'Медицинский костюм', 'Синний медицинский костюм', NULL, NULL, 95.00, NULL, 'UAH', 40, 1, 0, 0, 1, 45, '2026-02-08 18:04:42', '2026-03-02 10:30:38'),
(6, 2, NULL, 'medicinskiy-halat-belyy', 'MED-006', 'Медицинский халат', 'Белый медицинский халат', NULL, NULL, 85.00, NULL, 'UAH', 35, 1, 1, 0, 1, 52, '2026-02-08 18:04:42', '2026-03-02 10:30:38'),
(7, 3, NULL, 'topy', 'MED-007', 'Топы', 'Медицинские топы', NULL, NULL, 75.00, NULL, 'UAH', 70, 1, 0, 0, 1, 38, '2026-02-08 18:04:42', '2026-03-02 10:30:38'),
(8, 4, NULL, 'medicinskiy-top', 'MED-008', 'Медицинский топ', 'Удобный медицинский топ', NULL, NULL, 65.00, NULL, 'UAH', 55, 1, 0, 0, 1, 28, '2026-02-08 18:04:42', '2026-03-02 10:30:38'),
(9, 5, NULL, 'medicinskaya-tolstovka', 'MED-009', 'Медицинская толстовка', 'Теплая толстовка для медиков', NULL, NULL, 85.00, NULL, 'UAH', 25, 1, 1, 0, 1, 15, '2026-02-08 18:04:42', '2026-03-02 10:30:38'),
(10, 6, NULL, 'medicinskaya-shapochka', 'MED-010', 'Медицинская шапочка', 'Одноразовая медицинская шапочка', NULL, NULL, 15.00, NULL, 'UAH', 100, 1, 1, 0, 1, 62, '2026-02-08 18:04:42', '2026-03-02 10:30:38'),
(11, 7, NULL, 'medicinskaya-obuv', 'MED-011', 'Медицинская обувь', 'Удобная обувь для медиков', NULL, NULL, 99999.90, 75.00, 'UAH', 40, 1, 0, 0, 1, 22, '2026-02-08 18:04:42', '2026-03-02 10:30:38'),
(12, 1, NULL, 'W-medicinskiy-kostyum-siniy', 'MED-012', 'Медицинский костюм', 'Качественный медицинский костюм', NULL, NULL, 75.85, NULL, 'UAH', 72, 1, 0, 1, 1, 0, '2026-02-09 19:18:51', '2026-03-02 10:30:38'),
(13, 3, NULL, 'top-roz', 'MED-013', 'Топы', 'Медицинский топ', NULL, NULL, 80.00, NULL, 'UAH', 20, 1, 0, 0, 1, 0, '2026-02-10 06:55:15', '2026-03-02 10:30:38'),
(14, 3, NULL, 'top-black-blue', 'MED-014', 'Топы', 'Медицинский топ с рисунком', NULL, NULL, 65.00, 74.90, 'UAH', 36, 1, 0, 0, 1, 0, '2026-02-10 06:57:14', '2026-03-02 10:30:38'),
(15, 3, NULL, 'top-black', 'MED-015', 'Топы', 'Медицинский топ с красивым рисунком', NULL, NULL, 79.90, NULL, 'UAH', 23, 1, 1, 0, 1, 0, '2026-02-10 07:01:08', '2026-03-02 10:30:38'),
(17, 3, NULL, 'top-blue-shapka', 'MED-016', 'Топы', 'Медицинский топ в комплекте с шапочкой с красивым рисунком', NULL, NULL, 92.90, NULL, 'UAH', 27, 1, 1, 0, 1, 0, '2026-02-10 07:04:49', '2026-03-02 10:30:38'),
(18, 3, NULL, 'top-black-red-heart', 'MED-017', 'Топы', 'Красивый медицинский топ с рисунком в виде сердечек', NULL, NULL, 84.90, NULL, 'UAH', 34, 1, 0, 1, 1, 0, '2026-02-10 07:07:24', '2026-03-02 10:30:38'),
(19, 1, NULL, 'medicinskiy-kostyum-M-white', 'MED-018', 'Медицинский костюм', 'Мужской медицинский костюм с веселым рисунком', NULL, NULL, 119.90, 130.00, 'UAH', 12, 1, 0, 1, 1, 0, '2026-02-10 07:18:24', '2026-03-02 10:30:38'),
(20, 1, NULL, 'medicinskiy-kostyum-brown', 'MED-019', 'Медицинский костюм', 'Медицинский костюм в коричневом цвете', NULL, NULL, 100.00, NULL, 'UAH', 24, 1, 0, 0, 1, 0, '2026-02-10 07:19:46', '2026-03-02 10:30:38'),
(21, 1, NULL, 'medicinskiy-kostyum-M-brown', 'MED-020', 'Медицинский костюм', 'Мужской медицинский костюм коричневого цвета', NULL, NULL, 115.00, NULL, 'UAH', 30, 1, 1, 0, 1, 0, '2026-02-10 07:21:56', '2026-03-02 10:30:38'),
(22, 1, NULL, 'medicinskiy-kostyum-pinck-gray', 'MED-021', 'Медицинский костюм', 'Медицинский костюм розовый верх и серый низ', NULL, NULL, 90.00, NULL, 'UAH', 36, 1, 0, 0, 1, 0, '2026-02-10 07:24:05', '2026-03-02 10:30:38'),
(23, 1, NULL, 'medicinskiy-kostyum-M-blue', 'MED-022', 'Медицинский костюм', 'Мужской медицинский костюм темно синего цвета', NULL, NULL, 120.00, NULL, 'UAH', 28, 1, 0, 1, 1, 0, '2026-02-10 07:25:26', '2026-03-02 10:30:38'),
(24, 1, NULL, 'medicinskiy-kostyum-blue', 'MED-023', 'Медицинский костюм', 'Медицинский костюм в темно синем цвете', NULL, NULL, 105.00, NULL, 'UAH', 20, 1, 0, 0, 1, 0, '2026-02-10 07:26:34', '2026-03-02 10:30:38'),
(25, 1, NULL, 'medicinskiy-kostyum-black', 'MED-024', 'Медицинский костюм', 'Медицинский костюм в черном цвете', NULL, NULL, 80.00, 100.00, 'UAH', 10, 1, 0, 0, 1, 0, '2026-02-10 07:27:59', '2026-03-02 10:30:38'),
(26, 1, NULL, 'medicinskiy-kostyum-M-green', 'MED-025', 'Медицинский костюм', 'Костюм медицинский мужской в зеленом цвете', NULL, NULL, 150.00, NULL, 'UAH', 15, 1, 0, 1, 1, 0, '2026-02-10 07:30:21', '2026-03-02 10:30:38'),
(27, 2, NULL, 'M-medicinskiy-halat-siniy', 'MED-026', 'Медицинский халат', 'Мужской медицинский халат белого цвета', NULL, NULL, 90.00, 100.00, 'UAH', 34, 1, 0, 0, 1, 0, '2026-02-10 07:40:14', '2026-03-02 10:30:38'),
(28, 2, NULL, 'W-medicinskiy-halat-white', 'MED-027', 'Медицинский халат', 'Женский медицинский халат', NULL, NULL, 90.00, NULL, 'UAH', 20, 1, 0, 1, 1, 0, '2026-02-10 07:42:00', '2026-03-02 10:30:38'),
(29, 2, NULL, 'W-medicinskiy-halat-purple', 'MED-028', 'Медицинский халат', 'Женский медицинский халат фиолетового цвета', NULL, NULL, 75.00, 80.00, 'UAH', 17, 1, 0, 0, 1, 0, '2026-02-10 07:43:48', '2026-03-02 10:30:38'),
(30, 2, NULL, 'W-medicinskiy-halat-white-red', 'MED-029', 'Медицинский халат', 'Медицинский костюм женский, белого цвета с красными пуговицами', NULL, NULL, 99.99, 100.00, 'UAH', 19, 1, 1, 1, 1, 0, '2026-02-10 07:46:48', '2026-03-02 10:30:38'),
(31, 2, NULL, 'M-medicinskiy-halat-blue', 'MED-030', 'Медицинский халат', 'Мужской медицинский халат голубого цвета', NULL, NULL, 75.00, NULL, 'UAH', 13, 1, 1, 0, 1, 0, '2026-02-10 07:48:23', '2026-03-02 10:30:38'),
(32, 2, NULL, 'W-medicinskiy-halat-white-purple', 'MED-031', 'Медицинский халат', 'Женский медицинский халат светло фиолетового цвета', NULL, NULL, 70.00, NULL, 'UAH', 20, 1, 0, 0, 1, 0, '2026-02-10 07:50:12', '2026-03-02 10:30:38'),
(33, 2, NULL, 'W-medicinskiy-halat-white-pinck', 'MED-032', 'Медицинский халат', 'Женский медицинский халат в розовом цвете', NULL, NULL, 100.00, NULL, 'UAH', 20, 1, 0, 1, 1, 0, '2026-02-10 07:53:55', '2026-03-02 10:30:38');

-- --------------------------------------------------------

--
-- Структура таблицы `product_images`
--

CREATE TABLE `product_images` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `path` varchar(500) NOT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `sort_order` tinyint(3) UNSIGNED DEFAULT 0,
  `is_main` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `path`, `alt`, `sort_order`, `is_main`, `created_at`) VALUES
(1, 1, 'images/белыйхалат.png', 'Женский медицинский костюм', 0, 1, '2026-02-08 18:04:42'),
(2, 1, 'images/белыйхалатНовый.png', 'Женский медицинский костюм - вид 2', 1, 0, '2026-02-08 18:04:42'),
(3, 2, 'images/синийхалат.png', 'Женский медицинский халат', 0, 1, '2026-02-08 18:04:42'),
(4, 2, 'images/синийхалатНовинка.png', 'Женский медицинский халат - вид 2', 1, 0, '2026-02-08 18:04:42'),
(5, 3, 'images/халатбабочка.png', 'Женский медицинский костюм', 0, 1, '2026-02-08 18:04:42'),
(6, 3, 'images/халатбабочкаНовый.png', 'Женский медицинский костюм - вид 2', 1, 0, '2026-02-08 18:04:42'),
(7, 4, 'images/кроксы.png', 'Кроксы женские', 0, 1, '2026-02-08 18:04:42'),
(8, 4, 'images/кроксыНовый.png', 'Кроксы женские - вид 2', 1, 0, '2026-02-08 18:04:42'),
(9, 5, 'images/синий.png', 'Медицинский костюм', 0, 1, '2026-02-08 18:04:42'),
(10, 6, 'images/белый.png', 'Медицинский халат', 0, 1, '2026-02-08 18:04:42'),
(11, 7, 'images/черный.png', 'Топы', 0, 1, '2026-02-08 18:04:42'),
(12, 8, 'images/брюки.png', 'Медицинский топ', 0, 1, '2026-02-08 18:04:42'),
(13, 9, 'images/толстовки.png', 'Медицинская толстовка', 0, 1, '2026-02-08 18:04:42'),
(14, 10, 'images/шапки.png', 'Медицинская шапочка', 0, 1, '2026-02-08 18:04:42'),
(15, 11, 'images/кроксы1.png', 'Медицинская обувь', 0, 1, '2026-02-08 18:04:42'),
(16, 12, 'images/product-12-1770664731.png', 'Женский медицинский костюм тест', 0, 1, '2026-02-09 19:18:51'),
(17, 13, 'images/product-13-1770706515.jpg', 'Топы', 0, 1, '2026-02-10 06:55:15'),
(18, 14, 'images/product-14-1770706653.jpg', 'Топы', 0, 1, '2026-02-10 06:57:33'),
(19, 15, 'images/product-15-1770706868.jpg', 'Топы', 0, 1, '2026-02-10 07:01:08'),
(20, 17, 'images/product-17-1770707102.jpg', 'Топы', 0, 1, '2026-02-10 07:05:02'),
(21, 18, 'images/product-18-1770707244.jpg', 'Топы', 0, 1, '2026-02-10 07:07:24'),
(22, 19, 'images/product-19-1770707904.jpg', 'Медицинский костюм', 0, 1, '2026-02-10 07:18:24'),
(23, 20, 'images/product-20-1770707986.jpg', 'Медицинский костюм', 0, 1, '2026-02-10 07:19:46'),
(24, 21, 'images/product-21-1770708116.jpg', 'Медицинский костюм', 0, 1, '2026-02-10 07:21:56'),
(25, 22, 'images/product-22-1770708245.jpg', 'Медицинский костюм', 0, 1, '2026-02-10 07:24:05'),
(26, 23, 'images/product-23-1770708326.jpg', 'Медицинский костюм', 0, 1, '2026-02-10 07:25:26'),
(27, 24, 'images/product-24-1770708394.jpg', 'Медицинский костюм', 0, 1, '2026-02-10 07:26:34'),
(28, 25, 'images/product-25-1770708479.jpg', 'Медицинский костюм', 0, 1, '2026-02-10 07:27:59'),
(29, 26, 'images/product-26-1770708621.jpg', 'Медицинский костюм', 0, 1, '2026-02-10 07:30:21'),
(30, 27, 'images/product-27-1770709214.jpg', 'Медицинский халат', 0, 1, '2026-02-10 07:40:14'),
(31, 28, 'images/product-28-1770709320.jpg', 'Медицинский халат', 0, 1, '2026-02-10 07:42:00'),
(32, 29, 'images/product-29-1770709428.jpg', 'Медицинский халат', 0, 1, '2026-02-10 07:43:48'),
(33, 30, 'images/product-30-1770709608.jpg', 'Медицинский халат', 0, 1, '2026-02-10 07:46:48'),
(34, 31, 'images/product-31-1770709703.jpg', 'Медицинский халат', 0, 1, '2026-02-10 07:48:23'),
(35, 32, 'images/product-32-1770709812.jpg', 'Медицинский халат', 0, 1, '2026-02-10 07:50:12'),
(36, 33, 'images/product-33-1770710035.jpg', 'Медицинский халат', 0, 1, '2026-02-10 07:53:55');

-- --------------------------------------------------------

--
-- Структура таблицы `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `author_name` varchar(100) NOT NULL,
  `author_email` varchar(255) NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `content` text NOT NULL,
  `is_approved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Дамп данных таблицы `product_reviews`
--

INSERT INTO `product_reviews` (`id`, `product_id`, `user_id`, `author_name`, `author_email`, `rating`, `content`, `is_approved`, `created_at`) VALUES
(2, 2, 5, 'Михаил Онисько', '', 5, 'Отличное качество!!', 1, '2026-02-12 10:08:48'),
(3, 19, 4, 'Петя Петько', '', 5, 'Костю подошел, качество на высоком уровне, пришло все целое и довольно быстро. Продавцу респект!', 1, '2026-02-12 13:10:03'),
(4, 11, 4, 'Петя Петько', '', 1, 'Дороговато....', 1, '2026-02-12 13:11:16'),
(5, 6, 2, 'Андрей Юркевич', '', 5, 'Проверка', 1, '2026-03-02 22:31:27'),
(6, 6, NULL, 'Алеся', '', 4, 'Халаты хорошие', 1, '2026-03-03 21:22:59'),
(7, 6, 2, 'Андрей Юркевич', '', 5, 'Хороший товар', 1, '2026-03-04 11:22:24');

-- --------------------------------------------------------

--
-- Структура таблицы `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `type` enum('string','text','integer','boolean','json') DEFAULT 'string',
  `group` varchar(50) DEFAULT 'general',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `updated_at`) VALUES
(1, 'site_name', 'MedForma', 'string', 'general', '2026-02-08 18:04:42'),
(2, 'site_phone', '+375 (29) 777-77-77', 'string', 'contacts', '2026-02-18 20:24:30'),
(3, 'site_phone_header', '+375 (29) 777-77-77', 'string', 'contacts', '2026-02-18 20:24:27'),
(4, 'site_email', 'info@medforma.ua', 'string', 'contacts', '2026-02-08 18:04:42'),
(5, 'default_currency', 'UAH', 'string', 'general', '2026-02-08 18:04:42'),
(6, 'free_shipping_min', '1500', 'integer', 'shipping', '2026-02-08 18:04:42'),
(7, 'cookie_text', 'Мы используем cookie для улучшения работы сайта', 'text', 'general', '2026-02-08 18:04:42');

-- --------------------------------------------------------

--
-- Структура таблицы `shops`
--

CREATE TABLE `shops` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(500) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `work_hours` varchar(255) DEFAULT NULL,
  `map_url` varchar(500) DEFAULT NULL,
  `image_path` varchar(500) DEFAULT NULL,
  `sort_order` tinyint(3) UNSIGNED DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `shops`
--

INSERT INTO `shops` (`id`, `name`, `address`, `phone`, `email`, `work_hours`, `map_url`, `image_path`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'MedForma Киев', 'ТЦ \"Променада Центр\", вулиця Овруцька, 18', '+38 (067) 198-33-77', NULL, 'Ежедневно с 10:00 до 20:00', 'https://maps.app.goo.gl/exv3nHpZcYWPLr3D6', 'images/место.png', 1, 1, '2026-02-08 18:04:42', '2026-02-08 18:04:42');

-- --------------------------------------------------------

--
-- Структура таблицы `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `site_settings`
--

INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'promo_end_time', '2026-03-08T23:59', '2026-03-03 08:13:33'),
(2, 'promo_enabled', '1', '2026-02-13 12:05:53'),
(3, 'promo_text', 'Акция заканчивается через:', '2026-02-13 12:05:53');

-- --------------------------------------------------------

--
-- Структура таблицы `size_charts`
--

CREATE TABLE `size_charts` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL COMMENT 'Название размерной сетки (например, "Одежда", "Обувь")',
  `type` enum('clothing','shoes') NOT NULL DEFAULT 'clothing' COMMENT 'Тип размерной сетки',
  `chart_data` text NOT NULL COMMENT 'JSON данные размерной сетки',
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` tinyint(3) UNSIGNED DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `size_charts`
--

INSERT INTO `size_charts` (`id`, `category_id`, `name`, `type`, `chart_data`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Размерная сетка одежды (стандартная)', 'clothing', '{\"headers\":[\"Размер\",\"Обхват груди (см)\",\"Обхват талии (см)\",\"Обхват бедер (см)\"],\"rows\":[[\"XS\",\"84-88\",\"64-68\",\"88-92\"],[\"S\",\"88-92\",\"68-72\",\"92-96\"],[\"M\",\"92-96\",\"72-76\",\"96-100\"],[\"L\",\"96-100\",\"76-80\",\"100-104\"],[\"XL\",\"100-104\",\"80-84\",\"104-108\"],[\"XXL\",\"104-108\",\"84-88\",\"108-112\"]]}', 1, 1, '2026-02-12 13:27:42', '2026-02-12 13:27:42'),
(2, NULL, 'Размерная сетка обуви (стандартная)', 'shoes', '{\"headers\":[\"Размер EU\",\"Размер UK\",\"Размер US\",\"Длина стопы (см)\"],\"rows\":[[\"35\",\"3\",\"5\",\"22.5\"],[\"36\",\"3.5\",\"5.5\",\"23\"],[\"37\",\"4\",\"6\",\"23.5\"],[\"38\",\"5\",\"7\",\"24\"],[\"39\",\"5.5\",\"7.5\",\"24.5\"],[\"40\",\"6\",\"8\",\"25\"],[\"41\",\"7\",\"9\",\"25.5\"],[\"42\",\"7.5\",\"9.5\",\"26\"],[\"43\",\"8\",\"10\",\"26.5\"],[\"44\",\"9\",\"11\",\"27\"],[\"45\",\"9.5\",\"11.5\",\"27.5\"],[\"46\",\"10\",\"12\",\"28\"]]}', 1, 2, '2026-02-12 13:27:42', '2026-02-12 13:27:42');

-- --------------------------------------------------------

--
-- Структура таблицы `social_links`
--

CREATE TABLE `social_links` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `platform` varchar(50) NOT NULL,
  `url` varchar(500) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `sort_order` tinyint(3) UNSIGNED DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `social_links`
--

INSERT INTO `social_links` (`id`, `platform`, `url`, `icon`, `sort_order`, `is_active`) VALUES
(1, 'instagram', 'https://instagram.com/medforma', 'fa-brands fa-instagram', 1, 1),
(2, 'facebook', 'https://facebook.com/medforma', 'fa-brands fa-facebook', 2, 1),
(3, 'viber', 'https://viber.com/medforma', 'fa-brands fa-viber', 3, 1),
(4, 'telegram', 'https://t.me/medforma', 'fa-brands fa-telegram', 4, 1),
(5, 'whatsapp', 'https://wa.me/380671983377', 'fa-brands fa-square-whatsapp', 5, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('customer','manager','admin') DEFAULT 'customer',
  `is_active` tinyint(1) DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `email`, `password_hash`, `first_name`, `last_name`, `phone`, `role`, `is_active`, `email_verified_at`, `created_at`, `updated_at`) VALUES
(2, 'yrkandrey@gmail.com', '$2y$10$Stgztlj3lmxVLijPONAnR.u7aeO49pMnKuRpErrM/CbEPpNGoZ0Cu', 'Андрей', 'Юркевич', '+3752295328557', 'customer', 1, NULL, '2026-02-09 08:00:15', '2026-02-09 08:00:15'),
(3, 'admin@medforma.ua', '$2y$10$UeuCxxw6CTYi1enP6MuJQO4eOU5QU2n2JoyTl3fqB9HeQ75KVyvCO', 'Администратор', 'Системы', NULL, 'admin', 1, NULL, '2026-02-09 08:53:20', '2026-02-09 08:58:39'),
(4, 'gamerrayx851@gmail.com', '$2y$10$h06ccGz/5Wo8QcPDnCtQeesLCe4Zc2DyK8JpkNnDTVJmt.OnDgR92', 'Петя', 'Петько', '+375259015858', 'customer', 1, NULL, '2026-02-11 09:09:27', '2026-02-12 13:10:38'),
(5, 'mesarez229@gmail.com', '$2y$10$nZ.Nx1c5Lo8B.uQ6Cl.AoOXcy.j6jp39wJ9yzAvk39VVegdfS9hiK', 'Михаил', 'Онисько', '+375295328557', 'customer', 1, NULL, '2026-02-12 10:03:39', '2026-02-12 11:02:46');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_active` (`is_active`),
  ADD KEY `idx_dates` (`start_date`,`end_date`);

--
-- Индексы таблицы `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_cart_product_variant` (`cart_session_id`,`product_id`,`variant_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `variant_id` (`variant_id`);

--
-- Индексы таблицы `cart_sessions`
--
ALTER TABLE `cart_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_parent` (`parent_id`),
  ADD KEY `idx_slug` (`slug`);

--
-- Индексы таблицы `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_status` (`status`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_order_number` (`order_number`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created` (`created_at`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `variant_id` (`variant_id`),
  ADD KEY `idx_order` (`order_id`);

--
-- Индексы таблицы `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_slug` (`slug`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_featured` (`is_featured`),
  ADD KEY `idx_new` (`is_new`),
  ADD KEY `idx_sales` (`sales_count`),
  ADD KEY `idx_size_chart` (`size_chart_id`);

--
-- Индексы таблицы `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_product` (`product_id`);

--
-- Индексы таблицы `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_product` (`product_id`),
  ADD KEY `idx_approved` (`is_approved`);

--
-- Индексы таблицы `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key` (`key`);

--
-- Индексы таблицы `shops`
--
ALTER TABLE `shops`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Индексы таблицы `size_charts`
--
ALTER TABLE `size_charts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_type` (`type`);

--
-- Индексы таблицы `social_links`
--
ALTER TABLE `social_links`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `platform` (`platform`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT для таблицы `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT для таблицы `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT для таблицы `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `shops`
--
ALTER TABLE `shops`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `size_charts`
--
ALTER TABLE `size_charts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `social_links`
--
ALTER TABLE `social_links`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_session_id`) REFERENCES `cart_sessions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_3` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `cart_sessions`
--
ALTER TABLE `cart_sessions`
  ADD CONSTRAINT `cart_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `order_items_ibfk_3` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_product_size_chart` FOREIGN KEY (`size_chart_id`) REFERENCES `size_charts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Ограничения внешнего ключа таблицы `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `product_reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `size_charts`
--
ALTER TABLE `size_charts`
  ADD CONSTRAINT `size_charts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
