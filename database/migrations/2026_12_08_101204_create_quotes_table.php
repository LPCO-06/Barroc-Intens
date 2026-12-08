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

        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('intake_id')->nullable()->constrained('intake_notes');
            $table->foreignId('created_by')->constrained('users');
            $table->enum('status', ["concept","te_beoordelen","goedgekeurd","afgekeurd"])->default('concept');
            $table->integer('contract_duration_months')->default(12);
            $table->boolean('signed_digitally')->default(false);
            $table->dateTime('signed_at')->nullable();
            $table->dateTime('sent_at')->nullable();
            $table->foreignId('intake_id_id');
            $table->foreignId('created_by_id');
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
