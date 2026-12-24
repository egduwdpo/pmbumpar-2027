<?php // config/biaya_admin.php  (tarif Midtrans, cek lagi di dashboard)
return [
    // tetap = rupiah (sudah + PPN), persen = potongan dari total
    'va_bca' => ['label' => 'VA BCA', 'tetap' => 4440, 'persen' => 0, 'channel' => ['bca_va']],
    'va_bni' => ['label' => 'VA BNI', 'tetap' => 4440, 'persen' => 0, 'channel' => ['bni_va']],
    'va_bri' => ['label' => 'VA BRI', 'tetap' => 4440, 'persen' => 0, 'channel' => ['bri_va']],
    'va_mandiri' => ['label' => 'VA Mandiri', 'tetap' => 4440, 'persen' => 0, 'channel' => ['echannel']],
    'va_permata' => ['label' => 'VA Permata', 'tetap' => 4440, 'persen' => 0, 'channel' => ['permata_va']],
    'qris'      => ['label' => 'QRIS',            'tetap' => 0,    'persen' => 0,    'channel' => ['other_qris']], // BI: MDR dilarang dibebankan
    'gopay'     => ['label' => 'GoPay',           'tetap' => 0,    'persen' => 0.02, 'channel' => ['gopay']],
    'shopeepay' => ['label' => 'ShopeePay',       'tetap' => 0,    'persen' => 0.02, 'channel' => ['shopeepay']],
];