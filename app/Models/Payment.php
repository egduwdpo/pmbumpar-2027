<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Tagihan Midtrans untuk registrasi ulang (tipe_pembayaran = 'registrasi'). */
class Payment extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'user_id', 'order_id', 'jumlah', 'tipe_pembayaran', 'status_transaksi', 'payload','metode','biaya_admin','snap_token','id_transaksi','expired_at',
    ];

    protected $casts = [
        'jumlah' => 'float',
        'expired_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
