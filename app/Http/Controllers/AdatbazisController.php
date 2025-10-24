<?php

namespace App\Http\Controllers;

// use App\Models\Category;
use App\Models\Product;
// use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class AdatbazisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        // $products = Product::all();
        // $title = 'Adatbázis menü';
        // return view("adatbazis", compact('products', 'title'));

        $title = 'Adatbázis menü';
        $perPage = $request->attributes->get('per_page');

        $products = Product::query()
            ->with(['category:kat_kod,kat_nev','sale:aru_kod,mennyiseg'])
            ->select(['aru_kod','kat_kod','nev','egyseg','ar']) // csak a Product mezők
            ->orderBy('nev')
            ->paginate($perPage)
            ->appends(['per_page' => $perPage]);
            // ->withQueryString();

        return view('adatbazis', compact('products', 'title'));
    }
}
