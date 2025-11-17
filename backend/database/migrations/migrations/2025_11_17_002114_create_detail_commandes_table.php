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
        Schema::create('details_commande', function (Blueprint $table) {
    $table->id('id_detail'); // PK

    // clé étrangère vers commandes
    $table->unsignedBigInteger('id_commande');
    $table->foreign('id_commande')->references('id_commande')->on('commandes')->onDelete('cascade');

    // clé étrangère vers plats
    $table->unsignedBigInteger('id_plat');
    $table->foreign('id_plat')->references('id_plat')->on('plats')->onDelete('cascade');

    $table->integer('quantite');
    $table->enum('etat_detail', ['en_attente', 'en_cours', 'termine'])->default('en_attente'); // pour suivre chaque plat
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_commandes');
    }
};
