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
            $table->integer('employee_count')->nullable();
            $table->integer('cups_per_day')->nullable();
            $table->integer('desired_machine_count')->default(1);
            $table->foreignId('recommended_machine_id')->nullable()->constrained('coffee_machines');
            $table->foreignId('preferred_bean_id')->nullable()->constrained('coffee_beans');
            $table->boolean('wants_maintenance_contract')->default(false);
            $table->string('maintenance_frequency')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('sales_user_id_id');
            $table->foreignId('recommended_machine_id_id');
            $table->foreignId('preferred_bean_id_id');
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
