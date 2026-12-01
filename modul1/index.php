<?php
require 'koneksi.php';

function h($teks) {
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

$daftarUnit = ['HRD', 'Finance', 'OPS'];
$unit = $_GET['unit'] ?? '';
$cari = trim($_GET['cari'] ?? '');

if (!in_array($unit, $daftarUnit, true)) {
    $unit = '';
}

$sql = "SELECT id, kode, nama, unit, kondisi, status FROM aset WHERE 1=1";
$tipe = "";
$nilai = [];

if ($unit !== '') {
    $sql .= " AND unit = ?";
    $tipe .= "s";
    $nilai[] = $unit;
}
if ($cari !== '') {
    $sql .= " AND (kode LIKE ? OR nama LIKE ?)";
    $tipe .= "ss";
    $nilai[] = "%$cari%";
    $nilai[] = "%$cari%";
}
$sql .= " ORDER BY id";

$stmt = $koneksi->prepare($sql);
if ($nilai) {
    $stmt->bind_param($tipe, ...$nilai);
}
$stmt->execute();
$hasil = $stmt->get_result();

function warnaKondisi($k) {
    return ['Baik' => 'success', 'Perlu Servis' => 'warning', 'Rusak' => 'danger'][$k] ?? 'secondary';
}
function warnaStatus($s) {
    return ['Aktif' => 'success', 'Perbaikan' => 'warning'][$s] ?? 'secondary';
}

function linkUnit($u, $cari) {
    $q = [];
    if ($u !== '') $q['unit'] = $u;
    if ($cari !== '') $q['cari'] = $cari;
    return 'index.php' . ($q ? '?' . http_build_query($q) : '');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Aset PC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="judul-halaman">
        <h1>Daftar Aset PC</h1>
        <a href="tambah.php" class="btn btn-primary">Tambah aset</a>
    </div>

    <div class="toolbar">
        <div class="filter">
            <a href="<?= h(linkUnit('', $cari)) ?>" class="btn btn-outline-dark <?= $unit === '' ? 'active' : '' ?>">Semua</a>
            <a href="<?= h(linkUnit('HRD', $cari)) ?>" class="btn btn-outline-primary <?= $unit === 'HRD' ? 'active' : '' ?>">HRD</a>
            <a href="<?= h(linkUnit('Finance', $cari)) ?>" class="btn btn-outline-secondary <?= $unit === 'Finance' ? 'active' : '' ?>">Finance</a>
            <a href="<?= h(linkUnit('OPS', $cari)) ?>" class="btn btn-outline-success <?= $unit === 'OPS' ? 'active' : '' ?>">OPS</a>
        </div>

        <form method="get" action="index.php" class="cari-form">
            <?php if ($unit !== ''): ?>
                <input type="hidden" name="unit" value="<?= h($unit) ?>">
            <?php endif; ?>
            <input type="search" name="cari" id="cari" class="form-control" placeholder="Cari kode atau nama perangkat" value="<?= h($cari) ?>">
        </form>
    </div>

    <div class="tabel-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Kode Aset</th>
                    <th scope="col">Nama Perangkat</th>
                    <th scope="col">Unit Kerja</th>
                    <th scope="col">Kondisi</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
                <?php if ($hasil->num_rows === 0): ?>
                    <tr><td colspan="7" class="kosong">Tidak ada aset yang cocok.</td></tr>
                <?php else: $no = 1; while ($a = $hasil->fetch_assoc()): ?>
                    <tr>
                        <th scope="row"><?= $no++ ?></th>
                        <td><?= h($a['kode']) ?></td>
                        <td><?= h($a['nama']) ?></td>
                        <td><?= h($a['unit']) ?></td>
                        <td><span class="badge text-bg-<?= warnaKondisi($a['kondisi']) ?>"><?= h($a['kondisi']) ?></span></td>
                        <td><span class="badge text-bg-<?= warnaStatus($a['status']) ?>"><?= h($a['status']) ?></span></td>
                        <td class="aksi">
                            <a class="btn btn-sm btn-outline-primary" href="tambah.php?id=<?= (int)$a['id'] ?>">Edit</a>
                            <form method="post" action="hapus.php" class="inline"
                                  onsubmit="return confirm('Hapus aset <?= h($a['kode']) ?>?');">
                                <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
