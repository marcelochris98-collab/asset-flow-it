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
    Schema::create('diagnostics', function (Blueprint $table) {
        $table->id();
        $table->foreignId('equipement_id')->constrained('equipements')->cascadeOnDelete();
        $table->foreignId('technicien_id')->constrained('users');
        $table->unsignedTinyInteger('niveau_defaillance'); // 1 à 5
        $table->text('observations');
        $table->timestamp('diagnosed_at')->useCurrent();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diagnostics');
    }
};