<?php
include 'koneksi.php';

$total_dana = 0;
$q_total_dana = mysqli_query($koneksi, "SELECT SUM(jumlah_pinjaman) AS total FROM pinjaman WHERE status IN ('Disetujui','Lunas')");
if ($q_total_dana) {
    $row_dana = mysqli_fetch_assoc($q_total_dana);
    if ($row_dana && $row_dana['total'] !== null) {
        $total_dana = (float) $row_dana['total'];
    }
}

$total_umkm = 0;
$q_total_umkm = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM umkm");
if ($q_total_umkm) {
    $row_umkm = mysqli_fetch_assoc($q_total_umkm);
    if ($row_umkm && $row_umkm['total'] !== null) {
        $total_umkm = (int) $row_umkm['total'];
    }
}

$menunggu = 0;
$q_menunggu = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pinjaman WHERE status = 'Menunggu'");
if ($q_menunggu) {
    $row_menunggu = mysqli_fetch_assoc($q_menunggu);
    if ($row_menunggu && $row_menunggu['total'] !== null) {
        $menunggu = (int) $row_menunggu['total'];
    }
}

$lunas = 0;
$q_lunas = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pinjaman WHERE status = 'Lunas'");
if ($q_lunas) {
    $row_lunas = mysqli_fetch_assoc($q_lunas);
    if ($row_lunas && $row_lunas['total'] !== null) {
        $lunas = (int) $row_lunas['total'];
    }
}

