<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Urutan terakhir per awalan NIM (mis. 227280)
        Schema::create('nim_counters', function (Blueprint $t) {
            $t->string('dasar', 20)->primary();
            $t->unsignedInteger('terakhir')->default(0);
        });

        // Catatan NIM yang diberikan ke RPL
        Schema::create('nim_rpl', function (Blueprint $t) {
            $t->id();
            $t->string('no_daftar', 50)->unique();
            $t->string('kode_prodi', 20);
            $t->string('nim', 20)->unique();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nim_rpl');
        Schema::dropIfExists('nim_counters');
    }
};
