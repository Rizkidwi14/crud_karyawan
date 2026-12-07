<?php

function e($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

function bersihkan($nilai)
{
    global $koneksi;
    return mysql_real_escape_string(trim($nilai), $koneksi);
}

function valid_tanggal($tanggal)
{
    $bagian = explode('-', $tanggal);
    if (count($bagian) !== 3) {
        return false;
    }
    return checkdate((int) $bagian[1], (int) $bagian[2], (int) $bagian[0]);
}
