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
        Schema::disableForeignKeyConstraints();

        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('sku', 20)->unique();
            $table->enum('unit', ["stuks","kg","liter","set"])->default('stuks');
            $table->boolean('is_consumable')->default(true);
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->unsignedInteger('min_stock_level')->default(5);
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
