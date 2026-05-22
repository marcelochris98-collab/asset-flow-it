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
    Schema::create('connecteurs_modeles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('modele_id')->constrained('modeles')->cascadeOnDelete();
        $table->string('type_composant'); // RAM, HDD, CPU...
        $table->string('format');         // DDR4, NVMe, LGA1151...
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('connecteurs_modeles');
    }
};