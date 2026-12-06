<div class="card login-box">
  <h1>Lupa Password</h1>
  <p class="muted">Masukkan email dan nomor telepon yang terdaftar pada akun admin untuk mereset password.</p>
  <form method="post" action="<?= url('forgot/proses') ?>">
    <?= csrf_field() ?>
    <label for="email">Email admin</label>
    <input id="email" name="email" type="email" required value="<?= e(old('email')) ?>">
    <label for="telepon">Nomor telepon admin</label>
    <input id="telepon" name="telepon" required inputmode="tel" value="<?= e(old('telepon')) ?>">
    <p><button class="btn btn-dark btn-block" type="submit">Verifikasi &amp; Reset Password</button></p>
    <p style="text-align:center;margin:0"><a href="<?= url('login') ?>">← Kembali ke Login</a></p>
  </form>
</div>
