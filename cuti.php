<?php
require_once 'koneksi.php';
require_once 'support.php';

$errors = array();
$start = isset($_GET['start_date']) ? trim($_GET['start_date']) : '';
$end = isset($_GET['end_date']) ? trim($_GET['end_date']) : '';

if ($start !== '' && !valid_tanggal($start)) {
  $errors[] = 'Tanggal awal tidak valid.';
}
if ($end !== '' && !valid_tanggal($end)) {
  $errors[] = 'Tanggal akhir tidak valid.';
}
if ($start !== '' && $end !== '' && $start > $end) {
  $errors[] = 'Tanggal awal tidak boleh setelah tanggal akhir.';
}

$sql = 'SELECT l.*, e.full_name, e.employee_number, d.department_name
  FROM leave_requests l
  JOIN employees e ON e.id = l.employee_id
  JOIN departments d ON d.id = e.department_id';

$where = array();
if (!$errors) {
  if ($start !== '' && $start === $end) {
    $where[] = "l.start_date = '" . bersihkan($start) . "'";
  } else {
    if ($start !== '') {
      $where[] = "l.start_date >= '" . bersihkan($start) . "'";
    }
    if ($end !== '') {
      $where[] = "l.start_date <= '" . bersihkan($end) . "'";
    }
  }
}
if ($where) {
  $sql = $sql . ' WHERE ' . implode(' AND ', $where);
}
$sql = $sql . ' ORDER BY l.start_date DESC';
$result = mysql_query($sql, $koneksi);
$count = 0;
$statusClasses = array(
  'disetujui' => 'status-approved',
  'menunggu' => 'status-pending',
  'ditolak' => 'status-rejected'
);
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Pengajuan Cuti</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <nav>
    <a href="index.php">Karyawan</a>
    <a href="tambah.php">Tambah Karyawan</a>
    <a href="cuti.php">Pengajuan Cuti</a>
    <a href="cuti_tambah.php">Ajukan Cuti</a>
  </nav>

  <div class="container">
    <div class="card">
      <h1>Daftar Pengajuan Cuti</h1>

      <?php foreach ($errors as $error): ?>
        <div class="alert"><?php echo e($error); ?></div>
      <?php endforeach; ?>

      <form method="get" class="toolbar">
        <label>Dari
          <input type="date" name="start_date" value="<?php echo e($start); ?>">
        </label>
        <label>Sampai
          <input type="date" name="end_date" value="<?php echo e($end); ?>">
        </label>
        <button type="submit">Filter</button>
        <a class="btn btn-secondary" href="cuti.php">Reset</a>
      </form>
      <table>
        <thead>
          <tr>
            <th>Nama</th>
            <th>NIK</th>
            <th>Departemen</th>
            <th>Mulai</th>
            <th>Selesai</th>
            <th>Alasan</th>
            <th>Status</th>
            <th>Tanggal Pengajuan</th>
          </tr>
        </thead>
        <tbody>
          <?php
          while ($row = mysql_fetch_array($result)):
            $count++;
            $statusKey = strtolower($row['status']);
            $statusClass = isset($statusClasses[$statusKey])
              ? $statusClasses[$statusKey]
              : 'status-unknown';
          ?>
            <tr>
              <td><?php echo e($row['full_name']); ?></td>
              <td><?php echo e($row['employee_number']); ?></td>
              <td><?php echo e($row['department_name']); ?></td>
              <td><?php echo e($row['start_date']); ?></td>
              <td><?php echo e($row['end_date']); ?></td>
              <td><?php echo e($row['reason']); ?></td>
              <td>
                <span class="status-pill <?php echo e($statusClass); ?>">
                  <?php echo e($row['status']); ?>
                </span>
              </td>
              <td><?php echo e(substr($row['created_at'], 0, 10)); ?></td>
            </tr>
          <?php endwhile; ?>

          <?php if ($count === 0): ?>
            <tr>
              <td colspan="8">Tidak ada transaksi dalam rentang tersebut.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
      <div class="summary">
        <strong>Jumlah pengajuan:</strong> <?php echo $count; ?>
      </div>
    </div>
  </div>
</body>

</html>