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

        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('machine_id')->nullable()->constrained('coffee_machines');
            $table->enum('request_type', ["storing","herhaaldelijk_checkup","levering_apparaat","voorraad_op"]);
            $table->string('department_location')->nullable();
            $table->string('responsible_person')->nullable();
            $table->integer('priority')->default(2);
            $table->enum('status', ["nieuw","aanpak_ready","ingepland","afgerond"])->default('nieuw');
            $table->text('description')->nullable();
            $table->foreignId('machine_id_id');
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_requests');
    }
};
