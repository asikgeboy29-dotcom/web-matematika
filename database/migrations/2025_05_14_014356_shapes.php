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
    Schema::create('shapes', function (Blueprint $table) {
        $table->id();
        $table->string('name', 100);
        $table->string('image_path')->nullable();
        $table->text('description')->nullable();
        $table->timestamps();
    });
}
    public function down(): void
    {
        //
    }
};
