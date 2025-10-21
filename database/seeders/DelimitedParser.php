<?php

namespace Database\Seeders;

trait DelimitedParser
{
    /**
     * Beolvas egy határolóval elválasztott fájlt.
     * Feltételezi, hogy a kapott $path egy teljes, érvényes elérési út.
     *
     * @param string $path A fájl abszolút elérési útja.
     * @param string $delimiter A mezőket elválasztó karakter.
     * @param bool $withHeader Igaz, ha a fájl tartalmaz fejléc sort.
     * @return array A beolvasott adatsorok.
     */
    protected function readDelimited(string $path, string $delimiter = ",", bool $withHeader = true): array
    {
        if (!is_file($path)) {
            throw new \RuntimeException("A fájl nem található: {$path}");
        }

        // A teljes fájl beolvasása soronként, üres sorok és sortörések nélkül
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if ($lines === false) {
            throw new \RuntimeException("A fájl beolvasása sikertelen: {$path}");
        }

        $data = [];
        $header = null;

        // Fejléc kezelése, ha van és a fájl nem üres
        if ($withHeader && !empty($lines)) {
            $headerLine = array_shift($lines);
            // UTF-8 BOM karakter eltávolítása a fájl elejéről
            $headerLine = preg_replace('/^\xEF\xBB\xBF/', '', $headerLine);
            $header = str_getcsv($headerLine, $delimiter);
        }

        // Adatsorok feldolgozása
        foreach ($lines as $line) {
            $row = str_getcsv($line, $delimiter);

            // Ha volt fejléc, asszociatív tömböt készítünk
            if ($header) {
                // Csak akkor adjuk hozzá, ha a fejléc és a sor elemszáma megegyezik
                if (count($header) === count($row)) {
                    $data[] = array_combine($header, $row);
                }
            } else {
                $data[] = $row;
            }
        }

        return $data;
    }

    /**
     * Tabulátorral tagolt fájl (TSV) beolvasása.
     */
    protected function readTsv(string $path, bool $withHeader = true): array
    {
        return $this->readDelimited($path, "\t", $withHeader);
    }

    /**
     * Vesszővel tagolt fájl (CSV) beolvasása.
     */
    protected function readCsv(string $path, bool $withHeader = true): array
    {
        return $this->readDelimited($path, ",", $withHeader);
    }
}
