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

    // Az ár fix 2 tizedesre castolva (stringként adja vissza)
    protected $casts = [
        'ar' => 'decimal:2',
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
        $price = $this->ar; // DECIMAL(?,2) javasolt

        if ($qty === null || $price === null) {
            return null;
        }

        if (function_exists('bcmul')) {
            return bcmul((string) $qty, (string) $price, 2); // fix 2 tizedes
        }
        return number_format(((float) $qty * (float) $price), 2, '.', '');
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

        switch ($categoryName) {
            case 'Húsáru':
                return 'images/product-thumb-6.png';
            case 'Zöldség':
                return 'images/product-thumb-5.png';
            case 'Tejtermék':
                return 'images/product-thumb-12.png';
            case 'Édesség':
                return 'images/product-thumb-22.png';
            case 'Tészták':
                return 'images/product-thumb-17.png';
            case 'Üditőitalok':
                return 'images/product-thumb-30.png';
            default:
                return 'images/product-thumbnail-4.jpg';
        }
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
