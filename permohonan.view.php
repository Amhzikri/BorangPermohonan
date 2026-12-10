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
                <label class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nama_penuh" value="<?php echo htmlspecialchars($data['nama_penuh']); ?>">
                <?php if (isset($ralat["nama_penuh"])): ?>
                    <div class="text-danger small mt-1"><?php echo $ralat["nama_penuh"]; ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Nombor Kad Pengenalan <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="no_kp" value="<?php echo htmlspecialchars($data['no_kp']); ?>">
                <?php if (isset($ralat["no_kp"])): ?>
                    <div class="text-danger small mt-1"><?php echo $ralat["no_kp"]; ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat E-mel <span class="text-danger">*</span></label>
                <input type="email" class="form-control" name="emel" value="<?php echo htmlspecialchars($data['emel']); ?>">
                <?php if (isset($ralat["emel"])): ?>
                    <div class="text-danger small mt-1"><?php echo $ralat["emel"]; ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Jawatan Dipohon <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="jawatan_dipohon" value="<?php echo htmlspecialchars($data['jawatan_dipohon']); ?>">
                <?php if (isset($ralat["jawatan_dipohon"])): ?>
                    <div class="text-danger small mt-1"><?php echo $ralat["jawatan_dipohon"]; ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Gaji Dipohon (RM) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="gaji_dipohon" value="<?php echo htmlspecialchars($data['gaji_dipohon']); ?>">
                <?php if (isset($ralat["gaji_dipohon"])): ?>
                    <div class="text-danger small mt-1"><?php echo $ralat["gaji_dipohon"]; ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Tarikh Mula Kerja <span class="text-danger">*</span></label>
                <input type="date" class="form-control" name="tarikh_mula_kerja" value="<?php echo htmlspecialchars($data['tarikh_mula_kerja']); ?>">
                <?php if (isset($ralat["tarikh_mula_kerja"])): ?>
                    <div class="text-danger small mt-1"><?php echo $ralat["tarikh_mula_kerja"]; ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Pengalaman / Kemahiran Ringkas <span class="text-danger">*</span></label>
                <textarea class="form-control" name="pengalaman_ringkas" rows="3"><?php echo htmlspecialchars($data['pengalaman_ringkas']); ?></textarea>
                <?php if (isset($ralat["pengalaman_ringkas"])): ?>
                    <div class="text-danger small mt-1"><?php echo $ralat["pengalaman_ringkas"]; ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</body>
</html>