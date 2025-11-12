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
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 150);
            $table->string('prenom', 150);
            $table->string('email', 200)->unique();
            $table->string('telephone', 15);
            $table->string('adresse', 200);
            $table->date('date_de_naissance')->nullable();
            $table->string('nom_contact_urgence', 255)->nullable();
            $table->string('telephone_contact_urgente', 20)->nullable();
            $table->text('motivation')->nullable();
            $table->timestamps();
           

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
