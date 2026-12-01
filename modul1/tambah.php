<?php
require 'koneksi.php';

function h($teks) {
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

$opsiUnit    = ['HRD', 'Finance', 'OPS'];
$opsiKondisi = ['Baik', 'Perlu Servis', 'Rusak'];
$opsiStatus  = ['Aktif', 'Perbaikan'];

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$error = "";
$data = ['kode' => '', 'nama' => '', 'unit' => '', 'kondisi' => '', 'status' => ''];

if ($id > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $koneksi->prepare("SELECT kode, nama, unit, kondisi, status FROM aset WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $baris = $stmt->get_result()->fetch_assoc();
    if ($baris) {
        $data = $baris;
    } else {
        $id = 0; 
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'kode'    => strtoupper(trim($_POST['kode'] ?? '')),
        'nama'    => trim($_POST['nama'] ?? ''),
        'unit'    => $_POST['unit'] ?? '',
        'kondisi' => $_POST['kondisi'] ?? '',
        'status'  => $_POST['status'] ?? ''
    ];

    if ($data['kode'] === '' || $data['nama'] === '') {
        $error = "Kode aset dan nama perangkat wajib diisi.";
    } elseif (!in_array($data['unit'], $opsiUnit, true)
           || !in_array($data['kondisi'], $opsiKondisi, true)
           || !in_array($data['status'], $opsiStatus, true)) {
        $error = "Pilihan unit kerja, kondisi, atau status tidak valid.";
    } else {
        try {
            if ($id > 0) {
                $stmt = $koneksi->prepare("UPDATE aset SET kode=?, nama=?, unit=?, kondisi=?, status=? WHERE id=?");
                $stmt->bind_param("sssssi", $data['kode'], $data['nama'], $data['unit'], $data['kondisi'], $data['status'], $id);
            } else {
                $stmt = $koneksi->prepare("INSERT INTO aset (kode, nama, unit, kondisi, status) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $data['kode'], $data['nama'], $data['unit'], $data['kondisi'], $data['status']);
            }
            $stmt->execute();
            header("Location: index.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $error = "Kode aset " . $data['kode'] . " sudah dipakai. Gunakan kode lain.";
            } else {
                $error = "Data gagal disimpan. Coba lagi.";
            }
        }
    }
}

$judul = $id > 0 ? "Edit Aset PC" : "Tambah Aset PC";

function opsi($daftar, $terpilih, $placeholder) {
    $out = '<option value="">' . h($placeholder) . '</option>';
    foreach ($daftar as $o) {
        $sel = ($o === $terpilih) ? ' selected' : '';
        $out .= '<option' . $sel . '>' . h($o) . '</option>';
    }
    return $out;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($judul) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <form method="post" action="tambah.php" class="form-aset">
        <input type="hidden" name="id" value="<?= $id ?>">
        <fieldset>
            <legend><?= h($judul) ?></legend>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert"><?= h($error) ?></div>
            <?php endif; ?>

            <div class="mb-3">
                <label for="kode" class="form-label">Kode Aset</label>
                <input type="text" id="kode" name="kode" class="form-control" placeholder="contoh: PC-HRD-006" value="<?= h($data['kode']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Perangkat</label>
                <input type="text" id="nama" name="nama" class="form-control" placeholder="contoh: Lenovo ThinkCentre" value="<?= h($data['nama']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="unit" class="form-label">Unit Kerja</label>
                <select id="unit" name="unit" class="form-select" required>
                    <?= opsi($opsiUnit, $data['unit'], 'Pilih unit kerja') ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="kondisi" class="form-label">Kondisi</label>
                <select id="kondisi" name="kondisi" class="form-select" required>
                    <?= opsi($opsiKondisi, $data['kondisi'], 'Pilih kondisi') ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select" required>
                    <?= opsi($opsiStatus, $data['status'], 'Pilih status') ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
        </fieldset>
    </form>
</body>
</html>
