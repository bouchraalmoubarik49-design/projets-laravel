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
        Schema::create('preparations', function (Blueprint $table) {
    $table->id('id_preparation'); // PK

    $table->unsignedBigInteger('id_commande');
    $table->foreign('id_commande')->references('id_commande')->on('commandes')->onDelete('cascade');

    $table->unsignedBigInteger('id_cuisinier');
    $table->foreign('id_cuisinier')->references('id_utilisateur')->on('utilisateurs')->onDelete('cascade');

    $table->timestamp('date_preparation')->useCurrent();
    $table->enum('statut_preparation', ['en_attente', 'en_cours', 'termine'])->default('en_attente');
    $table->timestamps();
});





    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preparations');
    }
};
