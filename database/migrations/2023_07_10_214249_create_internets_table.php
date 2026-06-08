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
        Schema::create('internets', function (Blueprint $table) {
            $table->integer("id");
            $table->primary('id');
            $table->string('type', 30);
            $table->string('etat', 30);
            $table->string('operateur', 30);
            $table->string('etablissement_id', 15);
            $table->foreign('etablissement_id')->references('id')->on('etablissements');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internets');
    }
};
