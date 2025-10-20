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
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address');
            $table->string('phone');
            $table->string('working_hours');
            $table->timestamps();
        });

        DB::table('branches')->insert([
            [
                'name' => 'Main Branch',
                'address' => '123 Main Street, Tashkent',
                'phone' => '+998901234567',
                'working_hours' => 'Mon–Fri 09:00–18:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'First Branch',
                'address' => '45 Amir Temur Avenue, Tashkent',
                'phone' => '+998909876543',
                'working_hours' => 'Mon–Sat 10:00–19:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Downtown Branch',
                'address' => '5 Independence Square, Samarkand',
                'phone' => '+998935551122',
                'working_hours' => 'Mon–Sun 08:00–17:00',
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
        Schema::dropIfExists('branches');
    }
};
