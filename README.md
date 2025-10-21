# webprog2_beadando_ea

https://laraveldaily.com/post/vs-code-extensions-laravel-php

Bootstrap témák:
- https://themewagon.com/themes/fruitables-free/
- **https://themewagon.com/themes/organic/**
- https://themewagon.com/themes/foodmart/
- https://themewagon.com/themes/free-bootstrap-5-html5-organic-food-website-template-foody/

Választott téma weboldala: https://templatesjungle.com/downloads/organic-fruit-and-vegetable-store-bootstrap-5-html-css-template/

Lehetséges adatbázis:
- 1-14-Cukrászda-3 táblás
- **2-01-Forgalom-3 táblás**

Választott adatbázis: 2-01-Forgalom-3 táblás

## Függőségek meglétének ellenőrzése (csak fejlesztés során szükséges)

```sh
php --version
composer --version
laravel --version
```

## Használat

```sh
cd "C:\www-docker\webprog2_beadando_ea"
laravel new laravel

npm install
npm outdated
npm run build

# https://laravel.com/docs/12.x/artisan
php artisan --version
php artisan list
php artisan help migrate

# .env fájlban adatbázis kapcsolatok beállítása

php artisan migrate:fresh --seed
php artisan view:cache

php artisan route:list
php artisan serve
# vagy
npm start

# https://laravel.com/docs/12.x/eloquent#generating-model-classes
# https://laravel.com/docs/12.x/seeding
php artisan make:model Category --migration --seed
php artisan make:model Product --migration --seed
php artisan make:model Sale --migration --seed

# https://laravel.com/docs/12.x/controllers
php artisan help make:controller
php artisan make:controller AdatbazisController
php artisan make:controller CrudController --resource

php artisan help make:view
php artisan make:view database
```

**Docker Compose projekt futtatása:**

```sh
$ docker compose up -d
```

**Docker Compose projekt leállítása:**

```sh
$ docker compose down
```
