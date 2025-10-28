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
            ->selectRaw('COALESCE(s.mennyiseg, 0) as qty')
            ->with(['category:kat_kod,kat_nev']) // kapcsolt kategória
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        // Payload a Chart.js-hez
        $labels   = [];
        $revenues = [];

        foreach ($products as $p) {
            $labels[] = $p->nev;
            $osszeg = $p->osszeg;
            // Konvertálás számra — egyszerű float konverzió, a template végzi a formázást
            $osszegValue = $osszeg === null ? 0.0 : (float) $osszeg;
            $revenues[] = $osszegValue;
        }

        // A TS ezt a JSON-t olvassa be
        $diagramPayload = [
            'labels'   => $labels,
            'revenues' => $revenues,
        ];

        return view('diagram', compact(
            'title',
            'products',
            'diagramPayload',
        ));
    }
}
