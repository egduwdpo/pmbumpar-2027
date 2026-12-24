<?php // database/migrations/  (hapus baris kolom yang sudah ada)
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $t) {
            $t->string('metode', 20)->nullable();
            $t->unsignedInteger('biaya_admin')->default(0);
            $t->string('snap_token')->nullable();
            $t->string('id_transaksi')->nullable();
            $t->timestamp('expired_at')->nullable();
        });
    }
};