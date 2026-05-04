<!-- LEVEL: List / READ -->
<?php
$obj_level = new Level();
$rs        = $obj_level->index();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3><i class="bi bi-list-ol text-primary me-2"></i>Level Pendidikan</h3>
  <?php if (isset($_SESSION['MEMBER'])): ?>
  <a href="index.php?hal=level_form" class="btn btn-success btn-sm">
    <i class="bi bi-plus-circle me-1"></i>Tambah Level
  </a>
  <?php endif; ?>
</div>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-striped table-hover mb-0">
      <thead class="table-primary">
        <tr>
          <th width="60" class="text-center">No</th>
          <th>Nama Jenjang</th>
          <?php if (isset($_SESSION['MEMBER'])): ?>
          <th class="text-center" width="160">Aksi</th>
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
          <td class="text-center"><?= $no++ ?></td>
          <td>
            <i class="bi bi-bookmark-fill text-primary me-2"></i>
            <?= htmlspecialchars($row['nama']) ?>
          </td>
          <?php if (isset($_SESSION['MEMBER'])): ?>
          <td class="text-center">
            <a href="index.php?hal=level_edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm me-1">
              <i class="bi bi-pencil-fill"></i> Edit
            </a>
            <a href="controller/level.php?act=hapus&id=<?= $row['id'] ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin hapus level \'<?= htmlspecialchars(addslashes($row['nama'])) ?>\'?')">
              <i class="bi bi-trash-fill"></i> Hapus
            </a>
          </td>
          <?php endif; ?>
        </tr>
        <?php endforeach; ?>
        <?php if (!$ada): ?>
        <tr>
          <td colspan="<?= isset($_SESSION['MEMBER']) ? 3 : 2 ?>" class="text-center text-muted py-4">
            <i class="bi bi-inbox fs-2 d-block mb-2"></i>Belum ada data level.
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
  <a href="index.php?hal=login" class="alert-link">Login</a> untuk menambah, edit, atau hapus data.
</div>
<?php endif; ?>
