<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use DelimitedParser;

    public function run(): void
    {
        foreach ($this->readTsv(base_path('database/seeders/aru.txt')) as $r) {
            // Biztonság kedvéért csak létező kat_kod esetén
            if (!Category::where('kat_kod', (int)$r['kat_kod'])->exists()) continue;

            Product::updateOrCreate(
                ['aru_kod' => (int)$r['aru_kod']],
                [
                    'kat_kod' => (int)$r['kat_kod'],
                    'nev'     => $r['nev'],
                    'egyseg'  => $r['egyseg'],
                    'ar'      => (int)$r['ar'],
                ]
            );
        }
    }
}
