<?php
session_start();

// Ambil data yang dihantar dari borang
$nama       = trim($_POST["nama_penuh"] ?? "");
$no_kp      = trim($_POST["no_kp"] ?? "");
$emel       = trim($_POST["emel"] ?? "");
$jawatan    = trim($_POST["jawatan_dipohon"] ?? "");
$gaji       = trim($_POST["gaji_dipohon"] ?? "");
$tarikh     = trim($_POST["tarikh_mula_kerja"] ?? "");
$pengalaman = trim($_POST["pengalaman_ringkas"] ?? "");

// Simpan balik input lama supaya kalau ada ralat, user tak perlu taip semula
$_SESSION["data_lama"] = [
    "nama_penuh"         => $nama,
    "no_kp"              => $no_kp,
    "emel"               => $emel,
    "jawatan_dipohon"    => $jawatan,
    "gaji_dipohon"       => $gaji,
    "tarikh_mula_kerja"  => $tarikh,
    "pengalaman_ringkas" => $pengalaman,
];

// Semak ralat satu per satu
$ralat = [];

if ($nama == "") {
    $ralat["nama_penuh"] = "Sila isi nama penuh.";
}

if ($no_kp == "") {
    $ralat["no_kp"] = "Sila isi nombor kad pengenalan.";
} elseif (!is_numeric($no_kp)) {
    $ralat["no_kp"] = "Nombor kad pengenalan mestilah angka semata-mata.";
} elseif (strlen($no_kp) != 12) {
    $ralat["no_kp"] = "Nombor kad pengenalan mestilah 12 digit.";
}

if ($emel == "" || strpos($emel, "@") === false || strpos($emel, ".") === false) {
    $ralat["emel"] = "E-mel anda tidak lengkap.";
}

if ($jawatan == "") {
    $ralat["jawatan_dipohon"] = "Sila isi jawatan yang dipohon.";
}

if ($gaji == "") {
    $ralat["gaji_dipohon"] = "Sila isi gaji dipohon.";
} elseif (!is_numeric($gaji)) {
    $ralat["gaji_dipohon"] = "Gaji dipohon mestilah angka.";
}

if ($tarikh == "") {
    $ralat["tarikh_mula_kerja"] = "Sila pilih tarikh mula kerja.";
}

if ($pengalaman == "") {
    $ralat["pengalaman_ringkas"] = "Sila isi pengalaman atau kemahiran ringkas.";
}

// Kalau ada ralat, simpan mesej ralat dan balik ke index.php
if (count($ralat) > 0) {
    $_SESSION["ralat"] = $ralat;
    header("Location: index.php");
    exit;
}

// Padam ralat lama jika semua input sudah betul
unset($_SESSION["ralat"]);

// Susun data yang sah
$data = [
    "nama_penuh"         => $nama,
    "no_kp"              => $no_kp,
    "emel"               => $emel,
    "jawatan_dipohon"    => $jawatan,
    "gaji_dipohon"       => $gaji,
    "tarikh_mula_kerja"  => $tarikh,
    "pengalaman_ringkas" => $pengalaman,
];

// 1. Simpan dalam Session
$_SESSION["data_borang"] = $data;

// 2. Simpan dalam Cookies (tamat selepas 120 saat / 2 minit)
setcookie("data_borang", json_encode($data), time() + 120, "/");

// 3. Simpan dalam MySQL (hanya 1 rekod: id = 1)
$conn = mysqli_connect("localhost", "root", "", "borang_fasa1");
if (!$conn) {
    die("Gagal sambung ke database.");
}

$sql_cek = "SELECT id FROM permohonan WHERE id = 1";
$hasil_cek = mysqli_query($conn, $sql_cek);

if (mysqli_num_rows($hasil_cek) == 0) {
    $sql_simpan = "INSERT INTO permohonan
        (id, nama_penuh, no_kp, emel, jawatan_dipohon, gaji_dipohon, tarikh_mula_kerja, pengalaman_ringkas)
        VALUES
        (1, '$nama', '$no_kp', '$emel', '$jawatan', '$gaji', '$tarikh', '$pengalaman')";
    mysqli_query($conn, $sql_simpan);
} else {
    $sql_kemaskini = "UPDATE permohonan SET
        nama_penuh = '$nama',
        no_kp = '$no_kp',
        emel = '$emel',
        jawatan_dipohon = '$jawatan',
        gaji_dipohon = '$gaji',
        tarikh_mula_kerja = '$tarikh',
        pengalaman_ringkas = '$pengalaman'
        WHERE id = 1";
    mysqli_query($conn, $sql_kemaskini);
}

mysqli_close($conn);

$_SESSION["sumber_aktif"] = "session";
header("Location: index.php");
exit;