<?php
session_start();

$sumber = $_GET["sumber"] ?? ($_SESSION["sumber_aktif"] ?? "session");
if (!in_array($sumber, ["session", "cookies", "mysql"], true)) {
    $sumber = "session";
}

$errors = $_SESSION["errors"] ?? [];
unset($_SESSION["errors"]);

$formData = [
    "nama_penuh"         => "",
    "no_kp"              => "",
    "emel"               => "",
    "jawatan_dipohon"    => "",
    "gaji_dipohon"       => "",
    "tarikh_mula_kerja"  => "",
    "pengalaman_ringkas" => "",
];

if (!empty($errors) && isset($_SESSION["old_input"])) {
    $formData = array_merge($formData, $_SESSION["old_input"]);
} elseif ($sumber === "session") {
    if (isset($_SESSION["permohonan_data"]) && is_array($_SESSION["permohonan_data"])) {
        $formData = array_merge($formData, $_SESSION["permohonan_data"]);
    }
} elseif ($sumber === "cookies") {
    if (isset($_COOKIE["permohonan_data"])) {
        $decoded = json_decode($_COOKIE["permohonan_data"], true);
        if (is_array($decoded)) {
            $formData = array_merge($formData, $decoded);
        }
    }
} elseif ($sumber === "mysql") {
    $mysqli = @new mysqli("localhost", "root", "", "borang_fasa1");
    if (!$mysqli->connect_error) {
        $stmt = $mysqli->prepare(
            "SELECT nama_penuh, no_kp, emel, jawatan_dipohon, gaji_dipohon, tarikh_mula_kerja, pengalaman_ringkas FROM permohonan WHERE id = 1"
        );
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $formData = array_merge($formData, $row);
        }
        $stmt->close();
        $mysqli->close();
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Kerja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-end gap-2 mb-3">
            <a href="index.php?sumber=session" class="btn btn-outline-primary btn-sm">Session</a>
            <a href="index.php?sumber=cookies" class="btn btn-outline-secondary btn-sm">Cookies</a>
            <a href="index.php?sumber=mysql" class="btn btn-outline-success btn-sm">MySQL</a>
        </div>

        <h1 class="h3 mb-4">Borang Permohonan Kerja</h1>

        <form action="proses.php" method="POST" novalidate>
            <div class="mb-3">
                <label for="nama_penuh" class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama_penuh" name="nama_penuh" value="<?= htmlspecialchars($formData['nama_penuh']) ?>">
                <?php if (isset($errors["nama_penuh"])): ?>
                    <div class="text-danger small mt-1"><?= htmlspecialchars($errors["nama_penuh"]) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="no_kp" class="form-label">Nombor Kad Pengenalan <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="no_kp" name="no_kp" value="<?= htmlspecialchars($formData['no_kp']) ?>">
                <?php if (isset($errors["no_kp"])): ?>
                    <div class="text-danger small mt-1"><?= htmlspecialchars($errors["no_kp"]) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="emel" class="form-label">Alamat E-mel <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="emel" name="emel" value="<?= htmlspecialchars($formData['emel']) ?>">
                <?php if (isset($errors["emel"])): ?>
                    <div class="text-danger small mt-1"><?= htmlspecialchars($errors["emel"]) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="jawatan_dipohon" class="form-label">Jawatan Dipohon <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="jawatan_dipohon" name="jawatan_dipohon" value="<?= htmlspecialchars($formData['jawatan_dipohon']) ?>">
                <?php if (isset($errors["jawatan_dipohon"])): ?>
                    <div class="text-danger small mt-1"><?= htmlspecialchars($errors["jawatan_dipohon"]) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="gaji_dipohon" class="form-label">Gaji Dipohon (RM) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="gaji_dipohon" name="gaji_dipohon" value="<?= htmlspecialchars($formData['gaji_dipohon']) ?>">
                <?php if (isset($errors["gaji_dipohon"])): ?>
                    <div class="text-danger small mt-1"><?= htmlspecialchars($errors["gaji_dipohon"]) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="tarikh_mula_kerja" class="form-label">Tarikh Mula Kerja <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="tarikh_mula_kerja" name="tarikh_mula_kerja" value="<?= htmlspecialchars($formData['tarikh_mula_kerja']) ?>">
                <?php if (isset($errors["tarikh_mula_kerja"])): ?>
                    <div class="text-danger small mt-1"><?= htmlspecialchars($errors["tarikh_mula_kerja"]) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="pengalaman_ringkas" class="form-label">Pengalaman / Kemahiran Ringkas <span class="text-danger">*</span></label>
                <textarea class="form-control" id="pengalaman_ringkas" name="pengalaman_ringkas" rows="3"><?= htmlspecialchars($formData['pengalaman_ringkas']) ?></textarea>
                <?php if (isset($errors["pengalaman_ringkas"])): ?>
                    <div class="text-danger small mt-1"><?= htmlspecialchars($errors["pengalaman_ringkas"]) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</body>
</html>