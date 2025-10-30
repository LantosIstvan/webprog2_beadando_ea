# webprog2_beadando_ea

**Bootstrap témák, amelyből a választás született:**
- https://themewagon.com/themes/fruitables-free/
- https://themewagon.com/themes/organic/
- https://themewagon.com/themes/foodmart/
- https://themewagon.com/themes/free-bootstrap-5-html5-organic-food-website-template-foody/

**Választott téma weboldalai:**
- https://themewagon.com/themes/organic/
- https://templatesjungle.com/downloads/organic-fruit-and-vegetable-store-bootstrap-5-html-css-template/
- Aloldalak kódja is elérhető itt: **https://demo.templatesjungle.com/organic/index.html**

**Lehetséges adatbázisok választás előtt:**
- 1-14-Cukrászda-3 táblás
- 2-01-Forgalom-3 táblás

**Választott adatbázis:**
- **2-01-Forgalom-3 táblás**

## Függőségek meglétének ellenőrzése

```sh
node --version
npm --version
php --version
```

Hiányuk esetén szükséges mindet telepíteni és a fejlesztői környezetet kialakítani (ezen dokumentációnak nem célja leírni ezt).

A következő függőségek már nem szükségesek, csak a projekt kialakításához kellettek. Laravel+React+Auth starter projektet a saját telepítőjével hoztuk létre az előre legyártott ZIP-ek helyett:

```sh
composer --version
laravel --version
# Laravel globális telepítő
composer global require laravel/installer
# Frissítsük a Composer globális csomagjait a legfrissebb verzióra
composer self-update
composer global update
composer global show
```

## Adatbázis kialakítása

Használat előtt szükséges `.env` fájlban az adatbázis kapcsolatok beállítása.

Fejlesztés során ajánlott az SQLite adatbázist használni:

```ini
DB_CONNECTION=sqlite
```

Majd feltöltés előtt tesztelni valódi MySQL szerverrel (pl. mellékelt Docker Compose projekt elérhetőségei):

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lanti_laravel
DB_USERNAME=root
DB_PASSWORD=secret
```

Feltöltéskor ezeket az adatokat kell majd a valódi adatbázis elérhetőségére cserélni.

Lokálisan XAMPP MariaDB helyett lehetséges Docker használata is kényelmi szempontból, amely NETHELY.HU-hoz hasonlóan MySQL adatbázist hoz létre **(nem valószínű kompatibilitási probléma MySQL <-> MariaDB között)**:

```sh
# Docker Compose projekt futtatása
$ docker compose up -d

# Docker Compose projekt leállítása
$ docker compose down
```

## Használat

```sh
# Projekt függőségek telepítése
composer install
composer update
# Node.js csomagfüggőségek telepítése
npm install

# SQLite/MySQL adatbázis létrehozása
php artisan migrate

# Nézetek, útvonalak szerkesztése után ajánlott nagytakarítást végezni
php artisan optimize:clear

# Futtatás
npm run build
php artisan migrate:fresh --seed
php artisan serve
# vagy mindezek helyett egyszerűen csak futtasd
npm start
```

----

## Git workflow

Mivel Gitlab-al ellentétben Github-on a Collaborator-oknak is hozzáférése van a master branch-hez, ezért a fejlesztés javasolt saját névreszóló branch-ben, majd a kód átemelése master-be.

```sh
git branch istvan
git branch gergo

git fetch origin

git checkout istvan
git merge origin/master
# Branch létrehozásakor
git push --set-upstream origin istvan
# Sima push-nal
git push

git checkout gergo
git merge origin/master
# Branch létrehozásakor
git push --set-upstream origin gergo
# Sima push-nal
git push
```

Branch-ek:
- istvan
- gergo

----

## Projekt létrehozása során használt parancsok

```sh
laravel new webprog2_beadando_ea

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
php artisan make:controller FooldalController --resource
php artisan make:seed UserSeeder
php artisan make:controller DiagramController --resource

php artisan make:controller KapcsolatController --resource
php artisan make:model Messages --migration --seed
php artisan make:controller UzenetekController --resource
php artisan make:controller AdminController --resource

php artisan make:controller CrudController --resource

# Oldalankénti rekordok száma
php artisan make:middleware PaginationPerPage
# Pagination testreszabása
php artisan vendor:publish --tag=laravel-pagination
php artisan lang:publish

# # Magyar nyelvi fordítások telepítése
# # https://laravel.com/docs/12.x/localization
# # composer require laravel-lang/lang --dev
# composer require laravel-lang/common
# php artisan lang:add hu
# php artisan lang:update
# # /lang direktori publikálása
# # php artisan lang:publish

php artisan help make:view
php artisan help make:seed
php artisan make:view database
```

## Egyéb jegyzetek

- [DBeaver Community: javasolt SQLite menedzser](https://dbeaver.io/download/)
- [Javasolt VSCode pluginek PHP fejlesztéshez](https://laraveldaily.com/post/vs-code-extensions-laravel-php)
