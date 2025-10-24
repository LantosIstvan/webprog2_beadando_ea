<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ARU', function (Blueprint $table) {
            // $table->unsignedInteger('aru_kod')->primary()->autoIncrement();
            // $table->unsignedInteger('kat_kod');
            $table->id('aru_kod');
            $table->integer('kat_kod');
            $table->string('nev');
            $table->string('egyseg');
            $table->integer('ar');
            $table->timestamps();

            // TODO: ne lehessen törölni egy KATEGORIA-t, ha vannak hozzá tartozó ARU-k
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
