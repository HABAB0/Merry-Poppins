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
        Schema::create('groups', function (Blueprint $table) {
            $table->id()->primary();
            $table->string('name')->unique();

            $table->timestamps();
        });

        Schema::create('kids', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignid('group_id')
                ->nullable()
                ->constrained('groups')
                ->restrictOnDelete();

            $table->foreignId('pricing_plans_id')
                ->nullable()
                ->constrained('pricing_plans')
                ->restrictOnDelete();

            $table->string('name');
            $table->string('surname');
            $table->string('patronymic')->nullable();
            $table->date('birth_date');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kids');
        Schema::dropIfExists('groups');
    }
};