$q_terbaru = mysqli_query(
    $koneksi,
    "SELECT p.*, u.nama_usaha, u.nama_pemilik, u.kategori_usaha
     FROM pinjaman p
     JOIN umkm u ON p.id_umkm = u.id_umkm
     ORDER BY p.id_pinjaman DESC LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Pinjaman Modal Usaha UMKM</title>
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
            box-shadow: 4px 0 24px rgba(44, 26, 18, 0.12);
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
        .hero-banner {
            background: linear-gradient(120deg, #2C1A12 0%, #5D4037 58%, #8D5524 100%);
            border-radius: 20px;
            color: #FFFDF9;
            padding: 26px 30px;
            box-shadow: 0 12px 28px rgba(44, 26, 18, 0.15);
            border: 1px solid rgba(255, 253, 249, 0.12);
        }
        .card-ivory {
            background: var(--ivory-card);
            border: 1px solid var(--border-warm);
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(78, 52, 46, 0.05);
        }
        .kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        .schema-box {
            background: var(--ivory-soft);
            border: 1px solid var(--border-warm);
            border-radius: 12px;
            padding: 12px 14px;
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
        .btn-brown {
            background-color: var(--brown-main);
            border-color: var(--brown-main);
            color: #FFFDF9;
        }
        .btn-brown:hover {
            background-color: var(--brown-dark);
            border-color: var(--brown-dark);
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
    <aside class="sidebar p-3 d-flex flex-column justify-content-between">
        <div>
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

            <div class="text-uppercase px-2 mb-2" style="font-size:0.7rem; letter-spacing:0.08em; color:#D7CCC8;">Menu Utama</div>
            <a href="index.php" class="nav-link-custom active">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard Admin
            </a>
            <a href="crud_pinjaman.php" class="nav-link-custom">
                <i class="bi bi-folder-check"></i> Kelola Pinjaman (CRUD)
            </a>
        </div>

        <div class="p-3 rounded-3" style="background: rgba(250, 246, 240, 0.08); border:1px solid rgba(250,246,240,0.12); font-size:0.78rem;">
            <div class="fw-semibold mb-1" style="color:#F5D0A9;"><i class="bi bi-database-check"></i> Database Aktif</div>
            <div style="color:#EFE6D8;">MySQL &bull; 3 Tabel Relasional</div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow-1 p-4">
        <div class="hero-banner mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge rounded-pill mb-2 px-3 py-2" style="background: rgba(250, 246, 240, 0.16); color:#FFFDF9;">
                    <i class="bi bi-shield-check"></i> Panel Administrasi Pinjaman UMKM
                </span>
                <h2 class="fw-bold mb-1">Pinjaman Modal Usaha untuk UMKM</h2>
                <p class="mb-0" style="color:#EFE6D8;">Pantau penyaluran dana, verifikasi pengajuan usaha, dan kelola data cicilan secara terstruktur.</p>
            </div>
            <a href="crud_pinjaman.php" class="btn fw-bold px-4 py-2 rounded-3 shadow-sm" style="background:#FFFDF9; color:#2C1A12;">
                <i class="bi bi-plus-circle-fill me-1" style="color:#B87333;"></i> Kelola Pinjaman (CRUD)
            </a>
        </div>

        <!-- KPI Cards -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card-ivory p-3 h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small fw-medium" style="color:var(--brown-med);">Total Dana Disalurkan</div>
                            <div class="fs-5 fw-bold mt-1" style="color:var(--brown-dark);">Rp <?php echo number_format($total_dana, 0, ',', '.'); ?></div>
                        </div>
                        <div class="kpi-icon" style="background:#EFE2D0; color:#5D4037;">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>
                    <div class="mt-3 small fw-semibold" style="color:#8D5524;"><i class="bi bi-graph-up-arrow"></i> Disetujui &amp; Lunas</div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card-ivory p-3 h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small fw-medium" style="color:var(--brown-med);">UMKM Terdaftar</div>
                            <div class="fs-4 fw-bold mt-1" style="color:var(--brown-dark);"><?php echo $total_umkm; ?> <span class="fs-6 fw-normal" style="color:var(--brown-med);">Usaha</span></div>
                        </div>
                        <div class="kpi-icon" style="background:#E6D5C1; color:#4E342E;">
                            <i class="bi bi-shop"></i>
                        </div>
                    </div>
                    <div class="mt-3 small fw-semibold" style="color:#6D4C41;"><i class="bi bi-people"></i> Pelaku usaha aktif</div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card-ivory p-3 h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small fw-medium" style="color:var(--brown-med);">Menunggu Verifikasi</div>
                            <div class="fs-4 fw-bold mt-1" style="color:var(--brown-dark);"><?php echo $menunggu; ?> <span class="fs-6 fw-normal" style="color:var(--brown-med);">Berkas</span></div>
                        </div>
                        <div class="kpi-icon" style="background:#FBE9D0; color:#A15C1B;">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>
                    <div class="mt-3 small fw-semibold" style="color:#A15C1B;"><i class="bi bi-clock"></i> Perlu ditinjau admin</div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card-ivory p-3 h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small fw-medium" style="color:var(--brown-med);">Pinjaman Lunas</div>
                            <div class="fs-4 fw-bold mt-1" style="color:var(--brown-dark);"><?php echo $lunas; ?> <span class="fs-6 fw-normal" style="color:var(--brown-med);">Akun</span></div>
                        </div>
                        <div class="kpi-icon" style="background:#E3EDE5; color:#2E5A3E;">
                            <i class="bi bi-patch-check-fill"></i>
                        </div>
                    </div>
                    <div class="mt-3 small fw-semibold" style="color:#2E5A3E;"><i class="bi bi-check2-circle"></i> Pembayaran selesai</div>
                </div>
            </div>
        </div>

        <!-- Rancangan DB -->
        <div class="card-ivory p-4 mb-4">
            <h6 class="fw-bold mb-1" style="color:var(--brown-dark);">Rancangan Database (ERD)</h6>
            <small class="d-block mb-3" style="color:var(--brown-med);">Relasi tabel utama pada <code>db_pinjaman_umkm</code></small>

            <div class="row g-3">
                <div class="col-md-4">
                    <div class="schema-box h-100">
                        <div class="fw-bold small" style="color:#4E342E;"><i class="bi bi-table"></i> 1. admin</div>
                        <div style="font-size:0.78rem; color:#6D4C41;"><code>id_admin</code> (PK), nama_admin, email, password</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="schema-box h-100">
                        <div class="fw-bold small" style="color:#5D4037;"><i class="bi bi-table"></i> 2. umkm</div>
                        <div style="font-size:0.78rem; color:#6D4C41;"><code>id_umkm</code> (PK), nama_usaha, nama_pemilik, no_hp, kategori_usaha, alamat</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="schema-box h-100" style="background:#EFE2D0;">
                        <div class="fw-bold small" style="color:#2C1A12;"><i class="bi bi-table"></i> 3. pinjaman</div>
                        <div style="font-size:0.78rem; color:#4E342E;"><code>id_pinjaman</code> (PK), kode_pinjaman, <code>id_umkm</code> (FK), jumlah_pinjaman, bunga_persen, tenor_bulan, cicilan_per_bulan, status, tanggal_pengajuan</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Pengajuan Terbaru -->
        <div class="card-ivory p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-0" style="color:var(--brown-dark);">Pengajuan Pinjaman Terbaru</h6>
                    <small style="color:var(--brown-med);">5 data pengajuan modal usaha terakhir yang masuk</small>
                </div>
                <a href="crud_pinjaman.php" class="btn btn-sm btn-brown rounded-2">Lihat Semua &amp; Kelola</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Usaha &amp; Kategori</th>
                            <th>Pemilik</th>
                            <th>Jumlah Pinjaman</th>
                            <th>Tenor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($q_terbaru && mysqli_num_rows($q_terbaru) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($q_terbaru)): ?>
                                <tr>
                                    <td><span class="badge border fw-bold" style="background:var(--ivory-soft); color:var(--brown-dark); border-color:var(--border-warm)!important;"><?php echo htmlspecialchars($row['kode_pinjaman'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                                    <td>
                                        <div class="fw-semibold"><?php echo htmlspecialchars($row['nama_usaha'], ENT_QUOTES, 'UTF-8'); ?></div>
                                        <small style="color:var(--brown-med);"><?php echo htmlspecialchars($row['kategori_usaha'], ENT_QUOTES, 'UTF-8'); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['nama_pemilik'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="fw-semibold">Rp <?php echo number_format((float) $row['jumlah_pinjaman'], 0, ',', '.'); ?></td>
                                    <td><?php echo (int) $row['tenor_bulan']; ?> Bulan</td>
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
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4" style="color:var(--brown-med);">Belum ada data pengajuan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>