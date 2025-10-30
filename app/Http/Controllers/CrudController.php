<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Database\QueryException;

class CrudController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $title = 'CRUD menü | ÁRU tábla listázása';
        $perPage = $request->attributes->get('per_page');

        $products = Product::query()
            ->orderBy('nev')
            ->paginate($perPage)
            ->appends(['per_page' => $perPage]);

        return view('adatbazis', compact('products', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $title = 'CRUD menü | Új áru felvétele';
        return view('components.crud-item', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
             'nev' => 'required|string|max:255',
             'kat_kod' => 'nullable|integer|exists:KATEGORIA,kat_kod',
             'egyseg' => 'nullable|string|max:20',
             'ar' => 'nullable|integer',
        ]);

        // Ne állítsuk be 'aru_kod'-ot a request alapján
        try {
            $product = Product::create($data);
        } catch (QueryException $e) {
            // Idegen kulcs hiba (vagy más DB probléma) esetén barátságos üzenet visszaadása
            return back()->withInput()->with("failed", "Hiba! A megadott kategória nem létezik.");
        }

        if($product)
            return redirect()->route('crud.index')->with("success", "Siker! Áru létrehozva.");
        else
            return back()->with("failed", "Hiba! Áru létrehozása sikertelen.");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        $title = 'CRUD menü | Áru szerkesztése';
        return view('components.crud-item', compact('product', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
             'nev' => 'required|string|max:255',
             'kat_kod' => 'nullable|integer|exists:KATEGORIA,kat_kod',
             'egyseg' => 'nullable|string|max:20',
             'ar' => 'nullable|integer',
        ]);

        // Ha a felhasználó véletlenül küldi az aru_kod-ot (pl. manipulált form),
        // győződjünk meg róla, hogy nem kerülhet be a frissítésbe:
        $dataToUpdate = Arr::except($data, ['aru_kod']);

        $updated = $product->update($dataToUpdate);

        if($updated)
            return redirect()->route('crud.index')->with("success", "Siker! Áru frissítve.");
        else
            return back()->with("failed", "Hiba! Áru frissítése sikertelen.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $deleted = $product->delete();
        if($deleted)
            return back()->with("success", "Siker! Áru törölve.");
        else
            return back()->with("failed", "Hiba! Áru törlése sikertelen.");
    }
}
