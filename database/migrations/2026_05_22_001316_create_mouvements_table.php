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
    Schema::create('mouvements', function (Blueprint $table) {
        $table->id();
        $table->foreignId('equipement_id')->constrained('equipements')->cascadeOnDelete();
        $table->foreignId('technicien_id')->constrained('users');
        $table->foreignId('zone_source_id')->nullable()->constrained('zones')->nullOnDelete();
        $table->foreignId('zone_dest_id')->nullable()->constrained('zones')->nullOnDelete();
        $table->foreignId('etagere_source_id')->nullable()->constrained('etageres')->nullOnDelete();
        $table->foreignId('etagere_dest_id')->nullable()->constrained('etageres')->nullOnDelete();
        $table->string('motif')->nullable();
        $table->timestamp('moved_at')->useCurrent();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mouvements');
    }
};