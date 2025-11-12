<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('cour_niveau', function (Blueprint $table) {
        $table->id();

        // Clé étrangère vers cours
        $table->foreignId('cour_id')->constrained('cours')->onDelete('cascade');

        // Clé étrangère vers niveaux
        $table->foreignId('niveau_id')->constrained('niveaux')->onDelete('cascade');

        // Empêche les doublons
        $table->unique(['cour_id', 'niveau_id']);

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cour_niveau');
    }
};
