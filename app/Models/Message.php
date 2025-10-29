<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Message extends Model
{
    use HasFactory;

    // Explicit táblanév (osztály egyes számú, tábla többes számú)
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
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
