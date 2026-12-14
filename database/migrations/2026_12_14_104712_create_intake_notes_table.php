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

        Schema::create('intake_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('sales_user_id')->constrained('users');
            $table->unsignedInteger('cups_per_day')->default(0);
            $table->unsignedInteger('desired_machine_count')->default(1);
            $table->foreignId('recommended_machine_id')->nullable()->constrained('coffee_machines');
            $table->foreignId('preferred_bean_id')->nullable()->constrained('coffee_beans');
            $table->boolean('wants_maintenance_contract')->default(false);
            $table->string('maintenance_frequency', 50)->nullable();
            $table->text('notes')->nullable();



            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intake_notes');
    }
};
