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
        Schema::create('loads', function (Blueprint $table) {
            $table->id();
            $table->string('instructor_id');
            $table->string('subject_code');
            $table->enum('semester', ['1st Semester', '2nd Semester', 'Summer']);
            $table->string('school_year', 9); // e.g. "2023-2024"
            $table->timestamps();

            // Foreign key constraints with referential integrity
            $table->foreign('instructor_id')
                ->references('instructor_id')->on('instructors')
                ->onUpdate('cascade')
                ->onDelete('restrict');
            
            $table->foreign('subject_code')
                ->references('subject_code')->on('subjects')
                ->onUpdate('cascade')
                ->onDelete('restrict');
                
            // Add unique constraint to prevent duplicate assignments
            $table->unique(['instructor_id', 'subject_code', 'semester', 'school_year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loads');
    }
};