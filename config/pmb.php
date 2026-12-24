<?php

return [
    // Tahun akademik yang tampil di seluruh layar PMB
    'tahun_akademik' => env('PMB_TAHUN_AKADEMIK', '2027/2028'),
    'tahun_angkatan' => (int) env('PMB_TAHUN_ANGKATAN', 2027),
    'gelombang'      => env('PMB_GELOMBANG', 'Gelombang 1'),

    // Tautan keluar
    'siakad_url' => env('PMB_SIAKAD_URL', 'https://siakad.umpar.ac.id'),
    'rpl_url'    => env('PMB_RPL_URL'),
    'rpl_token' => env('RPL_API_TOKEN'),

    // Jembatan data ke SIAKAD (Catatan 8 SOP). Token bebas, dibagikan ke tim SIAKAD.
    'siakad_token' => env('PMB_SIAKAD_TOKEN'),

    // Batas waktu layanan
    'verifikasi_jam' => 24,
    'otp_menit'      => 10,
    'otp_jeda_detik' => 60,
    'pemetaan_menit' => 25,

    // NIM. Bila null: '22' + digit terakhir tahun angkatan (2027 => 227), lalu kodeProdi, lalu urut 3 digit.
    // Format resmi mengikuti ketentuan BAAK, ubah di NimService bila berbeda.
    'nim_prefix' => env('PMB_NIM_PREFIX'),

    // Nomor bukti penerimaan
    'nomor_bukti_format' => '{seq}/BPMB/II.3.AU/B/{tahun}',

    // Hanya jenjang ini yang mempunyai matriks reward pada SK 719/2026
    'jenjang' => ['S1', 'S2', 'S3'],
];
