<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $table = 'ARU';
    protected $primaryKey = 'aru_kod';
    protected $fillable = ['kat_kod', 'nev', 'egyseg','ar'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'kat_kod', 'kat_kod');
    }

    // 1:1 a sales táblával (a forrás fájl 1 sort ad termékenként)
    // public function sale(): HasOne
    // {
    //     return $this->hasOne(Sale::class, 'aru_kod', 'aru_kod');
    // }
}
