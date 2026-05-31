<?php
include 'koneksi.php';

// Inisialisasi variabel default agar tidak memicu error blank screen
$customer_name = "-";
$order_no = "-";
$order_date = "-";
$penjualan_id = 0;

// JIKA FILE INI MENERIMA KIRIMAN FORM DARI INDEX.PHP
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nama_pelanggan'])) {
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $tanggal_sekarang = date('Y-m-d H:i:s');
    
    // Generate Nomor Order Acak
    $nomor_order = "ORD-" . date('Ymd') . "-" . strtoupper(substr(md5(time()), 0, 4));

    if (!empty($nama_pelanggan)) {
        // 1. Simpan ke Tabel Pelanggan
        mysqli_query($koneksi, "INSERT INTO pelanggan (nama) VALUES ('$nama_pelanggan')");
        $pelanggan_id = mysqli_insert_id($koneksi);

        // 2. Simpan ke Tabel Penjualan Utama (Masuk ke laporan.php)
        mysqli_query($koneksi, "INSERT INTO penjualan (nomor_order, tanggal, pelanggan_id) VALUES ('$nomor_order', '$tanggal_sekarang', '$pelanggan_id')");
        $penjualan_id = mysqli_insert_id($koneksi);

        // 3. Simpan Rincian Item Pilihan Pelanggan
        if (isset($_POST['jumlah']) && is_array($_POST['jumlah'])) {
            foreach ($_POST['jumlah'] as $menu_id => $qty) {
                $qty = (int)$qty;
                if ($qty > 0) {
                    mysqli_query($koneksi, "INSERT INTO detail (penjualan_id, menu_id, jumlah) VALUES ('$penjualan_id', '$menu_id', '$qty')");
                }
            }
        }
        
        // Pasang data baru untuk ditampilkan ke struk langsung
        $customer_name = $nama_pelanggan;
        $order_no = $nomor_order;
        $order_date = date('d M Y · H:i', strtotime($tanggal_sekarang)) . " WITA";
    }
} else {
    // Pengaman jika halaman sukses di-refresh manual atau diakses langsung tanpa checkout
    $customer_name = "Guest";
    $order_no = "ORDER-EMPTY";
    $order_date = date('d M Y · H:i') . " WITA";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mono Space - Receipt</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #faf8f5;
            color: #2b1810;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .receipt-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(62, 39, 35, 0.05);
            padding: 40px 30px;
            max-width: 450px;
            width: 100%;
            border: 1px solid #eae6df;
        }

        .success-icon {
            color: #2e7d32;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .brand-title {
            font-weight: 700;
            color: #3e2723;
            font-size: 1.5rem;
        }

        .quote-text {
            font-style: italic;
            font-size: 0.82rem;
            color: #8d6e63;
        }

        .info-label {
            font-size: 0.88rem;
            color: #7c726e;
        }

        .info-value {
            font-size: 0.88rem;
            font-weight: 600;
            color: #2b1810;
            text-align: right;
        }

        .item-list {
            font-family: 'Share Tech Mono', monospace;
            border-top: 1px dashed #eae6df;
            border-bottom: 1px dashed #eae6df;
            padding: 15px 0;
            margin: 20px 0;
            font-size: 0.92rem;
        }

        .total-section {
            font-weight: 700;
            color: #3e2723;
        }

        .btn-order-more {
            background-color: transparent;
            border: 1px solid #eae6df;
            color: #795548;
            border-radius: 12px;
            padding: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            display: block;
            margin-top: 25px;
        }

        .btn-order-more:hover {
            background-color: #3e2723;
            color: #ffffff;
            border-color: #3e2723;
        }
    </style>
</head>
<body>

<div class="receipt-card text-center">
    <div class="success-icon">✓</div>
    <div class="brand-title mb-1">☕ Mono Space</div>
    <div class="quote-text mb-4">"When logic takes a break, caffeine takes over."</div>

    <!-- Tampilan Informasi Metadata -->
    <div class="row g-2 text-start my-2">
        <div class="col-4 info-label">Brewed for</div>
        <div class="col-8 info-value"><?= htmlspecialchars($customer_name); ?></div>
        
        <div class="col-4 info-label">Order No.</div>
        <div class="col-8 info-value"><?= htmlspecialchars($order_no); ?></div>
        
        <div class="col-4 info-label">Date</div>
        <div class="col-8 info-value"><?= htmlspecialchars($order_date); ?></div>
    </div>

    <!-- Rincian Item Belanjaan -->
    <div class="item-list text-start">
        <?php
        $total_harga = 0;
        
        // Tarik data rincian menu yang baru diinputkan
        $query_detail = mysqli_query($koneksi, "
            SELECT d.jumlah, m.nama, m.harga 
            FROM detail d 
            JOIN menu m ON d.menu_id = m.menu_id 
            WHERE d.penjualan_id = '$penjualan_id'
        ");

        if ($penjualan_id > 0 && mysqli_num_rows($query_detail) > 0) {
            while ($item = mysqli_fetch_assoc($query_detail)) {
                $subtotal = $item['harga'] * $item['jumlah'];
                $total_harga += $subtotal;
                ?>
                <div class="d-flex justify-content-between mb-1">
                    <span><?= htmlspecialchars($item['nama']); ?> (x<?= $item['jumlah']; ?>)</span>
                    <span>Rp <?= number_format($subtotal, 0, ',', '.'); ?></span>
                </div>
                <?php
            }
        } else {
            echo "<div class='text-center text-muted py-2'>No items selected</div>";
        }
        ?>
    </div>

    <!-- Total Perhitungan Akhir -->
    <div class="d-flex justify-content-between align-items-center text-start total-section my-3">
        <span class="fs-6 text-uppercase" style="letter-spacing: 1px;">TOTAL</span>
        <span class="fs-4">Rp <?= number_format($total_harga, 0, ',', '.'); ?></span>
    </div>

    <p class="text-muted small px-2 mt-4" style="font-size: 0.78rem; line-height: 1.4;">
        Thank you for taking a break with us!<br>
        <strong>Please screenshot this receipt</strong> and show it to the cashier counter to complete your payment. Enjoy your time!
    </p>

    <a href="index.php" class="btn-order-more">← Order More</a>
</div>

</body>
</html>