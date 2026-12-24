{{-- Pop-up "Pendaftaran Telah Ditutup". Hanya dirender bila saklar di Admin > Pengaturan dimatikan. --}}
@if (! \App\Models\Pengaturan::pendaftaranDibuka())
<div id="modal-pendaftaran-ditutup" role="dialog" aria-modal="true" aria-labelledby="judul-pendaftaran-ditutup"
     style="display:none; position:fixed; inset:0; z-index:100; align-items:center; justify-content:center; padding:1rem; background:rgba(15,23,42,.6);">
  <div style="background:#fff; border-radius:1.25rem; max-width:28rem; width:100%; padding:2rem; text-align:center; box-shadow:0 25px 50px -12px rgba(0,0,0,.35);">
    <div style="width:4rem; height:4rem; margin:0 auto 1.25rem; border-radius:9999px; background:#fef2f2; display:flex; align-items:center; justify-content:center;">
      <svg width="30" height="30" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
      </svg>
    </div>
    <h3 id="judul-pendaftaran-ditutup" style="font-size:1.35rem; font-weight:800; color:#0f172a; margin:0 0 .6rem;">Pendaftaran Telah Ditutup</h3>
    <p style="color:#475569; font-size:.95rem; line-height:1.6; margin:0 0 1.25rem;">
      Mohon maaf, pendaftaran mahasiswa baru saat ini sudah ditutup. Pantau terus informasi terbaru dari UMPAR untuk gelombang pendaftaran berikutnya.
    </p>
    <p style="color:#475569; font-size:.9rem; margin:0 0 1.25rem;">
      Sudah punya akun? <a href="{{ route('login') }}" style="color:#1d4ed8; font-weight:700; text-decoration:underline;">Masuk di sini</a>
    </p>
    <button type="button" id="tutup-modal-pendaftaran"
            style="background:#1e3a8a; color:#fff; font-weight:600; padding:.7rem 1.75rem; border-radius:.75rem; border:0; cursor:pointer;">Tutup</button>
  </div>
</div>
<script>
(function () {
  var modal = document.getElementById('modal-pendaftaran-ditutup');
  if (!modal) return;
  function buka() { modal.style.display = 'flex'; document.body.style.overflow = 'hidden'; }
  function tutup() { modal.style.display = 'none'; document.body.style.overflow = ''; }

  document.getElementById('tutup-modal-pendaftaran').addEventListener('click', tutup);
  modal.addEventListener('click', function (e) { if (e.target === modal) tutup(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(); });

  // Semua tautan ke halaman pendaftaran dialihkan ke pop-up
  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('a[href]') : null;
    if (!a) return;
    var path;
    try { path = new URL(a.getAttribute('href'), location.href).pathname.replace(/\/+$/, ''); } catch (err) { return; }
    if (path === '/register' || path.indexOf('/daftar') === 0) { e.preventDefault(); buka(); }
  }, true);

  @if (session('pendaftaran_ditutup'))
  buka();
  @endif
})();
</script>
@endif
