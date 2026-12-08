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

        Schema::create('planner_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('work_order_id')->nullable()->constrained();
            $table->date('schedule_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('maintenance_method')->nullable();
            $table->enum('schedule_type', ["taak","beschikbaarheid","werkdag_aanpassing","vakantie"])->default('taak');
            $table->enum('approval_status', ["goedgekeurd","in_behandeling","afgekeurd"])->default('in_behandeling');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->foreignId('approved_by_id');
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planner_schedules');
    }
};
