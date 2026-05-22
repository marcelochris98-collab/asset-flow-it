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
    Schema::create('composants', function (Blueprint $table) {
        $table->id();
        $table->foreignId('equipement_source_id')->constrained('equipements');
        $table->string('type_composant');
        $table->string('format');
        $table->enum('etat', ['Bon', 'Moyen', 'Passable'])->default('Bon');
        $table->foreignId('zone_id')->nullable()->constrained('zones')->nullOnDelete();
        $table->foreignId('etagere_id')->nullable()->constrained('etageres')->nullOnDelete();
        $table->unsignedTinyInteger('niveau_hauteur')->nullable();
        $table->enum('statut', ['Disponible', 'Utilisé'])->default('Disponible');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('composants');
    }
};
