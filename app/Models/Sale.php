<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    protected $table = 'ELADAS';
    protected $primaryKey = 'aru_kod';
    public $incrementing = false; // ARU azonosítót használjuk mint elsődleges kulcs, ez nem auto-increment
    protected $keyType = 'int';

    protected $fillable = ['mennyiseg'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'aru_kod', 'aru_kod');
    }
}
