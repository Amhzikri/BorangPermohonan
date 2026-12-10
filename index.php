<?php
session_start();

// Tentukan sumber mana nak dipaparkan (session, cookies, atau mysql)
$sumber = $_GET["sumber"] ?? ($_SESSION["sumber_aktif"] ?? "session");

// Ambil ralat jika ada
$ralat = $_SESSION["ralat"] ?? [];
unset($_SESSION["ralat"]);

// Nilai kosong lalai untuk semua medan borang
$data = [
    "nama_penuh"         => "",
    "no_kp"              => "",
    "emel"               => "",
    "jawatan_dipohon"    => "",
    "gaji_dipohon"       => "",
    "tarikh_mula_kerja"  => "",
    "pengalaman_ringkas" => "",
];

// Jika baru lepas kena ralat, tunjuk semula apa yang user taip
if (count($ralat) > 0 && isset($_SESSION["data_lama"])) {
    $data = $_SESSION["data_lama"];
} elseif ($sumber == "session") {
    if (isset($_SESSION["data_borang"])) {
        $data = $_SESSION["data_borang"];
    }
} elseif ($sumber == "cookies") {
    if (isset($_COOKIE["data_borang"])) {
        $data_cookie = json_decode($_COOKIE["data_borang"], true);
        if (is_array($data_cookie)) {
            $data = $data_cookie;
        }
    }
} elseif ($sumber == "mysql") {
    $conn = mysqli_connect("localhost", "root", "", "borang_fasa1");
    if ($conn) {
        $sql = "SELECT * FROM permohonan WHERE id = 1";
        $hasil = mysqli_query($conn, $sql);
        if ($hasil && mysqli_num_rows($hasil) > 0) {
            $baris = mysqli_fetch_assoc($hasil);
            $data = [
                "nama_penuh"         => $baris["nama_penuh"],
                "no_kp"              => $baris["no_kp"],
                "emel"               => $baris["emel"],
                "jawatan_dipohon"    => $baris["jawatan_dipohon"],
                "gaji_dipohon"       => $baris["gaji_dipohon"],
                "tarikh_mula_kerja"  => $baris["tarikh_mula_kerja"],
                "pengalaman_ringkas" => $baris["pengalaman_ringkas"],
            ];
        }
        mysqli_close($conn);
    }
}

require 'permohonan.view.php';