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
    Schema::create('equipements', function (Blueprint $table) {
        $table->id();
        $table->foreignId('modele_id')->constrained('modeles');
        $table->string('numero_serie')->unique();
        $table->foreignId('zone_id')->nullable()->constrained('zones')->nullOnDelete();
        $table->foreignId('etagere_id')->nullable()->constrained('etageres')->nullOnDelete();
        $table->unsignedTinyInteger('niveau_hauteur')->nullable();
        $table->enum('statut', [
            'En stock',
            'En diagnostic',
            'Donneur intact',
            'Donneur partiel',
            'Donneur épuisé',
            'Receveur en attente',
            'En réparation',
            'Réparé',
            'Mis au pilon',
        ])->default('En stock');
        $table->string('qr_code_path')->nullable();
        $table->timestamp('entered_at')->useCurrent();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipements');
    }
};