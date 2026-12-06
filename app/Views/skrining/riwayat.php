<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Riwayat Mental Health Check<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container" style="padding-top:7rem;padding-bottom:4rem;">
  <div class="row justify-content-center">
    <div class="col-lg-9">
      <div class="text-center mb-5">
        <h2 class="fw-bold mb-2" style="color:var(--smhws-dark);">Riwayat Mental Health Check</h2>
        <p class="text-muted mb-0">Semua hasil assessment yang pernah kamu isi. Hanya kamu dan tim SMHWS yang dapat melihatnya.</p>
      </div>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
      <?php endif ?>

      <?php if (empty($riwayat)): ?>
        <div class="card shadow-sm">
          <div class="card-body text-center py-5 text-muted">
            <i class="ti tabler-clipboard-off d-block mb-2" style="font-size:2.5rem;"></i>
            Kamu belum pernah mengisi Mental Health Check.
          </div>
        </div>
      <?php else: ?>
        <div class="card shadow-sm">
          <ul class="list-group list-group-flush">
            <?php foreach ($riwayat as $r):
              $j = $daftarJenis[$r['jenis']] ?? ['singkatan' => $r['jenis'], 'icon' => 'tabler-clipboard', 'color' => '#1a5f7a'];
            ?>
              <li class="list-group-item d-flex align-items-center gap-3 py-3 px-4">
                <i class="ti <?= esc($j['icon']) ?>" style="font-size:1.8rem;color:<?= esc($j['color']) ?>;"></i>
                <div class="flex-grow-1">
                  <div class="fw-semibold"><?= esc($j['singkatan']) ?></div>
                  <div class="text-muted small"><?= esc(date('d-m-Y H:i', strtotime($r['tanggal']))) ?> WIB<?= $r['ringkas'] !== '' ? ' · ' . esc($r['ringkas']) : '' ?></div>
                </div>
                <a href="<?= base_url('skrining/' . $r['jenis'] . '/hasil/' . $r['id']) ?>" class="btn btn-sm btn-outline-primary">Lihat Hasil</a>
              </li>
            <?php endforeach ?>
          </ul>
        </div>
      <?php endif ?>

      <div class="d-flex flex-wrap gap-2 justify-content-center mt-5">
        <a href="<?= base_url('skrining') ?>" class="btn btn-primary"><i class="ti tabler-heart-rate-monitor me-1"></i> Isi Assessment</a>
        <a href="<?= base_url('dashboard') ?>" class="btn btn-label-secondary"><i class="ti tabler-arrow-left me-1"></i> Kembali ke Dashboard</a>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
