<!DOCTYPE html>
<html>
<body style="font-family: Arial;">
    <h2>Halo {{ $nama }},</h2>

    <p>Akun dengan nama <strong>{{ $nama }}</strong> dan email <strong>{{ $email }}</strong>
       berhasil mengganti kata sandi pada {{ $waktu }}.</p>

    @if ($passwordBaru)
        <p>Kata sandi baru:</p>
        <p style="font-size:22px; font-weight:bold; color:#2b6cb0; margin:8px 0;">{{ $passwordBaru }}</p>
        <p>Simpan email ini agar tidak lupa.</p>
    @endif

    <p>Jika bukan Anda yang melakukannya, segera hubungi panitia PMB.</p>
</body>
</html>