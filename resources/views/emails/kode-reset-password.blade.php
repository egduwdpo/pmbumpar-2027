<!DOCTYPE html>
<html>
<body style="font-family: Arial;">
    <h2>Halo {{ $nama }},</h2>

    <p>Kami menerima permintaan reset kata sandi untuk akun PMB UMPAR Anda.</p>

    <p>Kode reset kata sandi:</p>
    <p style="font-size:32px; font-weight:bold; letter-spacing:8px; color:#2b6cb0; margin:8px 0;">
        {{ $kode }}
    </p>

    <p>Kode ini berlaku {{ $menit }} menit. Masukkan kode tersebut di halaman reset kata sandi.
       Jangan bagikan kode ini kepada siapa pun.</p>

    <p>Jika Anda tidak meminta reset kata sandi, abaikan email ini.</p>
</body>
</html>