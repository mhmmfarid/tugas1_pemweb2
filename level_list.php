<!-- ═══════════════════════════════════════
     LEVEL — IMPROVED DARK TABLE
     ═══════════════════════════════════════ -->

<style>

/* GLOBAL DARK */
body {
  background-color: #0d1117 !important;
  color: #e6edf3 !important;
}

/* HEADER */
.level-title {
  font-weight: 700;
}

/* CARD */
.level-card {
  background: #161b22;
  border: 1px solid #30363d;
  border-radius: 12px;
  overflow: hidden;
}

/* TABLE */
.table-dark-custom {
  width: 100%;
  border-collapse: collapse;
}

.table-dark-custom thead {
  background: #21262d;
}

.table-dark-custom th {
  padding: 12px;
  color: #58a6ff;
  font-size: 0.9rem;
  border-bottom: 1px solid #30363d;
}

.table-dark-custom td {
  padding: 12px;
  border-bottom: 1px solid #30363d;
  font-size: 0.9rem;
}

/* ROW HOVER */
.table-dark-custom tbody tr:hover {
  background: rgba(88,166,255,0.05);
}

/* NUMBER */
.level-number {
  color: #8b949e;
}

/* BADGE */
.level-name {
  background: rgba(88,166,255,0.1);
  color: #58a6ff;
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 0.85rem;
}

/* BUTTON */
.btn-success {
  background: #2ea043;
  border: none;
}

.btn-warning {
  background: #d29922;
  border: none;
  color: #000;
}

.btn-danger {
  background: #da3633;
  border: none;
}

/* EMPTY */
.empty {
  text-align: center;
  padding: 30px;
  color: #8b949e;
}

/* ALERT */
.alert-info {
  background: #161b22;
  border: 1px solid #58a6ff;
  color: #58a6ff;
}

</style>

<?php
$obj_level = new Level();
$rs        = $obj_level->index();
?>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="level-title">
    <i class="bi bi-list-ol text-primary me-2"></i>
    Level Pendidikan
  </h3>

  <?php if (isset($_SESSION['MEMBER'])): ?>
  <a href="index.php?hal=level_form" class="btn btn-success btn-sm">
    <i class="bi bi-plus-circle"></i> Tambah
  </a>
  <?php endif; ?>
</div>

<!-- CARD -->
<div class="level-card">
  <div class="table-responsive">

    <table class="table-dark-custom">

      <thead>
        <tr>
          <th width="60" class="text-center">No</th>
          <th>Nama Jenjang</th>
          <?php if (isset($_SESSION['MEMBER'])): ?>
          <th class="text-center" width="150">Aksi</th>
          <?php endif; ?>
        </tr>
      </thead>

      <tbody>
        <?php
        $no = 1;
        $ada = false;
        foreach ($rs as $row):
          $ada = true;
        ?>
        <tr>
          <td class="text-center level-number"><?= $no++ ?></td>

          <td>
            <span class="level-name">
              <?= htmlspecialchars($row['nama']) ?>
            </span>
          </td>

          <?php if (isset($_SESSION['MEMBER'])): ?>
          <td class="text-center">

            <a href="index.php?hal=level_edit&id=<?= $row['id'] ?>"
               class="btn btn-warning btn-sm me-1">
              <i class="bi bi-pencil-fill"></i>
            </a>

            <a href="controller/level.php?act=hapus&id=<?= $row['id'] ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin hapus data ini?')">
              <i class="bi bi-trash-fill"></i>
            </a>

          </td>
          <?php endif; ?>
        </tr>
        <?php endforeach; ?>

        <?php if (!$ada): ?>
        <tr>
          <td colspan="<?= isset($_SESSION['MEMBER']) ? 3 : 2 ?>">
            <div class="empty">
              <i class="bi bi-inbox fs-3 d-block mb-2"></i>
              Belum ada data level
            </div>
          </td>
        </tr>
        <?php endif; ?>

      </tbody>

    </table>

  </div>
</div>

<?php if (!isset($_SESSION['MEMBER'])): ?>
<div class="alert alert-info mt-3">
  <i class="bi bi-lock me-2"></i>
  <a href="index.php?hal=login" class="alert-link">Login</a> untuk mengelola data
</div>
<?php endif; ?>