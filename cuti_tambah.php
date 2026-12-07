<?php
require_once 'koneksi.php';
require_once 'support.php';

$errors = array();
$success = '';
$data = array(
  'employee_id' => '',
  'start_date' => '',
  'end_date' => '',
  'reason' => '',
  'status' => 'Menunggu'
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach ($data as $key => $value) {
    if (isset($_POST[$key])) {
      $data[$key] = trim($_POST[$key]);
    }
  }

  $hasEmptyField = false;
  $requiredFields = array('employee_id', 'start_date', 'end_date', 'reason', 'status');
  foreach ($requiredFields as $fieldName) {
    if ($data[$fieldName] === '') {
      $hasEmptyField = true;
    }
  }

  if ($hasEmptyField) {
    $errors[] = 'Semua field wajib diisi.';
  }

  if ((int) $data['employee_id'] < 1) {
    $errors[] = 'Karyawan tidak valid.';
  }

  if (!valid_tanggal($data['start_date']) ) {
    $errors[] = 'Format tanggal mulai tidak valid.';
  }

  if (!valid_tanggal($data['end_date'])) {
    $errors[] = 'Format tanggal selesai tidak valid.';
  }

  if ($data['start_date'] !== '' &&
      $data['end_date'] !== '' &&
      $data['start_date'] > $data['end_date']) {
    $errors[] = 'Tanggal mulai tidak boleh setelah tanggal selesai.';
  }

  if (strlen($data['reason']) > 255) {
    $errors[] = 'Alasan maksimal 255 karakter.';
  }

  if (!$errors) {
    $employee = (int) $data['employee_id'];
    $start = bersihkan($data['start_date']);
    $end = bersihkan($data['end_date']);
    $reason = bersihkan($data['reason']);
    $status = bersihkan($data['status']);

    $sql = "INSERT INTO leave_requests
      (employee_id, start_date, end_date, reason, status, created_at)
      VALUES ($employee, '$start', '$end', '$reason', '$status', CURDATE())";

    if (mysql_query($sql, $koneksi)) {
      $success = 'Pengajuan cuti berhasil disimpan.';
      $data = array(
        'employee_id' => '',
        'start_date' => '',
        'end_date' => '',
        'reason' => '',
        'status' => 'Menunggu'
      );
    } else {
      $errors[] = 'Pengajuan gagal disimpan: ' . mysql_error($koneksi);
    }
  }
}
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Ajukan Cuti</title>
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
      <h1>Ajukan Cuti</h1>

      <?php foreach ($errors as $error): ?>
        <div class="alert"><?php echo e($error); ?></div>
      <?php endforeach; ?>

      <?php if ($success): ?>
        <div class="alert success"><?php echo e($success); ?></div>
      <?php endif; ?>

      <form method="post" class="form-grid">
        <div>
          <label>Karyawan</label>
          <select name="employee_id">
            <option value="" hidden>-- Pilih Karyawan --</option>
            <?php
            $employeeResult = mysql_query(
              'SELECT id, employee_number, full_name
               FROM employees
               WHERE status <> "Tidak Aktif"
               ORDER BY full_name',
              $koneksi
            );
            ?>

            <?php while ($employee = mysql_fetch_array($employeeResult)): ?>
              <?php
              $selected = '';
              if ((int) $data['employee_id'] === (int) $employee['id']) {
                $selected = 'selected';
              }
              ?>
              <option value="<?php echo e($employee['id']); ?>" <?php echo $selected; ?>>
                <?php echo e($employee['employee_number'] . ' - ' . $employee['full_name']); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div>
          <label>Status</label>
          <select name="status">
            <?php
            $statusOptions = array('Menunggu', 'Disetujui', 'Ditolak');
            foreach ($statusOptions as $statusOption) {
            ?>
              <option
                value="<?php echo e($statusOption); ?>"
                <?php if ($data['status'] === $statusOption) { ?>selected<?php } ?>
              >
                <?php echo e($statusOption); ?>
              </option>
            <?php
            }
            ?>
          </select>
        </div>

        <div>
          <label>Tanggal Mulai</label>
          <input type="date" name="start_date" value="<?php echo e($data['start_date']); ?>">
        </div>

        <div>
          <label>Tanggal Selesai</label>
          <input type="date" name="end_date" value="<?php echo e($data['end_date']); ?>">
        </div>

        <div class="full">
          <label>Alasan</label>
          <textarea name="reason" maxlength="255" rows="4"><?php echo e($data['reason']); ?></textarea>
        </div>

        <div class="full">
          <button type="submit">Ajukan</button>
          <a class="btn btn-secondary" href="cuti.php">Lihat Daftar</a>
        </div>
      </form>
    </div>
  </div>
</body>

</html>