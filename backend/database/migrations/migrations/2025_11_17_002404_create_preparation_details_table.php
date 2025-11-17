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
        Schema::create('preparation_details', function (Blueprint $table) {
            $table->id('id_detail'); // PK
            $table->unsignedBigInteger('id_preparation'); 
            $table->unsignedBigInteger('id_produit'); 
            $table->decimal('quantite_utilisee', 10, 2);
            $table->timestamps();

            // Clés étrangères
            $table->foreign('id_preparation')->references('id_preparation')->on('preparations')->onDelete('cascade');
            $table->foreign('id_produit')->references('id_produit')->on('produits')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preparation_details');
    }
};
