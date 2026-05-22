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
    Schema::create('greffes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('composant_id')->constrained('composants');
        $table->foreignId('equipement_receveur_id')->constrained('equipements');
        $table->foreignId('technicien_id')->constrained('users');
        $table->text('notes')->nullable();
        $table->timestamp('greffed_at')->useCurrent();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('greffes');
    }
};