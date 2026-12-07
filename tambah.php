<?php
require_once 'koneksi.php';
require_once 'support.php';

$errors = array();
$success = '';
$data = array(
  'employee_number' => '',
  'full_name' => '',
  'email' => '',
  'phone' => '',
  'department_id' => '',
  'position' => '',
  'hire_date' => '',
  'status' => 'Aktif'
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach ($data as $fieldName => $value) {
    if (isset($_POST[$fieldName])) {
      $data[$fieldName] = trim($_POST[$fieldName]);
    }
  }

  $hasEmptyField = false;
  $requiredFields = array(
    'employee_number',
    'full_name',
    'email',
    'phone',
    'department_id',
    'position',
    'hire_date',
    'status'
  );

  foreach ($requiredFields as $fieldName) {
    if ($data[$fieldName] === '') {
      $hasEmptyField = true;
    }
  }

  if ($hasEmptyField) {
    $errors[] = 'Semua field wajib diisi.';
  }

  if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Format email tidak valid.';
  }

  if ($data['phone'] !== '' && !preg_match('/^[0-9]{3,20}$/', $data['phone'])) {
    $errors[] = 'Telepon harus berupa angka 3-20 digit.';
  }

  if ($data['hire_date'] !== '' && !valid_tanggal($data['hire_date'])) {
    $errors[] = 'Tanggal masuk tidak valid.';
  }

  if ($data['department_id'] !== '' && (int) $data['department_id'] < 1) {
    $errors[] = 'Departemen tidak valid.';
  }

  if (!$errors) {
    $nik = bersihkan($data['employee_number']);
    $email = bersihkan($data['email']);
  }
  
  if (!$errors) {
    $cekNIK = mysql_query("SELECT id FROM employees WHERE employee_number='$nik' LIMIT 1", $koneksi);
    if ($cekNIK && mysql_num_rows($cekNIK) > 0) {
      $errors[] = 'NIK sudah digunakan.';
    }
  }

  if (!$errors) {
    $cekEmail = mysql_query("SELECT id FROM employees WHERE email='$email' LIMIT 1", $koneksi);
    if ($cekEmail && mysql_num_rows($cekEmail) > 0) {
      $errors[] = 'Email sudah digunakan.';
    }
  }

  if (!$errors) {
    $nama = bersihkan($data['full_name']);
    $telepon = bersihkan($data['phone']);
    $jabatan = bersihkan($data['position']);
    $tanggal = bersihkan($data['hire_date']);
    $status = bersihkan($data['status']);
    $department_id = (int) $data['department_id'];
    $sql = "INSERT INTO employees
      (employee_number, full_name, email, phone, department_id, position, hire_date, status)
      VALUES
      ('$nik', '$nama', '$email', '$telepon', $department_id, '$jabatan', '$tanggal', '$status')";

    if (mysql_query($sql, $koneksi)) {
      $success = 'Data karyawan berhasil ditambahkan.';
      $data = array(
        'employee_number' => '',
        'full_name' => '',
        'email' => '',
        'phone' => '',
        'department_id' => '',
        'position' => '',
        'hire_date' => '',
        'status' => 'Aktif'
      );
    } else {
      $errors[] = 'Data gagal disimpan: ' . mysql_error($koneksi);
    }
  }
}
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tambah Karyawan</title>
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
      <h1>Tambah Karyawan</h1>

      <?php foreach ($errors as $error): ?>
        <div class="alert"><?php echo e($error); ?></div>
      <?php endforeach; ?>

      <?php if ($success): ?>
        <div class="alert success"><?php echo e($success); ?></div>
      <?php endif; ?>

      <form method="post" class="form-grid">
        <div>
          <label>NIK</label>
          <input name="employee_number" maxlength="20"
                  value="<?php echo e($data['employee_number']); ?>"
                  oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 20)">
        </div>
        <div>
          <label>Nama Lengkap</label>
          <input name="full_name" maxlength="100" value="<?php echo e($data['full_name']); ?>">
        </div>
        <div>
          <label>Email</label>
          <input type="email" name="email" maxlength="100" value="<?php echo e($data['email']); ?>">
        </div>
        <div>
          <label>Telepon</label>
          <input name="phone" maxlength="20"
                  value="<?php echo e($data['phone']); ?>"
                  oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 20)">
        </div>
        <div>
          <label>Departemen</label>
          <select name="department_id">
            <option value="" hidden>-- Pilih --</option>
            <?php
            $departments = mysql_query(
              'SELECT id, department_name FROM departments ORDER BY department_name',
              $koneksi
            );
            ?>
            <?php while ($department = mysql_fetch_array($departments)): ?>
              <option
                value="<?php echo e($department['id']); ?>"
                <?php if ((int) $data['department_id'] === (int) $department['id']) { ?>selected<?php } ?>
              >
                <?php echo e($department['department_name']); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div>
          <label>Jabatan</label>
          <input name="position" maxlength="100" value="<?php echo e($data['position']); ?>">
        </div>
        <div>
          <label>Tanggal Masuk</label>
          <input type="date" name="hire_date" value="<?php echo e($data['hire_date']); ?>">
        </div>
        <div>
          <label>Status</label>
          <select name="status">
            <option <?php echo $data['status'] === 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
            <option <?php echo $data['status'] === 'Tidak Aktif' ? 'selected' : ''; ?>>Tidak Aktif</option>
            <option <?php echo $data['status'] === 'Cuti' ? 'selected' : ''; ?>>Cuti</option>
          </select>
        </div>
        <div class="full"><button type="submit">Simpan</button> <a class="btn btn-secondary" href="index.php">Kembali</a></div>
      </form>
    </div>
  </div>
</body>

</html>