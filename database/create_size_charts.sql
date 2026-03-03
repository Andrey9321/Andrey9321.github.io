-- Создание таблицы для размерных сеток
CREATE TABLE IF NOT EXISTS `size_charts` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT UNSIGNED DEFAULT NULL,
    `name` VARCHAR(255) NOT NULL COMMENT 'Название размерной сетки (например, "Одежда", "Обувь")',
    `type` ENUM('clothing', 'shoes') NOT NULL DEFAULT 'clothing' COMMENT 'Тип размерной сетки',
    `chart_data` TEXT NOT NULL COMMENT 'JSON данные размерной сетки',
    `is_active` TINYINT(1) DEFAULT 1,
    `sort_order` TINYINT UNSIGNED DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL,
    INDEX `idx_category` (`category_id`),
    INDEX `idx_type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Добавление связи товара с размерной сеткой (опционально)
-- Проверяем, существует ли колонка перед добавлением
SET @dbname = DATABASE();
SET @tablename = 'products';
SET @columnname = 'size_chart_id';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (TABLE_SCHEMA = @dbname)
      AND (TABLE_NAME = @tablename)
      AND (COLUMN_NAME = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' INT UNSIGNED DEFAULT NULL AFTER category_id')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Добавляем внешний ключ, если его еще нет
SET @fk_name = 'fk_product_size_chart';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
    WHERE
      (TABLE_SCHEMA = @dbname)
      AND (TABLE_NAME = @tablename)
      AND (CONSTRAINT_NAME = @fk_name)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD CONSTRAINT ', @fk_name, ' FOREIGN KEY (size_chart_id) REFERENCES size_charts(id) ON DELETE SET NULL')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Добавляем индекс, если его еще нет
SET @idx_name = 'idx_size_chart';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
    WHERE
      (TABLE_SCHEMA = @dbname)
      AND (TABLE_NAME = @tablename)
      AND (INDEX_NAME = @idx_name)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD INDEX ', @idx_name, ' (size_chart_id)')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Вставка примерных размерных сеток
INSERT INTO `size_charts` (`category_id`, `name`, `type`, `chart_data`, `is_active`, `sort_order`) VALUES
(NULL, 'Размерная сетка одежды (стандартная)', 'clothing', '{"headers":["Размер","Обхват груди (см)","Обхват талии (см)","Обхват бедер (см)"],"rows":[["XS","84-88","64-68","88-92"],["S","88-92","68-72","92-96"],["M","92-96","72-76","96-100"],["L","96-100","76-80","100-104"],["XL","100-104","80-84","104-108"],["XXL","104-108","84-88","108-112"]]}', 1, 1),
(NULL, 'Размерная сетка обуви (стандартная)', 'shoes', '{"headers":["Размер EU","Размер UK","Размер US","Длина стопы (см)"],"rows":[["35","3","5","22.5"],["36","3.5","5.5","23"],["37","4","6","23.5"],["38","5","7","24"],["39","5.5","7.5","24.5"],["40","6","8","25"],["41","7","9","25.5"],["42","7.5","9.5","26"],["43","8","10","26.5"],["44","9","11","27"],["45","9.5","11.5","27.5"],["46","10","12","28"]]}', 1, 2);
