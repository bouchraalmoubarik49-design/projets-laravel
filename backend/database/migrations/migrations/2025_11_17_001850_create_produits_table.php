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
        Schema::create('produits', function (Blueprint $table) {
    $table->id('id_produit'); // PK
    $table->string('nom_produit');
    $table->decimal('quantite_stock', 8, 2);
    $table->string('unite'); // ex: kg, litre, pièce
    $table->decimal('seuil_alerte', 8, 2)->default(5); // seuil notification Admin
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
