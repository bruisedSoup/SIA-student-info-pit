<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear the table first if needed
        DB::table('subjects')->truncate();

        // Create subjects using the factory
        Subject::factory()->count(10)->create();

        // Optionally create some specific subjects
        $commonSubjects = [
            [
                'subject_code' => 'MATH101',
                'subject_name' => 'College Algebra',
                'units' => 3,
            ],
            [
                'subject_code' => 'ENG101',
                'subject_name' => 'English Composition',
                'units' => 3,
            ],
            [
                'subject_code' => 'CS101',
                'subject_name' => 'Introduction to Computer Science',
                'units' => 4,
            ],
        ];

        foreach ($commonSubjects as $subject) {
            //Subject::create($subject);
            Subject::firstOrCreate(
                ['subject_code' => $subject['subject_code']],
                $subject
            );    
        }
    }
}