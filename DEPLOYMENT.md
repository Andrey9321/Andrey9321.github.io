## Развёртывание проекта MedForma на хостинге

Этот документ описывает шаги по размещению проекта **MedForma** на shared‑хостинге или VPS с Apache/Nginx.

---

## 1. Требования

- PHP **8.0+** (рекомендуется 8.1/8.2) с расширениями:
  - `pdo_mysql`
  - `mbstring`
  - `openssl`
  - `json`
- MySQL или MariaDB
- Веб‑сервер Apache или Nginx
- Возможность загружать файлы по FTP/SFTP или через Git

---

## 2. Подготовка базы данных

1. Зайдите в панель управления хостингом (или на сервер) и **создайте новую БД** (например, `medforma`), а также пользователя БД и пароль.
2. Импортируйте дамп:
   - через **phpMyAdmin**:
     - выберите созданную базу;
     - вкладка **Import**;
     - выберите файл `database/medforma.sql` из репозитория;
     - нажмите **Go**;
   - или через консоль:

     ```bash
     mysql -u DB_USER -p DB_NAME < database/medforma.sql
     ```

3. Убедитесь, что таблицы и данные (товары, категории, пользователи) успешно появились.

---

## 3. Загрузка файлов проекта

1. Склонируйте репозиторий на локальную машину, если не сделали этого ранее:

   ```bash
   git clone https://github.com/USERNAME/medforma.git
   ```

2. Загрузите **все файлы проекта** на хостинг (через FTP/SFTP или `git clone` на сервере).
3. Настройте **корневую директорию сайта (DocumentRoot)**:
   - укажите корнем **папку `public/`**, а не весь проект;
   - остальные файлы (`includes/`, `config/`, `database/`) должны находиться **выше** корня сайта и быть недоступны напрямую из браузера.

Примеры:

- для Apache (виртуальный хост):

  ```apacheconf
  <VirtualHost *:80>
      ServerName your-domain.com
      DocumentRoot /var/www/medforma/public

      <Directory /var/www/medforma/public>
          AllowOverride All
          Require all granted
      </Directory>
  </VirtualHost>
  ```

- для Nginx + PHP‑FPM (фрагмент):

  ```nginx
  server {
      server_name your-domain.com;
      root /var/www/medforma/public;

      index index.php index.html;

      location / {
          try_files $uri $uri/ /index.php?$query_string;
      }

      location ~ \.php$ {
          include fastcgi_params;
          fastcgi_pass unix:/run/php/php8.2-fpm.sock;
          fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
      }
  }
  ```

---

## 4. Настройка подключения к БД

Откройте файл `config/database.php` и пропишите данные своей базы:

```php
return [
    'host'     => 'localhost',      // или хост БД от провайдера
    'port'     => 3306,
    'dbname'   => 'medforma',       // имя созданной базы
    'user'     => 'db_user',        // пользователь БД
    'password' => 'db_password',    // пароль БД
    'charset'  => 'utf8mb4',
];
```

Убедитесь, что:

- имя базы, пользователь и пароль совпадают с настройками на хостинге;
- кодировка указана `utf8mb4`.

---

## 5. Настройка почты

Файл: `config/mail.php`.

Заполните SMTP‑параметры, выданные почтовым сервисом (например, Gmail, Mail.ru, корпоративная почта):

```php
return [
    'host'       => 'smtp.example.com',
    'port'       => 465,
    'username'   => 'no-reply@example.com',
    'password'   => 'smtp_password',
    'encryption' => 'ssl', // или 'tls'
    'from_email' => 'no-reply@example.com',
    'from_name'  => 'MedForma',
];
```

Без корректной настройки этого файла отправка писем (подтверждения заказов, уведомления) работать не будет.

---

## 6. Права на файлы и папки

Убедитесь, что:

- PHP‑процесс имеет права чтения на все файлы проекта и записи хотя бы в:
  - папку с загруженными изображениями товаров (`public/images` или аналогичную, если она создаётся динамически);
  - временные каталоги, которые использует хостинг.

На Linux‑сервере это может выглядеть так:

```bash
chown -R www-data:www-data /var/www/medforma
find /var/www/medforma -type d -exec chmod 755 {} \;
find /var/www/medforma -type f -exec chmod 644 {} \;
```

---

## 7. Проверка работы

1. Откройте в браузере домен, привязанный к сайту (`https://your-domain.com/`).  
2. Проверьте:
   - загрузку главной страницы;
   - работу каталога и поиска;
   - возможность регистрации/входа;
   - добавление товара в корзину и переход к оформлению заказа;
   - доступ в админ‑панель (обычно `your-domain.com/admin/index.php`) под учётной записью администратора из дампа БД.
3. Если возникают ошибки подключения к БД или почте — просмотрите логи сервера и ещё раз проверьте настройки в `config/database.php` и `config/mail.php`.

---

## 8. Обновление проекта

1. Перед обновлением **сделайте резервную копию**:
   - файлов проекта;
   - базы данных (`mysqldump` или экспорт через phpMyAdmin).
2. Обновите код:
   - через `git pull` в директории проекта на сервере;
   - или повторно загрузите изменённые файлы по FTP/SFTP.
3. При добавлении новых таблиц/полей выполните соответствующие SQL‑скрипты из папки `database/`.

После обновления ещё раз проверьте работу сайта в пользовательской части и в админ‑панели.

