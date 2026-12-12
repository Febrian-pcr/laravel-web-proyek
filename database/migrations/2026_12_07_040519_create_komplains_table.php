<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komplains', function (Blueprint $table) {$table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');$table->string('nomor_kamar');
            $table->string('kategori');$table->text('deskripsi');
            $table->string('status')->default('menunggu'); // menunggu, diproses, selesai$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('komplains');
    }
};
