<?php
require_once 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
  mysql_query('DELETE FROM employees WHERE id=' . $id, $koneksi);
}

header('Location: index.php');
exit;
