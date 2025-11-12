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
    Schema::create('inquietudes', function (Blueprint $table) {
        $table->id();

        // Relation avec l'étudiant
        $table->foreignId('etudiant_id')->constrained()->onDelete('cascade');

        // Champs principaux
        $table->string('titre');              // sujet ou titre de l'inquiétude
        $table->text('message');              // description ou contenu
        $table->string('statut')->default('non traité'); // état de l'inquiétude
        $table->timestamp('date_signalement')->nullable(); // date de signalement

        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('inquietudes');
}
};