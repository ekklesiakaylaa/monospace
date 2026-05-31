<?php
include 'koneksi.php';

$kondisi_tanggal = "";
$filter_tanggal = isset($_GET['tanggal']) ? mysqli_real_escape_string($koneksi, $_GET['tanggal']) : '';

if (!empty($filter_tanggal)) {
    $kondisi_tanggal = " WHERE DATE(p.tanggal) = '$filter_tanggal' ";
}


// 1.LAPORAN KEUANGAN 
$query = "SELECT 
        p.penjualan_id,
        ANY_VALUE(p.nomor_order) AS nomor_order, 
        ANY_VALUE(p.tanggal) AS tanggal, 
        ANY_VALUE(pl.nama) AS nama_pelanggan,
        GROUP_CONCAT(CONCAT(m.nama, ' (x', d.jumlah, ')') SEPARATOR ', ') AS detail_pesanan,
        SUM(d.jumlah * m.harga) AS total_bayar
    FROM penjualan p
    JOIN pelanggan pl ON p.pelanggan_id = pl.pelanggan_id
    JOIN detail d ON p.penjualan_id = d.penjualan_id
    JOIN menu m ON d.menu_id = m.menu_id 
    $kondisi_tanggal
    GROUP BY p.penjualan_id
    ORDER BY ANY_VALUE(p.tanggal) DESC";

$result = mysqli_query($koneksi, $query);


// 2. QUERY FITUR 1: TOP BEST SELLER ITEMS

$query_best_seller = "SELECT m.nama, SUM(d.jumlah) as total_terjual
    FROM detail d
    JOIN menu m ON d.menu_id = m.menu_id
    GROUP BY d.menu_id
    ORDER BY total_terjual DESC
    LIMIT 3";

$result_best_seller = mysqli_query($koneksi, $query_best_seller);



// 3. QUERY FITUR 2: TOTAL PENDAPATAN & NOTA

$query_summary = mysqli_query($koneksi, "SELECT COUNT(penjualan_id) as total_orders FROM penjualan");
$data_summary = mysqli_fetch_assoc($query_summary);
$total_orders = $data_summary['total_orders'];

$query_omzet = mysqli_query($koneksi, "SELECT SUM(d.jumlah * m.harga) as total_pendapatan FROM detail d JOIN menu m ON d.menu_id = m.menu_id");
$data_omzet = mysqli_fetch_assoc($query_omzet);
$total_pendapatan = $data_omzet['total_pendapatan'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mono Space - Owner Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #faf8f5; /* Krem Estetik sesuai Menu Front-End */
            color: #2b1810;
        }
        .stat-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid #eae6df;
            box-shadow: 0 4px 15px rgba(62, 39, 35, 0.02);
        }
        .table-container {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid #eae6df;
            box-shadow: 0 4px 15px rgba(62, 39, 35, 0.02);
        }
        .table th {
            background-color: #faf8f5;
            color: #7c726e;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            border-bottom: 2px solid #eae6df;
        }
        .table td {
            border-bottom: 1px solid #f5f2eb;
        }
        .custom-badge {
            background-color: #faf8f5;
            color: #5d4037;
            border: 1px solid #eae6df;
            line-height: 1.4; 
            white-space: normal; 
            display: block;
        }
        .btn-mono {
            background-color: #3e2723;
            color: #ffffff;
            transition: all 0.2s;
        }
        .btn-mono:hover {
            background-color: #2b1810;
            color: #ffffff;
        }
        .btn-mono-outline {
            background-color: transparent;
            border: 1px solid #eae6df;
            color: #795548;
        }
        .btn-mono-outline:hover {
            background-color: #3e2723;
            color: #ffffff;
            border-color: #3e2723;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .stat-card, .table-container { border: none; box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0" style="color: #3e2723;">☕ Mono Space</h2>
            <p class="m-0" style="color: #8d6e63; font-size: 0.95rem;">Owner Dashboard &amp; Financial Overview</p>
        </div>
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-mono btn-sm rounded-3 px-3 py-2 fw-semibold">
                <i class="bi bi-printer me-2"></i>Cetak Laporan
            </button>
        </div>
    </div>

    <div class="row g-3 mb-5">
        <div class="col-12 col-md-4">
            <div class="stat-card">
                <small class="text-uppercase fw-bold d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px; color: #7c726e;">Total Pendapatan Kafe</small>
                <h3 class="fw-bold m-0" style="color: #3e2723;">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></h3>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card">
                <small class="text-uppercase fw-bold d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px; color: #7c726e;">Jumlah Nota Masuk</small>
                <h3 class="fw-bold m-0" style="color: #795548;"><?= $total_orders; ?> Orders</h3>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card">
                <small class="text-uppercase fw-bold d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px; color: #7c726e;">Top Best Seller Items</small>
                <ul class="list-unstyled m-0 p-0 row mt-1" style="font-size: 0.85rem; font-weight: 500;">
                    <?php 
                    $no = 1;
                    while($best = mysqli_fetch_assoc($result_best_seller)) {
                        echo "<li class='col-12 text-truncate' style='color: #8d6e63;'>#{$no}. {$best['nama']} ({$best['total_terjual']} pcs)</li>";
                        $no++;
                    } 
                    if($no == 1) echo "<li class='text-muted'>Belum ada data</li>";
                    ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4 align-items-end no-print">
        <div class="col-12 col-md-4">
            <form action="laporan.php" method="GET" class="d-flex gap-2">
                <div class="w-100">
                    <label class="form-label small fw-bold" style="color: #7c726e;">Filter Tanggal Nota</label>
                    <input type="date" name="tanggal" class="form-control" style="border-color: #eae6df;" value="<?= htmlspecialchars($filter_tanggal); ?>">
                </div>
                <button type="submit" class="btn btn-mono-outline align-self-end" style="height: 38px;"><i class="bi bi-filter"></i></button>
                <?php if(!empty($filter_tanggal)) { ?>
                    <a href="laporan.php" class="btn btn-mono-outline align-self-end" style="height: 38px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-arrow-clockwise"></i></a>
                <?php } ?>
            </form>
        </div>
    </div>

    <div class="table-container">
        <h5 class="fw-bold mb-4" style="color: #3e2723;"><i class="bi bi-clock-history me-2"></i>Financial Overview</h5>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Nomor Order</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Transaksi</th>
                        <th>Items Ordered</th>
                        <th class="text-end">Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) { 
                    ?>
                        <tr>
                            <td class="fw-medium" style="font-size: 0.88rem; color: #795548;"><?= htmlspecialchars($row['nomor_order']); ?></td>
                            <td class="fw-bold" style="color: #2b1810;"><?= htmlspecialchars($row['nama_pelanggan']); ?></td>
                            <td style="font-size: 0.88rem; color: #7c726e;"><i class="bi bi-calendar3 me-2"></i><?= date('d M Y · H:i', strtotime($row['tanggal'])); ?> WITA</td>
                            <td style="max-width: 300px; white-space: normal;">
                                <span class="badge custom-badge p-2 fw-normal text-start rounded-3">
                                    <?= htmlspecialchars($row['detail_pesanan'] ?? 'No Items'); ?>
                                </span>
                            </td>
                            <td class="text-end fw-bold" style="color: #3e2723; font-size: 1.05rem;">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='5' class='text-center text-muted py-4'>Tidak ada data transaksi ditemukan</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>