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

        Schema::create('coffee_beans', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->enum('roast_level', ["light","medium","medium_dark","dark"])->default('medium');
            $table->string('flavor_notes', 255);
            $table->decimal('price_per_kg', 8, 2);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coffee_beans');
    }
};
