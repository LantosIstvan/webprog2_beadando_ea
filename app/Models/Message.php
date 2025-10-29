<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    use HasFactory;

    // explicit table name (osztály egyes számú, tábla többes számú)
    protected $table = 'messages';

    // Engedélyezett mezők tömeges kitöltéshez
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'subject',
        'message',
    ];

    // Reláció a felhasználóhoz
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id');
    }
}
