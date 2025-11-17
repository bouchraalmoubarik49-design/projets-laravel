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
        Schema::create('notifications', function (Blueprint $table) {
    $table->id('id_notification');

    // clé étrangère vers utilisateurs (expéditeur)
    $table->unsignedBigInteger('id_expediteur')->nullable();
    $table->foreign('id_expediteur')->references('id_utilisateur')->on('utilisateurs')->onDelete('set null');

    // clé étrangère vers utilisateurs (destinataire)
    $table->unsignedBigInteger('id_destinataire');
    $table->foreign('id_destinataire')->references('id_utilisateur')->on('utilisateurs')->onDelete('cascade');

    $table->enum('type', ['commande', 'plat', 'stock']);
    $table->text('message');
    $table->enum('statut', ['non_lu', 'lu'])->default('non_lu');
    $table->timestamps();
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
