<!-- Banner -->
<section class="hero" id="hero">
  <?php foreach ([
    ['Pesan dulu, ambil tanpa antre', 'Pilih lauk dari mana saja, ambil di tempat atau diantar', 'assets/img/hero-1.jpg'],
    ['Masakan Padang khas Balikpapan', 'Rendang, ayam pop, gulai ikan, dan sate Padang', 'assets/img/hero-2.jpg'],
    ['Tanpa daftar akun', 'Cukup isi form pemesanan, admin akan menghubungi lewat WhatsApp', 'assets/img/hero-3.jpg'],
    ['Bayar tunai atau QRIS', 'Pilih metode yang paling nyaman untuk Anda', 'assets/img/hero-4.jpg'],
  ] as $i => [$h, $p, $img]): ?>
    <div class="slide <?= $i === 0 ? 'on' : '' ?>" style="background-image:url('<?= e($img) ?>')">
      <div class="slide-inner">
        <h1><?= e($h) ?></h1><p><?= e($p) ?></p>
        <div><a class="btn btn-dark" href="<?= url('order') ?>">Pesan Sekarang</a> <a class="btn" href="<?= url('menu') ?>">Lihat Menu</a></div>
      </div>
    </div>
  <?php endforeach; ?>
  <div class="dots"><i class="dot on"></i><i class="dot"></i><i class="dot"></i><i class="dot"></i></div>
</section>

<!-- Cara pesan -->
<section class="section">
  <h2>Cara Pesan</h2>
  <div class="grid g4">
    <div class="card"><strong>1. Lihat menu</strong><br>Cek menu, harga, dan statusnya</div>
    <div class="card"><strong>2. Isi form pesan</strong><br>Nama, no. telepon, alamat, menu &amp; jumlah (tanpa daftar akun)</div>
    <div class="card"><strong>3. Dikonfirmasi admin</strong><br>Admin menghubungi lewat WhatsApp saat pesanan siap</div>
    <div class="card"><strong>4. Ambil / diantar</strong><br>Ambil sendiri di outlet atau diantar</div>
  </div>
</section>

<!-- Menu unggulan -->
<section class="section">
  <div class="row-between"><h2>Menu Unggulan</h2><a class="btn" href="<?= url('menu') ?>">Lihat Semua</a></div>
  <?php if (!$featured): ?>
    <p class="muted">Belum ada menu.</p>
  <?php else: ?>
    <div class="grid g4">
      <?php foreach ($featured as $m): $detail = false; include BASE_PATH . '/views/menu/_card.php'; endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- Tentang -->
<section class="section grid g2" id="tentang">
  <div>
    <h2>Sekilas Tentang Kami</h2>
    <p><?= e(app('tentang')) ?></p>
  </div>
  <img class="thumb" src="assets/img/rumah-makan.jpg" alt="<?= e(app('nama')) ?>" style="min-height:200px;max-height:280px">
</section>

<!-- Lokasi -->
<section class="section" id="lokasi">
  <h2>Temukan Kami</h2>
  <div class="grid" style="grid-template-columns:2fr 1fr">
    <div class="map">
      <a class="map-link" href="<?= e(app('maps_url') ?: 'https://maps.app.goo.gl/e8R6qZ4qQWLvWXWRA') ?>" target="_blank" rel="noopener" title="Buka lokasi di Google Maps">
        <img src="assets/img/lokasi-map.png" alt="Peta lokasi <?= e(app('nama')) ?>">
        <span class="map-badge">Buka di Google Maps ↗</span>
      </a>
    </div>
    <div class="card">
      <strong><?= e(app('nama')) ?></strong>
      <p><?= e(app('alamat')) ?></p>
      <p>Buka: <?= e(app('jam_buka')) ?></p>
      <p>Pembayaran: Tunai / QRIS</p>
    </div>
  </div>
</section>

<!-- FAQ ringkas -->
<section class="section">
  <div class="row-between"><h2>Pertanyaan Umum</h2><a class="btn" href="<?= url('faq') ?>">Lihat FAQ</a></div>
  <div class="grid g3">
    <?php foreach ($faqs as $f): ?>
      <div class="card"><strong><?= e($f['judul']) ?></strong><p><?= e($f['isi']) ?></p></div>
    <?php endforeach; ?>
  </div>
</section>

<script>
(function(){
  var s=document.querySelectorAll('#hero .slide'), d=document.querySelectorAll('#hero .dot'), i=0;
  function go(n){
    s[i].classList.remove('on'); d[i].classList.remove('on');
    i=(n+s.length)%s.length;
    s[i].classList.add('on'); d[i].classList.add('on');
  }
  var t=setInterval(function(){ go(i+1); },4000);
  d.forEach(function(dot, idx){
    dot.addEventListener('click', function(){
      clearInterval(t);
      go(idx);
      t=setInterval(function(){ go(i+1); },4000);
    });
  });
})();
</script>
