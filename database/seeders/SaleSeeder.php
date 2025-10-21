<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    use DelimitedParser;

    public function run(): void
    {
        foreach ($this->readTsv(base_path('database/seeders/eladas.txt')) as $r) {
            // Csak létező termékre
            if (!Product::where('aru_kod', (int)$r['aru_kod'])->exists()) continue;

            Sale::updateOrCreate(
                ['aru_kod'   => (int)$r['aru_kod']],
                ['mennyiseg' => (int)$r['mennyiseg']]
            );
        }
    }
}
