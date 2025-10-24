<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ELADAS', function (Blueprint $table) {
            // primary() nem autoIncrement(), mert nem minden ARU-nak van mennyisége
            // $table->unsignedInteger('aru_kod')->primary();
            $table->integer('aru_kod')->primary();
            $table->integer('mennyiseg');
            $table->timestamps();

            // TODO: ne lehessen törölni egy ARU-t, ha vannak hozzá tartozó ELADAS-ok
            $table->foreign('aru_kod')
                ->references('aru_kod')->on('ARU')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ELADAS');
    }
};
