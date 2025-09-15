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
        Schema::create('enrollment', function (Blueprint $table) {
            $table->id('enroll_id');
            $table->string('student_id');
            $table->unsignedBigInteger('load_id');
            $table->unsignedBigInteger('user_id');
            $table->date('enrollment_date');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('student_id')
                  ->references('student_id')
                  ->on('students')
                  ->onDelete('cascade');

            $table->foreign('load_id')
                  ->references('id')
                  ->on('loads')
                  ->onDelete('cascade');

            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });

        // If you're modifying an existing table instead of creating new:
        /*
        Schema::table('enrolls', function (Blueprint $table) {
            $table->id('enroll_id')->first();
            $table->string('student_id')->change();
            $table->unsignedBigInteger('load_id')->after('student_id');
            $table->unsignedBigInteger('user_id')->after('load_id');
            $table->date('enrollment_date')->after('user_id');
            
            // Add the same foreign key constraints as above
        });
        */
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollment');
        
        // If modifying existing table:
        /*
        Schema::table('enrolls', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['load_id']);
            $table->dropForeign(['user_id']);
            $table->dropColumn(['enroll_id', 'student_id', 'load_id', 'user_id', 'enrollment_date']);
        });
        */
    }
};