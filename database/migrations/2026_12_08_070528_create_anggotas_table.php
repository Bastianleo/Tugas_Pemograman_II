<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('anggotas', function (Blueprint $table) {
        $table->id();
        $table->string('kode_anggota')->unique();
        $table->string('nama');
        $table->string('email');
        $table->string('status')->default('Aktif');
        $table->timestamps();
    });
}
};
