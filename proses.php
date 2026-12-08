<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nama              = trim($_POST["nama_penuh"] ?? "");
$no_kp             = trim($_POST["no_kp"] ?? "");
$emel              = trim($_POST["emel"] ?? "");
$jawatan           = trim($_POST["jawatan_dipohon"] ?? "");
$gaji_dipohon      = trim($_POST["gaji_dipohon"] ?? "");
$tarikh_mula_kerja = trim($_POST["tarikh_mula_kerja"] ?? "");
$pengalaman        = trim($_POST["pengalaman_ringkas"] ?? "");

$errors = [];

if ($nama === "") {
    $errors["nama_penuh"] = "Sila isi nama penuh.";
}

if ($no_kp === "") {
    $errors["no_kp"] = "Sila isi nombor kad pengenalan.";
} elseif (!ctype_digit($no_kp)) {
    $errors["no_kp"] = "Nombor kad pengenalan mestilah angka semata-mata.";
} elseif (strlen($no_kp) !== 12) {
    $errors["no_kp"] = "Nombor kad pengenalan mestilah 12 digit.";
}

if ($emel === "" || !filter_var($emel, FILTER_VALIDATE_EMAIL)) {
    $errors["emel"] = "E-mel anda tidak lengkap.";
}

if ($jawatan === "") {
    $errors["jawatan_dipohon"] = "Sila isi jawatan yang dipohon.";
}

if ($gaji_dipohon === "") {
    $errors["gaji_dipohon"] = "Sila isi gaji dipohon.";
} elseif (!is_numeric($gaji_dipohon) || (float)$gaji_dipohon <= 0) {
    $errors["gaji_dipohon"] = "Gaji dipohon mestilah angka yang sah dan lebih besar daripada 0.";
}

if ($tarikh_mula_kerja === "") {
    $errors["tarikh_mula_kerja"] = "Sila pilih tarikh mula kerja.";
} else {
    $dt = DateTime::createFromFormat("Y-m-d", $tarikh_mula_kerja);
    if (!$dt || $dt->format("Y-m-d") !== $tarikh_mula_kerja) {
        $errors["tarikh_mula_kerja"] = "Format tarikh mula kerja tidak sah.";
    }
}

if ($pengalaman === "") {
    $errors["pengalaman_ringkas"] = "Sila isi pengalaman atau kemahiran ringkas.";
}

$_SESSION["old_input"] = [
    "nama_penuh"         => $nama,
    "no_kp"              => $no_kp,
    "emel"               => $emel,
    "jawatan_dipohon"    => $jawatan,
    "gaji_dipohon"       => $gaji_dipohon,
    "tarikh_mula_kerja"  => $tarikh_mula_kerja,
    "pengalaman_ringkas" => $pengalaman,
];

if (!empty($errors)) {
    $_SESSION["errors"] = $errors;
    header("Location: index.php");
    exit;
}

unset($_SESSION["errors"]);

$gaji_bersih = number_format((float)$gaji_dipohon, 2, ".", "");

$data = [
    "nama_penuh"         => $nama,
    "no_kp"              => $no_kp,
    "emel"               => $emel,
    "jawatan_dipohon"    => $jawatan,
    "gaji_dipohon"       => $gaji_bersih,
    "tarikh_mula_kerja"  => $tarikh_mula_kerja,
    "pengalaman_ringkas" => $pengalaman,
];

// 1. Simpan ke Session
$_SESSION["permohonan_data"] = $data;

// 2. Simpan ke Cookies (tamat dalam 120 saat / 2 minit untuk ujian)
$expiry = time() + 120;
setcookie("permohonan_data", json_encode($data), $expiry, "/");

// 3. Simpan ke MySQL (hanya 1 rekod: id = 1)
$mysqli = new mysqli("localhost", "root", "", "borang_fasa1");
if ($mysqli->connect_error) {
    die("Sambungan pangkalan data gagal.");
}

$stmtCheck = $mysqli->prepare("SELECT id FROM permohonan WHERE id = 1");
$stmtCheck->execute();
$stmtCheck->store_result();

if ($stmtCheck->num_rows === 0) {
    $stmt = $mysqli->prepare(
        "INSERT INTO permohonan (id, nama_penuh, no_kp, emel, jawatan_dipohon, gaji_dipohon, tarikh_mula_kerja, pengalaman_ringkas) VALUES (1, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssdss", $nama, $no_kp, $emel, $jawatan, $gaji_bersih, $tarikh_mula_kerja, $pengalaman);
    $stmt->execute();
    $stmt->close();
} else {
    $stmt = $mysqli->prepare(
        "UPDATE permohonan SET nama_penuh = ?, no_kp = ?, emel = ?, jawatan_dipohon = ?, gaji_dipohon = ?, tarikh_mula_kerja = ?, pengalaman_ringkas = ? WHERE id = 1"
    );
    $stmt->bind_param("ssssdss", $nama, $no_kp, $emel, $jawatan, $gaji_bersih, $tarikh_mula_kerja, $pengalaman);
    $stmt->execute();
    $stmt->close();
}

$stmtCheck->close();
$mysqli->close();

$_SESSION["sumber_aktif"] = "session";
header("Location: index.php");
exit;