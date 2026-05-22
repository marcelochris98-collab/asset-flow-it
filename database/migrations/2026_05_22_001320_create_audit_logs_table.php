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
    Schema::create('audit_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users');
        $table->string('role');
        $table->string('action'); // CREATE, UPDATE, DELETE, VALIDATE
        $table->string('entite');
        $table->unsignedBigInteger('entite_id');
        $table->json('data_avant')->nullable();
        $table->json('data_apres')->nullable();
        $table->string('ip', 45)->nullable();
        $table->text('user_agent')->nullable();
        $table->timestamp('created_at')->useCurrent();
        // Pas de updated_at (append-only)
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};