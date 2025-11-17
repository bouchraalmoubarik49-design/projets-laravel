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
        Schema::create('commandes', function (Blueprint $table) {
    $table->id('id_commande');
    $table->timestamp('date_commande')->useCurrent();
    $table->unsignedBigInteger('id_serveur');
    $table->enum('statut', ['en_cours', 'servie', 'annulee'])->default('en_cours');
    $table->timestamps();
    $table->foreign('id_serveur')->references('id_utilisateur')->on('utilisateurs')->onDelete('cascade');
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
