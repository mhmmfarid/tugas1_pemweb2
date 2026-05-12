
<?php
$obj_studies = new Studies();
$rs          = $obj_studies->index();
?>

<style>

/* GLOBAL */
body {
  background-color: #0d1117 !important;
  color: #e6edf3 !important;
  font-family: 'Segoe UI', sans-serif;
}

/* CARD */
.card {
  background: #161b22 !important;
  border: 1px solid #30363d !important;
  border-radius: 12px;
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
  font-size: 0.85rem;
  color: #58a6ff;
  border-bottom: 1px solid #30363d;
}

/* TEXT FIX (PENTING) */
.table-dark-custom td {
  padding: 12px;
  border-bottom: 1px solid #30363d;
  font-size: 0.85rem;
  color: #e6edf3 !important;
}

.table-dark-custom td strong {
  color: #ffffff !important;
  font-weight: 600;
}

.table-dark-custom td small {
  color: #8b949e !important;
}

/* HOVER */
.table-dark-custom tbody tr:hover {
  background: rgba(88,166,255,0.05);
}

/* FOTO */
.img-sekolah {
  width: 65px;
  height: 50px;
  object-fit: cover;
  border-radius: 6px;
  border: 1px solid #30363d;
}

/* BADGE */
.badge-level {
  background: rgba(88,166,255,0.15);
  color: #58a6ff;
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 0.75rem;
}

.badge-lulus {
  background: rgba(46,160,67,0.15);
  color: #2ea043;
}

.badge-aktif {
  background: rgba(210,153,34,0.2);
  color: #d29922;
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

/* FIX BOOTSTRAP */
.text-dark {
  color: #e6edf3 !important;
}

.text-muted {
  color: #8b949e !important;
}

</style>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>
    <i class="bi bi-journal-bookmark text-primary me-2"></i>
    Riwayat Pendidikan
  </h3>

  <?php if (isset($_SESSION['MEMBER'])): ?>
  <a href="index.php?hal=studies_form" class="btn btn-success btn-sm">
    <i class="bi bi-plus-circle"></i> Tambah
  </a>
  <?php endif; ?>
</div>

<!-- CARD -->
<div class="card shadow-sm">
  <div class="table-responsive">

    <table class="table-dark-custom">

      <thead>
        <tr>
          <th class="text-center" width="50">No</th>
          <th width="80">Foto</th>
          <th>Nama Sekolah</th>
          <th class="text-center">Jenjang</th>
          <th class="text-center">Lulus</th>
          <th>Keterangan</th>
          <?php if (isset($_SESSION['MEMBER'])): ?>
          <th class="text-center" width="120">Aksi</th>
          <?php endif; ?>
        </tr>
      </thead>

      <tbody>
        <?php
        $no  = 1;
        $ada = false;
        foreach ($rs as $row):
          $ada = true;
        ?>
        <tr>
          <td class="text-center"><?= $no++ ?></td>

          <!-- FOTO -->
          <td>
            <?php
            $foto = $row['foto_sekolah'];

            if ($foto && file_exists('uploads/foto_sekolah/' . $foto)) {
                $path = 'uploads/foto_sekolah/' . $foto;
            } else {
                $level = strtolower($row['nama_level']);

                if ($level == 'sd') {
                    $path = 'images/sd.jpeg';
                } elseif ($level == 'smp') {
                    $path = 'images/smp.jpeg';
                } elseif ($level == 'smk') {
                    $path = 'images/smk.jpeg';
                } elseif ($level == 's1') {
                    $path = 'images/nf.jpeg';
                } elseif ($level == 's2') {
                    $path = 'images/ui.jpeg';
                } elseif ($level == 'tk') {
                    $path = 'images/tk.jpeg';
                } else {
                    $path = 'images/default.jpeg';
                }
            }
            ?>
            <img src="<?= $path ?>" class="img-sekolah">
          </td>

          <!-- NAMA SEKOLAH -->
          <td>
            <strong><?= htmlspecialchars($row['nama']) ?></strong>
          </td>

          <!-- LEVEL -->
          <td class="text-center">
            <span class="badge-level">
              <?= htmlspecialchars($row['nama_level']) ?>
            </span>
          </td>

          <!-- LULUS -->
          <td class="text-center">
            <?php if ($row['tahun_lulus']): ?>
              <span class="badge-level badge-lulus">
                <?= $row['tahun_lulus'] ?>
              </span>
            <?php else: ?>
              <span class="badge-level badge-aktif">
                Aktif
              </span>
            <?php endif; ?>
          </td>

          <!-- KETERANGAN -->
          <td>
            <small>
              <?= htmlspecialchars($row['keterangan'] ?? '-') ?>
            </small>
          </td>

          <!-- AKSI -->
          <?php if (isset($_SESSION['MEMBER'])): ?>
          <td class="text-center">

            <a href="index.php?hal=studies_edit&id=<?= $row['id'] ?>"
               class="btn btn-warning btn-sm me-1">
              <i class="bi bi-pencil-fill"></i>
            </a>

            <a href="controller/studies.php?act=hapus&id=<?= $row['id'] ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin hapus data ini?')">
              <i class="bi bi-trash-fill"></i>
            </a>

          </td>
          <?php endif; ?>
        </tr>
        <?php endforeach; ?>

        <!-- EMPTY -->
        <?php if (!$ada): ?>
        <tr>
          <td colspan="<?= isset($_SESSION['MEMBER']) ? 7 : 6 ?>">
            <div class="empty">
              <i class="bi bi-inbox fs-3 d-block mb-2"></i>
              Belum ada data riwayat studi
            </div>
          </td>
        </tr>
        <?php endif; ?>

      </tbody>

    </table>

  </div>
</div>

<!-- LOGIN INFO -->
<?php if (!isset($_SESSION['MEMBER'])): ?>
<div class="alert alert-info mt-3">
  <i class="bi bi-lock me-2"></i>
  <a href="index.php?hal=login" class="alert-link">Login</a>
  untuk mengelola data
</div>
<?php endif; ?>