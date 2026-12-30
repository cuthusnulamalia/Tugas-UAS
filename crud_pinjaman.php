<?php
include 'koneksi.php';

$pesan = "";

if (isset($_POST['tambah'])) {
    $nama_usaha   = mysqli_real_escape_string($koneksi, trim($_POST['nama_usaha']));
    $nama_pemilik = mysqli_real_escape_string($koneksi, trim($_POST['nama_pemilik']));
    $no_hp        = mysqli_real_escape_string($koneksi, trim($_POST['no_hp']));
    $kategori     = mysqli_real_escape_string($koneksi, $_POST['kategori_usaha']);
    $jumlah       = (float) $_POST['jumlah_pinjaman'];
    $tenor        = (int) $_POST['tenor_bulan'];
    $bunga        = 1.5;
    $status       = mysqli_real_escape_string($koneksi, $_POST['status']);
    $tgl          = date('Y-m-d');

    if ($tenor > 0 && $jumlah > 0) {
        $cicilan = ($jumlah / $tenor) + ($jumlah * ($bunga / 100));
        $kode    = "PMU-" . rand(100, 999);

        $ins_umkm = mysqli_query(
            $koneksi,
            "INSERT INTO umkm (nama_usaha, nama_pemilik, no_hp, kategori_usaha)
             VALUES ('$nama_usaha', '$nama_pemilik', '$no_hp', '$kategori')"
        );

        if ($ins_umkm) {
            $id_umkm = (int) mysqli_insert_id($koneksi);
            $simpan = mysqli_query(
                $koneksi,
                "INSERT INTO pinjaman (kode_pinjaman, id_umkm, jumlah_pinjaman, bunga_persen, tenor_bulan, cicilan_per_bulan, status, tanggal_pengajuan)
                 VALUES ('$kode', $id_umkm, $jumlah, $bunga, $tenor, $cicilan, '$status', '$tgl')"
            );

            if ($simpan) {
                $pesan = '<div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i>Pengajuan pinjaman <strong>' . htmlspecialchars($kode, ENT_QUOTES, 'UTF-8') . '</strong> berhasil ditambahkan.</div>';
            } else {
                $pesan = '<div class="alert alert-danger border-0 shadow-sm rounded-3">Gagal menyimpan pinjaman: ' . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, 'UTF-8') . '</div>';
            }
        } else {
            $pesan = '<div class="alert alert-danger border-0 shadow-sm rounded-3">Gagal menyimpan UMKM: ' . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, 'UTF-8') . '</div>';
        }
    } else {
        $pesan = '<div class="alert alert-warning border-0 shadow-sm rounded-3">Jumlah pinjaman dan tenor wajib lebih dari 0.</div>';
    }
}


if (isset($_POST['update'])) {
    $id_pinjaman  = (int) $_POST['id_pinjaman'];
    $id_umkm      = (int) $_POST['id_umkm'];
    $nama_usaha   = mysqli_real_escape_string($koneksi, trim($_POST['nama_usaha']));
    $nama_pemilik = mysqli_real_escape_string($koneksi, trim($_POST['nama_pemilik']));
    $no_hp        = mysqli_real_escape_string($koneksi, trim($_POST['no_hp']));
    $kategori     = mysqli_real_escape_string($koneksi, $_POST['kategori_usaha']);
    $jumlah       = (float) $_POST['jumlah_pinjaman'];
    $tenor        = (int) $_POST['tenor_bulan'];
    $bunga        = 1.5;
    $status       = mysqli_real_escape_string($koneksi, $_POST['status']);

    if ($tenor > 0 && $jumlah > 0 && $id_pinjaman > 0 && $id_umkm > 0) {
        $cicilan = ($jumlah / $tenor) + ($jumlah * ($bunga / 100));

        $upd_umkm = mysqli_query(
            $koneksi,
            "UPDATE umkm
             SET nama_usaha='$nama_usaha', nama_pemilik='$nama_pemilik', no_hp='$no_hp', kategori_usaha='$kategori'
             WHERE id_umkm=$id_umkm"
        );

        $upd_pinjaman = mysqli_query(
            $koneksi,
            "UPDATE pinjaman
             SET jumlah_pinjaman=$jumlah, tenor_bulan=$tenor, cicilan_per_bulan=$cicilan, status='$status'
             WHERE id_pinjaman=$id_pinjaman"
        );

        if ($upd_umkm && $upd_pinjaman) {
            $pesan = '<div class="alert alert-info border-0 shadow-sm rounded-3"><i class="bi bi-info-circle-fill me-2"></i>Data pinjaman berhasil diperbarui.</div>';
        } else {
            $pesan = '<div class="alert alert-danger border-0 shadow-sm rounded-3">Gagal memperbarui data: ' . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, 'UTF-8') . '</div>';
        }
    }
}


