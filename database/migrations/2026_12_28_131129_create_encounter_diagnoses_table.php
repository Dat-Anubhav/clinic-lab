<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('encounter_diagnoses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encounter_id')->constrained()->cascadeOnDelete();
            $table->foreignId('diagnosis_id')->constrained()->cascadeOnDelete();
            $table->unique(['encounter_id', 'diagnosis_id']); // It does not create a new column—it only adds a unique index/rule on the existing encounter_id and diagnosis_id columns you already defined above it.
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            
        });
        DB::statement('CREATE UNIQUE INDEX encounter_diagnoses_one_primary ON encounter_diagnoses (encounter_id) WHERE is_primary = true;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('encounter_diagnoses');
    }
};
