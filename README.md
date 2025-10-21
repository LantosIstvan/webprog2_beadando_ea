# webprog2_beadando_ea

**Bootstrap témák:**
- https://themewagon.com/themes/fruitables-free/
- https://themewagon.com/themes/organic/
- https://themewagon.com/themes/foodmart/
- https://themewagon.com/themes/free-bootstrap-5-html5-organic-food-website-template-foody/

**Választott téma weboldala:**
- **https://themewagon.com/themes/organic/**
- https://templatesjungle.com/downloads/organic-fruit-and-vegetable-store-bootstrap-5-html-css-template/

**Lehetséges adatbázisok:**
- 1-14-Cukrászda-3 táblás
- 2-01-Forgalom-3 táblás

**Választott adatbázis:**
- **2-01-Forgalom-3 táblás**

## Függőségek meglétének ellenőrzése (csak fejlesztés során szükséges)

```sh
node --version
npm --version
php --version
composer --version
laravel --version
```

Hiányuk esetén szükséges mindet telepíteni és a fejlesztői környezetet kialakítani (ezen dokumentációnak nem célja ez).

## Használat

Használat előtt szükséges .env fájlban az adatbázis kapcsolatok beállítása.

```sh
# Futtatás
php artisan view:cache
npm run build
php artisan migrate:fresh --seed
php artisan serve
# vagy
npm start
```

## Projekt létrehozása során használt parancsok

```sh
cd "C:\www-docker\webprog2_beadando_ea"
laravel new laravel

npm install
npm outdated


# https://laravel.com/docs/12.x/artisan
php artisan --version
php artisan list
php artisan help migrate
php artisan route:list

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

## MySQL szerver Docker-el

Implementálása nem kötelező, csupán a XAMPP használatot kerüli el.

```sh
# Docker Compose projekt futtatása
$ docker compose up -d

# Docker Compose projekt leállítása
$ docker compose down
```

## Egyéb jegyzetek

- https://laraveldaily.com/post/vs-code-extensions-laravel-php
