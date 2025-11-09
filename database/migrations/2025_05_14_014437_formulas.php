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
    Schema::create('formulas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('shape_id')->constrained()->onDelete('cascade');
        $table->string('name', 100);
        $table->text('formula_text');
        $table->text('description')->nullable();
        $table->json('variables')->nullable(); // e.g. ["r", "π"]
        $table->timestamps();
    });
}
    public function down(): void
    {
        //
    }
};
