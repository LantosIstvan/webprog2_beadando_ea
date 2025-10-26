<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class DiagramController extends Controller
{
    public function index(): View
    {
        $title = 'Diagram menü';

        // Rendezés az ELADAS.mennyiseg szerint (kapcsolt tábla)
        $products = Product::query()
            ->leftJoin('ELADAS as s', 's.aru_kod', '=', 'ARU.aru_kod')
            ->select('ARU.*') // az ARU oszlopai mint Product
            ->selectRaw('COALESCE(s.mennyiseg, 0) as qty') // számolt mező a rendezéshez és kijelzéshez
            ->with(['category:kat_kod,kat_nev']) // kapcsolt kategória
            ->orderByDesc('qty') // << ERRE rendezünk
            ->limit(5)
            ->get();

        // Payload a Chart.js-hez
        $labels     = [];
        $revenues   = [];
        $quantities = [];

        foreach ($products as $p) {
            $labels[]     = $p->nev;
            $qty          = max(0, (int) ($p->qty ?? 0)); // csak szám, negatív nem lehet
            $quantities[] = $qty;
            $revenues[]   = (float) $p->ar * $qty;
        }

        // A TS ezt a JSON-t olvassa be
        $diagramPayload = [
            'labels'     => $labels,
            'revenues'   => $revenues,
            'quantities' => $quantities,
        ];

        return view('diagram', compact(
            'title',
            'products',
            'diagramPayload')
        );
    }
}
