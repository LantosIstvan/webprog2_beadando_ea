<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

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
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    // /**
    //  * Show the form for editing the specified resource.
    //  */
    // public function edit(string $id)
    // {
    //     //
    // }

    // /**
    //  * Update the specified resource in storage.
    //  */
    // public function update(Request $request, string $id)
    // {
    //     //
    // }

    // /**
    //  * Remove the specified resource from storage.
    //  */
    // public function destroy(string $id)
    // {
    //     //
    // }
}
