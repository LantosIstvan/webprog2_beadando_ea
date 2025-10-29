<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class UzenetekController extends Controller
{
    public function index(Request $request): View
    {
        $title = 'Üzenetek menü';
        $perPage = $request->attributes->get('per_page');

        $user = $request->user(); // feltételezzük, hogy bejelentkezett felhasználó

        // alap lekérdezés: eager load a kapcsolódó user adataival
        $query = Message::query()
            ->with('user:id,role,name,email')
            ->select(['id','user_id','name','email','phone','subject','message','created_at'])
            ->orderByDesc('created_at');

        // user: csak saját üzeneteit láthatja
        if ($user->role === 2) {
            $query->where('user_id', $user->id);
        }

        $uzenetek = $query
            ->paginate($perPage)
            ->appends(['per_page' => $perPage]);

        return view('uzenetek', compact('uzenetek', 'title'));
    }
}
