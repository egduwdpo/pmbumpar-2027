<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nim_rpl', function (Blueprint $t) {
            $t->string('nama')->nullable()->after('no_daftar');
            $t->string('email')->nullable()->after('nama');
            $t->string('no_whatsapp', 30)->nullable()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('nim_rpl', fn (Blueprint $t) => $t->dropColumn(['nama', 'email', 'no_whatsapp']));
    }
};
