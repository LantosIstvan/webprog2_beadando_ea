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
            $table->unsignedBigInteger('aru_kod')->primary();
            $table->integer('mennyiseg');
            $table->timestamps();

            $table->foreign('aru_kod')
                ->references('aru_kod')->on('ARU')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ELADAS');
    }
};
