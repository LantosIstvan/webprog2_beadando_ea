<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ARU', function (Blueprint $table) {
            $table->unsignedInteger('aru_kod')->primary()->autoIncrement();
            $table->unsignedInteger('kat_kod'); // FK a KATEGORIA.kat_kod-ra
            $table->string('nev');
            $table->string('egyseg');
            $table->integer('ar');
            $table->timestamps();

            // TODO: ne lehessen törölni egy kategóriát, ha vannak hozzá tartozó termékek
            $table->foreign('kat_kod')
                ->references('kat_kod')->on('KATEGORIA')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ARU');
    }
};
