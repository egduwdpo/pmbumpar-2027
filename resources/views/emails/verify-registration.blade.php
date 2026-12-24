<!DOCTYPE html>
<html>
<body style="font-family: Arial;">
    <h2>Halo {{ $nama }},</h2>

    <p>Terima kasih sudah mendaftar di PMB UMPAR.</p>

    <p>Nomor Registrasi Anda:</p>
    <h3 style="color:#2b6cb0; font-weight:bold;">
        {{ $nomor_registrasi }}
    </h3>

    <p>Kode aktivasi akun Anda:</p>
    <p style="font-size:32px; font-weight:bold; letter-spacing:8px; color:#2b6cb0; margin:8px 0;">
        {{ $kode }}
    </p>

    <p>Kode ini berlaku {{ $menit }} menit. Masukkan kode tersebut di halaman aktivasi.
       Jangan bagikan kode ini kepada siapa pun.</p>
</body>
</html>