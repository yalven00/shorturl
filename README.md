Инструкция по развертыванию проекта

Требования

    PHP >= 7.4

    MySQL / MariaDB

    Composer

    Веб-сервер (Apache / Nginx)

    Расширения PHP: curl, gd (для QR-кода), pdo_mysql

Установка

    Клонировать репозиторий
  

    git clone https://github.com/yalven00/shorturl
    cd shorturl

    Установить зависимости через Composer
   
    composer install


Настроить подключение к БД

    Скопировать config/db.example.php в config/db.php и отредактировать параметры:

    return [
        'class' => 'yii\db\Connection',
        'dsn' => 'mysql:host=localhost;dbname=db_shorturl',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8',
    ];

    Применить миграции
  

    php yii migrate

    Миграция создаст таблицы url и url_logs.

    Настроить веб-сервер
    DocumentRoot должен указывать на web/ директорию проекта.
    Для Apache включите модуль mod_rewrite.

    Проверить права на запись
    Папки runtime/ и web/assets/ должны быть доступны для записи.

После этого проект доступен по адресу http://localhost.