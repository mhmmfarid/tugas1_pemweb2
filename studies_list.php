<!-- STUDIES: List / READ --> 
<?php
$obj_studies = new Studies();
$rs          = $obj_studies->index();
?>

<style>
.img-sekolah {
  width: 65px;
  height: 50px;
  object-fit: cover;
  border-radius: 6px;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3><i class="bi bi-journal-bookmark text-primary me-2"></i>Riwayat Pendidikan</h3>
  <?php if (isset($_SESSION['MEMBER'])): ?>
  <a href="index.php?hal=studies_form" class="btn btn-success btn-sm">
    <i class="bi bi-plus-circle me-1"></i>Tambah Studi
  </a>
  <?php endif; ?>
</div>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0">
      <thead class="table-primary">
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

            // PRIORITAS 1: kalau ada upload dari database
            if ($foto && file_exists('uploads/foto_sekolah/' . $foto)) {
                $path = 'uploads/foto_sekolah/' . $foto;
            } else {
                // PRIORITAS 2: pakai default berdasarkan jenjang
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
                    $path = 'images/default.jpeg'; // opsim
                }
            }
            ?>
            <img src="<?= $path ?>" class="img-sekolah" alt="foto">
          </td>

          <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>

          <td class="text-center">
            <span class="badge bg-primary"><?= htmlspecialchars($row['nama_level']) ?></span>
          </td>

          <td class="text-center">
            <?php if ($row['tahun_lulus']): ?>
              <span class="badge bg-success"><?= $row['tahun_lulus'] ?></span>
            <?php else: ?>
              <span class="badge bg-warning text-dark">Aktif</span>
            <?php endif; ?>
          </td>

          <td>
            <small class="text-muted"><?= htmlspecialchars($row['keterangan'] ?? '-') ?></small>
          </td>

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

        <?php if (!$ada): ?>
        <tr>
          <td colspan="<?= isset($_SESSION['MEMBER']) ? 7 : 6 ?>" class="text-center text-muted py-4">
            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
            Belum ada data riwayat studi.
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
  <a href="index.php?hal=login" class="alert-link">Login</a> untuk mengelola data riwayat studi.
</div>
<?php endif; ?>