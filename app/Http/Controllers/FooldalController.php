<?php

namespace App\Http\Controllers;

use App\Models\Product;
// use App\Models\Uzenetek;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Validator;

class FooldalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        // https://laravel.com/docs/12.x/queries#limit-and-offset
        $products = Product::query()
            ->with(['category:kat_kod,kat_nev','sale:aru_kod,mennyiseg'])
            ->select(['aru_kod','kat_kod','nev','egyseg','ar']) // csak a Product mezők
            ->orderBy('ar')
            ->offset(0)
            ->limit(10)
            ->get();

        return view('fooldal', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|min:10|max:15',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ];
        $messages = [
            'name.required' => 'A név megadása kötelező.',
            'email.required' => 'Az e-mail cím megadása kötelező.',
            'email.email' => 'Kérjük, érvényes e-mail címet adjon meg.',
            'phone.required' => 'A telefonszám megadása kötelező.',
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

        /* // Éles modell esetén
        // Mass Assignment sebezhetőség javítása: $request->all() helyett a validált adatok használata
        // Modellben szükséges megadni:
        // protected $fillable = [
        //     'name',
        //     'email',
        //     'phone',
        //     'subject',
        //     'message',
        // ];
        $validatedData = $validator->validated();
        $message = Uzenetek::create($validatedData);
        if ($message) {
            return redirect()->route('fooldal.index')
                ->with('success', 'Sikeres üzenetküldés!')
                ->withFragment('uzenjen-nekunk');
        } else {
            return redirect()->route('fooldal.index')
                ->with('failed', 'Hiba! Az üzenet küldése nem sikerült.')
                ->withFragment('uzenjen-nekunk');
        } */

        // Debugging
        // $validatedData = $validator->validated();
        // dd($validatedData);

        // Tesztelés modell nélkül
        return redirect()->route('fooldal.index')
            ->with('success', 'Sikeres üzenetküldés! (teszt mód)')
            ->withFragment('uzenjen-nekunk');
    }
}
