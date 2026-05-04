<!-- SIDEBAR: List Group Bootstrap -->
<?php
$obj_level   = new Level();
$obj_studies = new Studies();
$rs_level    = $obj_level->index();
$rs_studies  = $obj_studies->index();
$total_level    = 0;
$total_studies  = 0;
$ar_level = [];
foreach ($rs_level as $lv) { $ar_level[] = $lv; $total_level++; }
foreach ($rs_studies as $st) { $total_studies++; }
?>

<div class="sidebar-card">

  <!-- Navigasi Cepat -->
  <div class="card mb-3 shadow-sm">
    <div class="card-header bg-primary text-white fw-bold">
      <i class="bi bi-grid-fill me-2"></i>Navigasi
    </div>
    <div class="list-group list-group-flush">
      <a href="index.php?hal=home" class="list-group-item list-group-item-action">
        <i class="bi bi-house me-2"></i>Home
      </a>
      <a href="index.php?hal=about" class="list-group-item list-group-item-action">
        <i class="bi bi-person me-2"></i>About Me
      </a>
      <a href="index.php?hal=contact" class="list-group-item list-group-item-action">
        <i class="bi bi-envelope me-2"></i>Contact Me
      </a>
      <a href="index.php?hal=level_list" class="list-group-item list-group-item-action">
        <i class="bi bi-list-ol me-2"></i>Level
      </a>
      <a href="index.php?hal=studies_list" class="list-group-item list-group-item-action">
        <i class="bi bi-journal-bookmark me-2"></i>Studies
      </a>
    </div>
  </div>

  <!-- Statistik -->
  <div class="card mb-3 shadow-sm">
    <div class="card-header bg-success text-white fw-bold">
      <i class="bi bi-bar-chart-fill me-2"></i>Statistik
    </div>
    <div class="list-group list-group-flush">
      <div class="list-group-item d-flex justify-content-between align-items-center">
        <span><i class="bi bi-layers me-2 text-primary"></i>Total Level</span>
        <span class="badge bg-primary rounded-pill"><?= $total_level ?></span>
      </div>
      <div class="list-group-item d-flex justify-content-between align-items-center">
        <span><i class="bi bi-mortarboard me-2 text-success"></i>Total Sekolah</span>
        <span class="badge bg-success rounded-pill"><?= $total_studies ?></span>
      </div>
    </div>
  </div>

  <!-- Jenjang Pendidikan -->
  <div class="card mb-3 shadow-sm">
    <div class="card-header bg-info text-white fw-bold">
      <i class="bi bi-bookmark-fill me-2"></i>Jenjang
    </div>
    <div class="list-group list-group-flush">
      <?php foreach ($ar_level as $lv): ?>
      <div class="list-group-item py-1">
        <small><i class="bi bi-chevron-right me-1 text-muted"></i>
          <?= htmlspecialchars($lv['nama']) ?>
        </small>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Tanggal -->
  <div class="card shadow-sm text-center">
    <div class="card-body py-2">
      <small class="text-muted">
        <i class="bi bi-calendar3 me-1"></i><?= date('d F Y') ?>
      </small>
    </div>
  </div>

</div>
