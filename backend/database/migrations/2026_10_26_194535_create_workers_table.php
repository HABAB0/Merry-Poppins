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
        Schema::create('worker_statuses', function (Blueprint $table) {
            $table->id()->primary();
            $table->string('name');
        });

        Schema::create('workers', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignId('status_id')
                ->constrained('worker_statuses')
                ->restrictOnDelete();

            $table->string('name');
            $table->string('surname');
            $table->string('patronymic')->nullable();

            $table->unsignedSmallInteger('experience')->default(0);
            $table->string('post');
            $table->text('certificates')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workers');
    }
};
