<?php
require_once 'koneksi.php';
require_once 'support.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$department = isset($_GET['department']) ? (int) $_GET['department'] : 0;
$wheres = array();

if ($q !== '') {
  $search = bersihkan($q);
  $wheres[] = "(e.employee_number LIKE '%" . $search . "%'
    OR e.full_name LIKE '%" . $search . "%'
    OR e.email LIKE '%" . $search . "%')";
}

if ($department > 0) {
  $wheres[] = 'e.department_id = ' . $department;
}

$sql = 'SELECT e.*, d.department_name
  FROM employees e
  JOIN departments d ON d.id = e.department_id';

if ($wheres) {
  $sql = $sql . ' WHERE ' . implode(' AND ', $wheres);
}

$sql = $sql . ' ORDER BY e.full_name ASC';
$result = mysql_query($sql, $koneksi);

if (!$result) {
  die('Query gagal: ' . mysql_error($koneksi));
}
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Data Karyawan</title>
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
      <h1>Data Karyawan</h1>

      <form method="get" class="toolbar">
        <input type="text" name="q" placeholder="Cari nama/NIK/email" value="<?php echo e($q); ?>">
        <select name="department">
          <option value="0">Semua departemen</option>
          <?php
          $departments = mysql_query(
            'SELECT id, department_name FROM departments ORDER BY department_name',
            $koneksi
          );
          ?>
          <?php while ($departmentRow = mysql_fetch_array($departments)): ?>
            <option
              value="<?php echo e($departmentRow['id']); ?>"
              <?php if ($department === (int) $departmentRow['id']) { ?>selected<?php } ?>
            >
              <?php echo e($departmentRow['department_name']); ?>
            </option>
          <?php endwhile; ?>
        </select>
        <button type="submit">Filter</button>
        <a class="btn btn-secondary" href="index.php">Reset</a>
      </form>

      <table>
        <thead>
          <tr>
            <th>NIK</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Departemen</th>
            <th>Jabatan</th>
            <th>Tanggal Masuk</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $hasData = false;
          while ($row = mysql_fetch_array($result)):
            $hasData = true;
          ?>
            <tr>
              <td><?php echo e($row['employee_number']); ?></td>
              <td><?php echo e($row['full_name']); ?></td>
              <td><?php echo e($row['email']); ?></td>
              <td><?php echo e($row['phone']); ?></td>
              <td><?php echo e($row['department_name']); ?></td>
              <td><?php echo e($row['position']); ?></td>
              <td><?php echo e($row['hire_date']); ?></td>
              <td><?php echo e($row['status']); ?></td>
              <td style="min-width: 170px;">
                <div class="table-wrapper">
                  <a class="btn" href="edit.php?employee_number=<?php echo urlencode($row['employee_number']); ?>">Edit</a>
                  <a class="btn btn-danger" href="hapus.php?id=<?php echo (int) $row['id']; ?>" onclick="return confirm('Hapus karyawan ini?');">Hapus</a>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>

          <?php if (!$hasData): ?>
            <tr>
              <td colspan="9">Tidak ada data.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>

</html>