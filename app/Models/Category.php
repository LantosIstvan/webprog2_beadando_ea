<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'KATEGORIA';
    protected $primaryKey = 'kat_kod';

    // https://laravel.com/docs/12.x/eloquent#mass-assignment
    protected $fillable = ['kat_nev'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'kat_kod', 'kat_kod');
    }
}
