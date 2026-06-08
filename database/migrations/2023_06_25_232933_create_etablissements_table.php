<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('etablissements', function (Blueprint $table) {
            $table->string('id', 15)->primary();
            $table->string('nom', 50);
            $table->string('commune', 50);
            $table->string('milieu', 20);
            $table->string('cycle', 20);
            $table->string('type', 30);
            $table->string('ref_type', 15);
            $table->integer('nb_eleves');
            $table->integer('nb_classes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etablissements');
    }
};
