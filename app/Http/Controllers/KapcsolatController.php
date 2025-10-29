<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class KapcsolatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $title = 'Kapcsolat menü';
        return view('kapcsolat', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => Auth::check() ? 'nullable|string|max:255' : 'required|string|max:255',
            'email' => Auth::check() ? 'nullable|email' : 'required|email',
            'phone' => 'nullable|string|min:10|max:15',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ];
        $messages = [
            'name.required' => 'A név megadása kötelező.',
            'email.required' => 'Az e-mail cím megadása kötelező.',
            'email.email' => 'Kérjük, érvényes e-mail címet adjon meg.',
            'phone.min' => 'A telefonszámnak legalább 10 karakternek kell lennie.',
            'subject.required' => 'A tárgy megadása kötelező.',
            'message.required' => 'Az üzenet megadása kötelező.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->withFragment('uzenjen-nekunk');
        }

        $validatedData = $validator->validated();

        // Szerver oldalon rendeljük hozzá a bejelentkezett felhasználó id-jét (ha van)
        if (Auth::check()) {
            $validatedData['user_id'] = Auth::id();
            $validatedData['name'] = Auth::user()->name;
            $validatedData['email'] = Auth::user()->email;
        } else {
            $validatedData['user_id'] = null;
        }

        // Mentés az adatbázisba
        $message = Message::create([
            'user_id' => $validatedData['user_id'] ?? null,
            'name' => $validatedData['name'] ?? null,
            'email' => $validatedData['email'] ?? null,
            'phone' => $validatedData['phone'] ?? null,
            'subject' => $validatedData['subject'],
            'message' => $validatedData['message'],
        ]);

        if ($message) {
            return redirect()->route('kapcsolat.index')
                ->with('success', 'Sikeres üzenetküldés!')
                ->withFragment('uzenjen-nekunk');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('failed', 'Hiba! Az üzenet küldése nem sikerült.')
                ->withFragment('uzenjen-nekunk');
        }
    }
}
