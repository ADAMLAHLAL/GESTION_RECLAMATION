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
    Schema::create('pieces_jointes', function (Blueprint $table) {
        $table->id('idPiece');
        $table->string('nomFichier', 255);
        $table->string('typeFichier', 50);
        $table->string('cheminFichier', 500);
        $table->unsignedBigInteger('idReclamation');
        $table->foreign('idReclamation')->references('idReclamation')->on('reclamations')->onDelete('cascade');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pieces_jointes');
    }
};
