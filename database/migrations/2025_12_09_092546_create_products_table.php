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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');                       // min 3, unik
        $table->decimal('price', 12, 2)->unsigned(); // ≥ 0
        $table->unsignedInteger('stock');            // ≥ 0
        $table->text('description')->nullable();     // opsional
        $table->timestamps();

        $table->unique('name');
    });
}
};