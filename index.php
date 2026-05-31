<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mono Space - Order Menu</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #faf8f5;
            color: #2b1810;
            padding-bottom: 100px;
        }

        /* Navigasi Kategori Melayang */
        .category-scroller {
            position: sticky;
            top: 0;
            z-index: 1020;
            background-color: #faf8f5;
            padding: 12px 0;
            overflow-x: auto;
            white-space: nowrap;
            display: flex;
            gap: 10px;
            border-bottom: 1px solid #eae6df;
        }

        .category-scroller::-webkit-scrollbar {
            display: none;
        }

        .btn-category {
            background-color: #ffffff;
            border: 1px solid #eae6df;
            color: #795548;
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-category.active, .btn-category:hover {
            background-color: #3e2723;
            color: #ffffff;
            border-color: #3e2723;
            box-shadow: 0 4px 10px rgba(62, 39, 35, 0.15);
        }

        /* Desain Kartu Menu Premium */
        .menu-card {
            background: #ffffff;
            border: 1px solid #eae6df;
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-bottom: 20px;
        }

        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(62, 39, 35, 0.06);
        }

        .menu-img {
            height: 160px;
            object-fit: cover;
            width: 100%;
        }

        .category-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #3e2723;
            margin-top: 35px;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 2px solid #eae6df;
            scroll-margin-top: 80px;
        }
    </style>
</head>
<body>

<div class="container px-3">
    <div class="py-4 text-center">
        <h3 class="text-muted small m-0"><i> what are you craving?</i></h3>
        <h2 class="fw-bold m-0" style="color: #3e2723;">☕ mono space</h2>
        <p class="text-muted small m-0"><b>when logic takes a break, caffeine takes over</b></p>
    </div>

    <div class="category-scroller container">
        <div class="btn-category active" onclick="scrollToCategory('coffee-sec', this)">☕ coffe series</div>
        <div class="btn-category" onclick="scrollToCategory('milk-based-sec', this)">🍵 milk-based series</div>
        <div class="btn-category" onclick="scrollToCategory('food-sec', this)">🍰 food series</div>
    </div>

    <form action="sukses.php" method="POST">
        
        <div class="card p-3 border-0 shadow-sm rounded-4 mt-3 mb-2">
            <label class="form-label fw-bold small text-secondary" style="letter-spacing: 1px;">Brewed for:</label>
            <input type="text" name="nama_pelanggan" class="form-control rounded-3" placeholder="type your name here..." required>
        </div>

        <div id="coffee-sec" class="category-title">☕ coffee series</div>
        <div class="row">
            <?php
            $query_kopi = mysqli_query($koneksi, "SELECT * FROM menu WHERE kategori LIKE '%coffee%'");
            while($row = mysqli_fetch_assoc($query_kopi)) {
            ?>
                <div class="col-6 col-md-4">
                    <div class="menu-card">
                        <img src="img/<?= $row['gambar']; ?>" class="menu-img" alt="<?= $row['nama']; ?>">
                        <div class="p-3">
                            <h6 class="fw-bold mb-1 text-truncate"><?= $row['nama']; ?></h6>
                            <p class="text-secondary small mb-2">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
                            <input type="number" name="jumlah[<?= $row['menu_id']; ?>]" class="form-control form-control-sm text-center" min="0" value="0">
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div id="milk-based" class="category-title">🍵 milk-based series</div>
        <div class="row">
            <?php
            $query_non = mysqli_query($koneksi, "SELECT * FROM menu WHERE kategori LIKE '%milk-based%'");
            while($row = mysqli_fetch_assoc($query_non)) {
            ?>
                <div class="col-6 col-md-4">
                    <div class="menu-card">
                        <img src="img/<?= $row['gambar']; ?>" class="menu-img" alt="<?= $row['nama']; ?>">
                        <div class="p-3">
                            <h6 class="fw-bold mb-1 text-truncate"><?= $row['nama']; ?></h6>
                            <p class="text-secondary small mb-2">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
                            <input type="number" name="jumlah[<?= $row['menu_id']; ?>]" class="form-control form-control-sm text-center" min="0" value="0">
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div id="food-sec" class="category-title">🍰 food &amp; pastry</div>
        <div class="row">
            <?php
            $query_des = mysqli_query($koneksi, "SELECT * FROM menu WHERE kategori = 'food'");
            while($row = mysqli_fetch_assoc($query_des)) {
            ?>
                <div class="col-6 col-md-4">
                    <div class="menu-card">
                        <img src="img/<?= $row['gambar']; ?>" class="menu-img" alt="<?= $row['nama']; ?>">
                        <div class="p-3">
                            <h6 class="fw-bold mb-1 text-truncate"><?= $row['nama']; ?></h6>
                            <p class="text-secondary small mb-2">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
                            <input type="number" name="jumlah[<?= $row['menu_id']; ?>]" class="form-control form-control-sm text-center" min="0" value="0">
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="fixed-bottom p-3 bg-white border-top text-center" style="z-index: 1030;">
            <button type="submit" class="btn w-100 py-2.5 fw-bold rounded-3" style="background-color: #3e2723; color: white;">
                🛒Order Now →
            </button>
        </div>

    </form>
</div>

<script>
function scrollToCategory(idTarget, elementTombol) {
    const targetElement = document.getElementById(idTarget);
    if (targetElement) {
        targetElement.scrollIntoView({ behavior: 'smooth' });
    }
    const seluruhTombol = document.querySelectorAll('.btn-category');
    seluruhTombol.forEach(btn => btn.classList.remove('active'));
    elementTombol.classList.add('active');
}
</script>

</body>
</html>