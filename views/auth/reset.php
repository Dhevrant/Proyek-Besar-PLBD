<div class="card login-box">
  <h1>Buat Password Baru</h1>
  <p class="muted">Masukkan password baru untuk akun admin Anda (minimal 6 karakter).</p>
  <form method="post" action="<?= url('reset/proses') ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <label for="password">Password baru</label>
    <input id="password" name="password" type="password" required minlength="6" autocomplete="new-password">
    <label for="password_confirm">Konfirmasi password baru</label>
    <input id="password_confirm" name="password_confirm" type="password" required minlength="6" autocomplete="new-password">
    <p><button class="btn btn-dark btn-block" type="submit">Simpan Password Baru</button></p>
    <p style="text-align:center;margin:0"><a href="<?= url('login') ?>">← Kembali ke Login</a></p>
  </form>
</div>
