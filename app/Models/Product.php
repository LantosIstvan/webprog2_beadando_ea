<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $table = 'ARU';
    protected $primaryKey = 'aru_kod';
    protected $fillable = ['kat_kod', 'nev', 'egyseg', 'ar'];

    // Az ár egész számként (Ft) tárolódik
    protected $casts = [
        'ar' => 'integer',
    ];

    // toArray()/toJson() esetén is automatikusan megjelenjen
    protected $appends = ['osszeg', 'product_pic', 'product_code'];

    // N:1 a category táblával
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'kat_kod', 'kat_kod');
    }

    // 1:1 a sales táblával (a forrás fájl 1 sort ad termékenként)
    public function sale(): HasOne
    {
        return $this->hasOne(Sale::class, 'aru_kod', 'aru_kod');
    }

    /**
     * Biztosítja, hogy a kapcsolódó eladási sorok a termék törlése előtt törlődjenek.
     * Ez megakadályozza a külső kulcs megszorítás miatti hibát, amikor az ELADAS az ARU táblára hivatkozik.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::deleting(function (Product $product) {
            // Ha létezik ELADAS.mennyiseg ehhez a termékhez, először töröljük azt
            if ($product->sale()->exists()) {
                $product->sale()->delete();
            }
        });
    }

    /**
     * Kiszámolja a termék összegét a mennyiség és az ár alapján.
     *
     * Ez egy "accessor", ami létrehoz egy virtuális 'osszeg' attribútumot a modellen.
     * A $appends tömb miatt ez az attribútum automatikusan bekerül
     * a modell tömb és JSON reprezentációjába.
     *
     * @return string|null Az összeg formázott stringként, vagy null ha nem számolható ki.
     */
    public function getOsszegAttribute(): ?string
    {
        $qty = optional($this->sale)->mennyiseg; // lehet null
        $price = $this->ar;

        if ($qty === null || $price === null) {
            return null;
        }

        // visszaadjuk a szorzatot (ha szükséges, formázható tovább)
        if (function_exists('bcmul')) {
            return bcmul((string) $qty, (string) $price, 2);
        }
        return number_format($qty * $price, 2, '.', '');
    }

    /**
     * Visszaadja a termék képének útvonalát a kategória alapján.
     *
     * @return string
     */
    public function getProductPicAttribute(): string
    {
        // Az optional() segédfüggvény biztosítja, hogy ne kapjunk hibát,
        // ha a terméknek valamiért nincs kategóriája.
        $categoryName = optional($this->category)->kat_nev;

        return match ($categoryName) {
            'Húsáru' => 'images/product-thumb-6.png',
            'Zöldség' => 'images/product-thumb-5.png',
            'Tejtermék' => 'images/product-thumb-12.png',
            'Édesség' => 'images/product-thumb-22.png',
            'Tészták' => 'images/product-thumb-17.png',
            'Üditőitalok' => 'images/product-thumb-30.png',
            default => 'images/product-thumbnail-4.jpg',
        };
    }

    /**
     * Létrehoz egy formázott termékkódot.
     * Pl.: 21 -> "GAMF 1969 0021"
     *
     * @return string
     */
    public function getProductCodeAttribute(): string
    {
        $aruKod = $this->aru_kod;
        $paddedAruKod = str_pad($aruKod, 4, '0', STR_PAD_LEFT);
        return "GAMF 1969 {$paddedAruKod}";
    }
}
