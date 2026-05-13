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
    Schema::create('traitements', function (Blueprint $table) {
        $table->id('idTraitement');
        $table->text('actionEffectuee');
        $table->text('commentaire')->nullable();
        $table->unsignedBigInteger('idReclamation');
        $table->foreign('idReclamation')->references('idReclamation')->on('reclamations')->onDelete('cascade');
        $table->foreignId('user_id')->constrained(); // l'agent qui traite
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('traitements');
    }
};
