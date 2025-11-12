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
    Schema::create('paiements', function (Blueprint $table) {
        $table->id();

        // Montant du paiement
        $table->decimal('montant', 8, 2);

        // Date du paiement
        $table->date('date_paiement');

        // Mode de paiement (ex: espèce, chèque, mobile money)
        $table->string('mode_paiement', 50);

        // Référence facultative (ex: numéro de reçu ou transaction)
        $table->string('reference', 100)->nullable();

        // Clé étrangère vers l'inscription
        $table->foreignId('inscription_id')->constrained()->onDelete('cascade');

        // Clé étrangère vers le niveau (obligatoire ici)
        $table->foreignId('niveau_id')->constrained()->onDelete('cascade');

        // Horodatage
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
