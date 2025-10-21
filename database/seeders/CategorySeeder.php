<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use DelimitedParser;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $rows = $this->readTsv(base_path('database/seeders/kategoria.txt'));
        foreach ($rows as $r) {
            Category::updateOrCreate(
                ['kat_kod' => (int)$r['kat_kod']],
                ['kat_nev' => $r['kat_nev']]
            );
        }
    }
}
