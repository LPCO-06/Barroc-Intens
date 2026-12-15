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

        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('kvk_number', 8)->unique()->nullable();
            $table->string('address', 150);
            $table->string('postal_code', 7);
            $table->string('city', 100);
            $table->string('phone_number', 20);
            $table->string('email', 150);
            $table->unsignedInteger('employee_count')->default(1);
            $table->string('contact_person', 100);
            $table->foreignId('created_by')->constrained('users');

            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
