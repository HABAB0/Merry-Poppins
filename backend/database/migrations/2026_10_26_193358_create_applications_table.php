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
        Schema::create('application_statuses', function (Blueprint $table) {
            $table->id()->primary();
            $table->string('name');
        });

        Schema::create('applications', function (Blueprint $table) {
            $table->id()->primary();

            $table->foreignId('status_id')
                ->constrained('application_statuses')
                ->restrictOnDelete();

            $table->string('name');
            $table->string('phone');
            $table->text('comment')->nullable();

            $table->string('status')->default('new');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
