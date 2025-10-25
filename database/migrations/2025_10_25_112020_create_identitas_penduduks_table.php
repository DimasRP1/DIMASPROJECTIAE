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
        Schema::create('identitas_penduduk', function (Blueprint $table) {
            // NIK adalah Primary Key, dan bukan angka (integer) tapi string
            $table->string('NIK', 16)->primary();

            $table->string('nama', 100);
            $table->string('tempat_lahir', 50);
            $table->string('jenis_kelamin', 10); // Misal: 'L' atau 'P'
            $table->text('alamat');
            $table->string('pekerjaan', 50);

            $table->timestamps(); // Ini akan membuat created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('identitas_penduduks');
    }
};
