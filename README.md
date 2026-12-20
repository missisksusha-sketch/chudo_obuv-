# Чудо Обувь — интернет-магазин обуви

Учебный проект: сайт для заказа обуви с каталогом, корзиной, личным кабинетом и админ-панелью.

## Стек технологий
- PHP 8.1+
- Laravel 9
- MySQL
- Bootstrap 5
- Laravel UI (auth)

## Функционал

### Неавторизованный пользователь
- регистрация и авторизация
- просмотр каталога товаров (без фильтрации, сортировки и поиска)
- просмотр отдельной страницы товара

### Авторизованный пользователь
- просмотр каталога с фильтрацией по категории, сортировкой по цене и поиском по названию
- просмотр страницы товара с выбором размера и количества
- добавление товара в корзину
- корзина: изменение количества, удаление позиции, «Отказаться от заказа», «Оформить заказ»
- личный кабинет со списком заказов (номер, дата, ФИО, состав, итоговая сумма)

### Администратор
- всё, что доступно авторизованному пользователю
- просмотр всех заказов в личном кабинете
- CRUD товаров через админ-панель

### API
- `GET /api/products` — список всех товаров в формате JSON

## Требования
- PHP >= 8.1
- Composer
- MySQL 8 / MariaDB
- Node.js + npm

## Установка и запуск

### 1. Клонировать репозиторий
```bash
git clone <URL_РЕПОЗИТОРИЯ>
cd chudo_obuv

Установить зависимости:
composer install
npm install

Настроить окружение:
cp .env.example .env
php artisan key:generate

Создать БД и импортировать дамп:
mysql -u root -p -e "CREATE DATABASE chudo_obuv CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p chudo_obuv < chudo_obuv.sql

Создать симлинк для хранилища:
php artisan storage:link

Собрать фронтенд:
npm run build

Запустить сервер:
php artisan serve 

Тестовые учётные записи:
Роль: Администратор     Email: Daissisksusha@gmail.com      Пароль: 12345678

Структура проекта:
app/
  Http/
    Controllers/
      ProductController.php
      CartController.php
      OrderController.php
      Api/ProductController.php
      Admin/ProductController.php
  Models/
    Product.php
    Category.php
    Order.php
    OrderItem.php
database/
  migrations/
  seeders/
resources/
  views/
    layouts/
    products/
    cart/
    orders/
    admin/
    auth/
routes/
  web.php
  api.php
chudo_obuv.sql


Видео-демонстрация:
https://youtu.be/S8u-788qcl4?si=VngPIflhgzRmJd5M


Автор:   Кузнецова Ксения Денисовна
Группа:  ЭдИС-243/21

