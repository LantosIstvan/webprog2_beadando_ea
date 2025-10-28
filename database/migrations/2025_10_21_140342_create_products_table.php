<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ARU', function (Blueprint $table) {
            $table->id('aru_kod');
            $table->foreignId('kat_kod');
            $table->string('nev');
            $table->string('egyseg');
            $table->integer('ar');
            $table->timestamps();

            $table->foreign('kat_kod')
                ->references('kat_kod')->on('KATEGORIA')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ARU');
    }
};
