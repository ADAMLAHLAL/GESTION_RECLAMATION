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
    Schema::create('reclamations', function (Blueprint $table) {
        $table->id('idReclamation');
        $table->string('titre', 255);
        $table->enum('statut', ['en_attente', 'en_cours', 'resolu', 'rejete'])->default('en_attente');
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->unsignedBigInteger('idCategorie');
        $table->foreign('idCategorie')->references('idCategorie')->on('categories');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reclamations');
    }
};
