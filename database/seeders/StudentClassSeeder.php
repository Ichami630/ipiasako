<?php

namespace Database\Seeders;

use App\Models\StudentClass;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = [
            'Form 1',
            'Form 2',
            'Form 3',
            'Form 4',
            'Form 5',
            'Lowersixth',
            'Uppersixth'
        ];

        foreach ($classes as $class) {
            StudentClass::create([
                'name' => $class
            ]);
        }
    }
}
