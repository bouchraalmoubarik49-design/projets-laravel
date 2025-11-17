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
        Schema::create('plat_produit', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('id_plat');
    $table->unsignedBigInteger('id_produit');
    $table->decimal('quantite_utilisee', 8, 2);
    $table->timestamps();

    $table->foreign('id_plat')->references('id_plat')->on('plats')->onDelete('cascade');
    $table->foreign('id_produit')->references('id_produit')->on('produits')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plat_produits');
    }
};