$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    if ($id_edit > 0) {
        $q_edit = mysqli_query(
            $koneksi,
            "SELECT p.*, u.nama_usaha, u.nama_pemilik, u.no_hp, u.kategori_usaha
             FROM pinjaman p
             JOIN umkm u ON p.id_umkm = u.id_umkm
             WHERE p.id_pinjaman = $id_edit"
        );
        if ($q_edit && mysqli_num_rows($q_edit) > 0) {
            $edit_data = mysqli_fetch_assoc($q_edit);
        }
    }
}


$data_pinjaman = mysqli_query(
    $koneksi,
    "SELECT p.*, u.nama_usaha, u.nama_pemilik, u.no_hp, u.kategori_usaha
     FROM pinjaman p
     JOIN umkm u ON p.id_umkm = u.id_umkm
     ORDER BY p.id_pinjaman DESC"
);

$val_usaha   = ($edit_data && isset($edit_data['nama_usaha'])) ? htmlspecialchars($edit_data['nama_usaha'], ENT_QUOTES, 'UTF-8') : '';
$val_pemilik = ($edit_data && isset($edit_data['nama_pemilik'])) ? htmlspecialchars($edit_data['nama_pemilik'], ENT_QUOTES, 'UTF-8') : '';
$val_hp      = ($edit_data && isset($edit_data['no_hp'])) ? htmlspecialchars($edit_data['no_hp'], ENT_QUOTES, 'UTF-8') : '';
$val_jumlah  = ($edit_data && isset($edit_data['jumlah_pinjaman'])) ? (float) $edit_data['jumlah_pinjaman'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pinjaman (CRUD) — Pinjaman Modal Usaha UMKM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --ivory-bg: #FAF6F0;
            --ivory-card: #FFFDF9;
            --ivory-soft: #F3ECE0;
            --brown-dark: #2C1A12;
            --brown-main: #4E342E;
            --brown-med: #6D4C41;
            --caramel: #B87333;
            --border-warm: #E6DAC8;
        }
        body {
            background-color: var(--ivory-bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--brown-dark);
        }
        .sidebar {
            width: 265px;
            min-height: 100vh;
            background: linear-gradient(180deg, #2C1A12 0%, #4E342E 100%);
            color: #FAF6F0;
        }
        .brand-box {
            background: rgba(250, 246, 240, 0.08);
            border: 1px solid rgba(250, 246, 240, 0.16);
            border-radius: 14px;
            padding: 14px;
        }
        .nav-link-custom {
            color: #EFE6D8;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 10px;
            margin-bottom: 6px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .nav-link-custom:hover {
            background: rgba(250, 246, 240, 0.12);
            color: #FFFFFF;
        }
        .nav-link-custom.active {
            background: linear-gradient(135deg, #B87333, #8D5524);
            color: #FFFFFF;
            box-shadow: 0 6px 16px rgba(184, 115, 51, 0.35);
        }
        .card-ivory {
            background: var(--ivory-card);
            border: 1px solid var(--border-warm);
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(78, 52, 46, 0.05);
        }
        .form-control, .form-select {
            background-color: #FFFDF9;
            border-color: var(--border-warm);
            color: var(--brown-dark);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--caramel);
            box-shadow: 0 0 0 0.2rem rgba(184, 115, 51, 0.18);
        }
        .simulasi-box {
            background: linear-gradient(135deg, #F6EFE2, #EFE2D0);
            border: 1px solid var(--border-warm);
            border-radius: 14px;
            padding: 14px 18px;
        }
        .table thead th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--brown-med);
            background: var(--ivory-soft);
            border-bottom-color: var(--border-warm);
        }
        .table td {
            border-bottom-color: #EFE6D8;
        }
        .btn-caramel {
            background: linear-gradient(135deg, #B87333, #8D5524);
            border: none;
            color: #FFFDF9;
        }
        .btn-caramel:hover {
            background: linear-gradient(135deg, #9E6028, #6E4019);
            color: #FFFDF9;
        }
        @media (max-width: 768px) {
            .sidebar { width: 100%; min-height: auto; }
            .app-shell { flex-direction: column; }
        }
    </style>
</head>
<body>
<div class="d-flex app-shell">
    <!-- Sidebar -->
    <aside class="sidebar p-3">
        <div class="brand-box mb-4">
            <div class="d-flex align-items-center gap-2">
                <span class="badge p-2 rounded-3" style="background:#B87333; color:#FFFDF9;">
                    <i class="bi bi-bank2 fs-5"></i>
                </span>
                <div>
                    <div class="fw-bold fs-6 lh-1">Fintech UMKM</div>
                    <small style="color:#E6DAC8; font-size:0.75rem;">Pinjaman Modal Usaha</small>
                </div>
            </div>
        </div>
        <a href="index.php" class="nav-link-custom">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard Admin
        </a>
        <a href="crud_pinjaman.php" class="nav-link-custom active">
            <i class="bi bi-folder-check"></i> Kelola Pinjaman (CRUD)
        </a>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow-1 p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h3 class="fw-bold mb-0" style="color:var(--brown-dark);">Kelola Pinjaman Modal Usaha (CRUD)</h3>
                <p class="mb-0" style="color:var(--brown-med);">Tambah, edit, tampilkan, dan hapus pengajuan UMKM secara langsung.</p>
            </div>
            <a href="index.php" class="btn rounded-3 border" style="background:var(--ivory-card); border-color:var(--border-warm)!important; color:var(--brown-main);">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <?php echo $pesan; ?>

        <!-- FORM TAMBAH / EDIT -->
        <div class="card-ivory p-4 mb-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge rounded-circle p-2" style="background:<?php echo $edit_data ? '#E6A15C' : '#4E342E'; ?>; color:#FFFDF9;">
                    <i class="bi <?php echo $edit_data ? 'bi-pencil-square' : 'bi-plus-lg'; ?>"></i>
                </span>
                <h5 class="fw-bold mb-0" style="color:var(--brown-dark);">
                    <?php
                    if ($edit_data) {
                        echo 'Edit Pengajuan Pinjaman (' . htmlspecialchars($edit_data['kode_pinjaman'], ENT_QUOTES, 'UTF-8') . ')';
                    } else {
                        echo 'Form Tambah Pengajuan Pinjaman UMKM';
                    }
                    ?>
                </h5>
            </div>

            <form method="POST" action="crud_pinjaman.php">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_pinjaman" value="<?php echo (int) $edit_data['id_pinjaman']; ?>">
                    <input type="hidden" name="id_umkm" value="<?php echo (int) $edit_data['id_umkm']; ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" style="color:var(--brown-main);">Nama Usaha (UMKM)</label>
                        <input type="text" name="nama_usaha" class="form-control rounded-3" required value="<?php echo $val_usaha; ?>" placeholder="Contoh: Kedai Kopi Nusantara">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" style="color:var(--brown-main);">Nama Pemilik</label>
                        <input type="text" name="nama_pemilik" class="form-control rounded-3" required value="<?php echo $val_pemilik; ?>" placeholder="Contoh: Rina Wijaya">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" style="color:var(--brown-main);">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control rounded-3" required value="<?php echo $val_hp; ?>" placeholder="08123456789">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="color:var(--brown-main);">Kategori Usaha</label>
                        <select name="kategori_usaha" class="form-select rounded-3" required>
                            <?php
                            $kats = array('Kuliner', 'Fashion', 'Jasa', 'Pertanian', 'Kerajinan');
                            foreach ($kats as $k) {
                                $sel = ($edit_data && $edit_data['kategori_usaha'] === $k) ? ' selected="selected"' : '';
                                echo '<option value="' . htmlspecialchars($k, ENT_QUOTES, 'UTF-8') . '"' . $sel . '>' . htmlspecialchars($k, ENT_QUOTES, 'UTF-8') . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="color:var(--brown-main);">Jumlah Pinjaman (Rp)</label>
                        <input type="number" id="inputJumlah" name="jumlah_pinjaman" class="form-control rounded-3" required min="1000000" step="1000" value="<?php echo $val_jumlah; ?>" placeholder="15000000">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="color:var(--brown-main);">Tenor (Bulan)</label>
                        <select id="inputTenor" name="tenor_bulan" class="form-select rounded-3" required>
                            <?php
                            $tenors = array(6, 12, 18, 24, 36);
                            foreach ($tenors as $t) {
                                $sel = ($edit_data && (int) $edit_data['tenor_bulan'] === $t) ? ' selected="selected"' : '';
                                echo '<option value="' . $t . '"' . $sel . '>' . $t . ' Bulan</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="color:var(--brown-main);">Status Pinjaman</label>
                        <select name="status" class="form-select rounded-3" required>
                            <?php
                            $stats = array('Menunggu', 'Disetujui', 'Lunas', 'Ditolak');
                            foreach ($stats as $s) {
                                $sel = ($edit_data && $edit_data['status'] === $s) ? ' selected="selected"' : '';
                                echo '<option value="' . htmlspecialchars($s, ENT_QUOTES, 'UTF-8') . '"' . $sel . '>' . htmlspecialchars($s, ENT_QUOTES, 'UTF-8') . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <!-- Simulasi Cicilan -->
                <div class="simulasi-box mt-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="small" style="color:var(--brown-main);">
                        <i class="bi bi-calculator-fill me-1" style="color:var(--caramel);"></i>
                        Estimasi Cicilan / Bulan (Bunga flat <strong>1,5%</strong>/bln):
                    </div>
                    <div id="previewCicilan" class="fw-bold fs-6" style="color:var(--brown-dark);">Rp 0</div>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <?php if ($edit_data): ?>
                        <button type="submit" name="update" class="btn btn-warning fw-bold px-4 rounded-3">
                            <i class="bi bi-check2-circle"></i> Simpan Perubahan
                        </button>
                        <a href="crud_pinjaman.php" class="btn rounded-3 border" style="background:var(--ivory-soft); border-color:var(--border-warm)!important; color:var(--brown-main);">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="tambah" class="btn btn-caramel fw-bold px-4 rounded-3">
                            <i class="bi bi-plus-circle"></i> Simpan Pengajuan
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        
        <div class="card-ivory p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0" style="color:var(--brown-dark);">Daftar Pinjaman Modal Usaha</h5>
                    <small style="color:var(--brown-med);">Kelola status, edit data, atau hapus pengajuan UMKM</small>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Usaha</th>
                            <th>Pemilik</th>
                            <th>Pinjaman</th>
                            <th>Tenor</th>
                            <th>Cicilan / Bln</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($data_pinjaman && mysqli_num_rows($data_pinjaman) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($data_pinjaman)): ?>
                                <tr>
                                    <td><span class="badge border fw-bold" style="background:var(--ivory-soft); color:var(--brown-dark); border-color:var(--border-warm)!important;"><?php echo htmlspecialchars($row['kode_pinjaman'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                                    <td>
                                        <div class="fw-semibold"><?php echo htmlspecialchars($row['nama_usaha'], ENT_QUOTES, 'UTF-8'); ?></div>
                                        <small style="color:var(--brown-med);"><?php echo htmlspecialchars($row['kategori_usaha'], ENT_QUOTES, 'UTF-8'); ?></small>
                                    </td>
                                    <td>
                                        <div><?php echo htmlspecialchars($row['nama_pemilik'], ENT_QUOTES, 'UTF-8'); ?></div>
                                        <small style="color:var(--brown-med);"><?php echo htmlspecialchars($row['no_hp'], ENT_QUOTES, 'UTF-8'); ?></small>
                                    </td>
                                    <td class="fw-semibold">Rp <?php echo number_format((float) $row['jumlah_pinjaman'], 0, ',', '.'); ?></td>
                                    <td><?php echo (int) $row['tenor_bulan']; ?> Bln</td>
                                    <td class="fw-semibold" style="color:#8D5524;">Rp <?php echo number_format((float) $row['cicilan_per_bulan'], 0, ',', '.'); ?></td>
                                    <td>
                                        <?php
                                        $badge = 'bg-warning text-dark';
                                        if ($row['status'] === 'Disetujui') {
                                            $badge = 'bg-success';
                                        } elseif ($row['status'] === 'Lunas') {
                                            $badge = 'bg-primary';
                                        } elseif ($row['status'] === 'Ditolak') {
                                            $badge = 'bg-danger';
                                        }
                                        ?>
                                        <span class="badge rounded-pill <?php echo $badge; ?>"><?php echo htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="crud_pinjaman.php?edit=<?php echo (int) $row['id_pinjaman']; ?>" class="btn btn-sm btn-outline-warning text-dark rounded-2 me-1">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="hapus.php?id=<?php echo (int) $row['id_umkm']; ?>" class="btn btn-sm btn-outline-danger rounded-2" onclick="return confirm('Yakin ingin menghapus data pinjaman UMKM ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-4" style="color:var(--brown-med);">Belum ada data pinjaman UMKM.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
function updateSimulasi() {
    const jumlah = parseFloat(document.getElementById('inputJumlah').value) || 0;
    const tenor = parseInt(document.getElementById('inputTenor').value, 10) || 1;
    const bunga = 0.015;
    const cicilan = jumlah > 0 ? (jumlah / tenor) + (jumlah * bunga) : 0;
    document.getElementById('previewCicilan').textContent = 'Rp ' + Math.round(cicilan).toLocaleString('id-ID');
}

document.getElementById('inputJumlah').addEventListener('input', updateSimulasi);
document.getElementById('inputTenor').addEventListener('change', updateSimulasi);
updateSimulasi();
</script>
</body>
</html>