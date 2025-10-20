<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->text('bio')->nullable();
            $table->string('teacher_code')->unique();
            $table->string('video_path')->nullable();
            $table->timestamps();
        });

        DB::table('teachers')->insert([
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'bio' => 'Experienced English teacher with a passion for helping students succeed. IELTS score 9.0',
                'teacher_code' => 'TCHR001',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'bio' => 'Certified TOEFL instructor with over 10 years of teaching experience. TOEFL score 115',
                'teacher_code' => 'TCHR002',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Emily',
                'last_name' => 'Johnson',
                'bio' => 'Passionate about teaching and helping students achieve their academic goals. IELTS score 8.5',
                'teacher_code' => 'TCHR003',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Michael',
                'last_name' => 'Brown',
                'bio' => 'Specializes in business English and exam preparation. TOEFL score 110',
                'teacher_code' => 'TCHR004',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Davis',
                'bio' => 'Dedicated to creating engaging lessons that cater to individual student needs. IELTS score 9.0',
                'teacher_code' => 'TCHR005',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
