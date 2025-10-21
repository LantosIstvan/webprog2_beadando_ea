<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
// use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class AdatbazisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $products = Product::all();
        $title = 'Adatbázis menü:';
        return view("adatbazis", compact('products', 'title'));
    }
}
