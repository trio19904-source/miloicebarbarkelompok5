<?php
// ==========================================================
// ALGORITMA PEMESANAN UMKM : MILO ICE BARBAR
// Alamat : Jl. Pramuka Bengkalis
// ==========================================================

// 1. DATA MENU (Array Asosiatif)
$daftar_menu = [
    "kopmil"         => ["nama" => "Kopmil (Kopi Milo)", "harga" => 12000],
    "milo_barbar"    => ["nama" => "Milo Ice Bar Bar",   "harga" => 10000],
    "coffe_bland"    => ["nama" => "Coffe Ice Bland",    "harga" => 8000],
    "coffe_cincau"   => ["nama" => "Coffe Ice Cincau",   "harga" => 8000],
    "sirup_abc"      => ["nama" => "Sirup ABC",          "harga" => 5000],
    "kukubima_biasa" => ["nama" => "Kukubima Biasa",     "harga" => 5000],
    "kukubima_susu"  => ["nama" => "Kukubima Susu",      "harga" => 8000],
    "extrajos_biasa" => ["nama" => "Extrajos Biasa",     "harga" => 5000],
    "extrajos_susu"  => ["nama" => "Extrajos Susu",      "harga" => 8000],
];

// Variabel awal untuk hasil proses
$sudah_proses  = false;
$nama_pembeli  = "";
$uang_bayar    = 0;
$total_bayar   = 0;
$kembalian     = 0;
$pesan_error   = "";
$detail_order  = [];

// 2. PROSES ALGORITMA SAAT TOMBOL "HITUNG PESANAN" DIKLIK (POST)
if (isset($_POST['proses'])) {
    $sudah_proses = true;
    $nama_pembeli = htmlspecialchars($_POST['nama_pembeli'] ?? "Pelanggan");
    $uang_bayar   = (int) ($_POST['uang_bayar'] ?? 0);
    $jumlah_beli  = $_POST['jumlah'] ?? [];

    // 3. PERULANGAN (FOREACH) UNTUK MENGHITUNG SUBTOTAL & TOTAL
    foreach ($daftar_menu as $kode => $item) {
        $qty = isset($jumlah_beli[$kode]) ? (int) $jumlah_beli[$kode] : 0;

        // Percabangan: hanya proses menu yang dipesan (qty > 0)
        if ($qty > 0) {
            $subtotal = $item['harga'] * $qty;
            $total_bayar = $total_bayar + $subtotal;

            $detail_order[] = [
                "nama"     => $item['nama'],
                "harga"    => $item['harga'],
                "qty"      => $qty,
                "subtotal" => $subtotal
            ];
        }
    }

    // 4. PERCABANGAN (IF / ELSE) VALIDASI PESANAN & PEMBAYARAN
    if ($total_bayar == 0) {
        $pesan_error = "Silakan isi jumlah minimal 1 minuman terlebih dahulu.";
    } elseif ($uang_bayar < $total_bayar) {
        $kurang = $total_bayar - $uang_bayar;
        $pesan_error = "Uang bayar kurang Rp " . number_format($kurang, 0, ',', '.');
    } else {
        $kembalian = $uang_bayar - $total_bayar;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Milo Ice Barbar - Jl. Pramuka Bengkalis</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f1ea;
            color: #2c1e16;
            margin: 0;
            padding: 24px;
        }
        .container {
            max-width: 780px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px;
            border: 1px solid #d6ccc2;
            border-radius: 8px;
        }
        h1 {
            margin: 0 0 4px 0;
            color: #4a2511;
        }
        .alamat {
            margin: 0 0 20px 0;
            color: #6b5b53;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        th, td {
            border: 1px solid #d6ccc2;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #4a2511;
            color: #ffffff;
        }
        input[type="text"], input[type="number"] {
            padding: 8px;
            border: 1px solid #bfa999;
            border-radius: 4px;
            width: 100%;
            box-sizing: border-box;
        }
        .input-qty {
            width: 70px !important;
            text-align: center;
        }
        .form-group {
            margin-bottom: 14px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .btn {
            background-color: #4a2511;
            color: #ffffff;
            border: none;
            padding: 12px 20px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #633319;
        }
        .struk {
            margin-top: 24px;
            padding: 16px;
            background-color: #faf7f2;
            border: 1px solid #d6ccc2;
            border-radius: 6px;
        }
        .error {
            margin-top: 20px;
            padding: 12px;
            background-color: #fde8e8;
            color: #9b1c1c;
            border: 1px solid #f8b4b4;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Milo Ice Barbar</h1>
    <p class="alamat">Alamat: Jl. Pramuka Bengkalis</p>

    <!-- FORM INPUT PEMESANAN -->
    <form method="POST" action="">
        <div class="form-group">
            <label for="nama_pembeli">Nama Pembeli:</label>
            <input type="text" id="nama_pembeli" name="nama_pembeli" placeholder="Contoh: Budi" required>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Menu</th>
                    <th>Harga</th>
                    <th>Jumlah Beli</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($daftar_menu as $kode => $item) :
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $item['nama']; ?></td>
                    <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                    <td>
                        <input
                            type="number"
                            class="input-qty"
                            name="jumlah[<?php echo $kode; ?>]"
                            value="0"
                            min="0"
                        >
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="form-group">
            <label for="uang_bayar">Uang Pembayaran (Rp):</label>
            <input type="number" id="uang_bayar" name="uang_bayar" placeholder="Contoh: 50000" min="0" required>
        </div>

        <button type="submit" name="proses" class="btn">Hitung Total Pesanan</button>
    </form>

    <!-- OUTPUT HASIL ALGORITMA -->
    <?php if ($sudah_proses) : ?>
        <?php if ($pesan_error != "") : ?>
            <div class="error">
                <strong>Perhatian:</strong> <?php echo $pesan_error; ?>
            </div>
        <?php else : ?>
            <div class="struk">
                <h3>Struk Pemesanan - Milo Ice Barbar</h3>
                <p><strong>Nama Pembeli:</strong> <?php echo $nama_pembeli; ?></p>
                <p><strong>Lokasi Outlet:</strong> Jl. Pramuka Bengkalis</p>

                <table>
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detail_order as $order) : ?>
                        <tr>
                            <td><?php echo $order['nama']; ?></td>
                            <td>Rp <?php echo number_format($order['harga'], 0, ',', '.'); ?></td>
                            <td><?php echo $order['qty']; ?></td>
                            <td>Rp <?php echo number_format($order['subtotal'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <p><strong>Total Bayar:</strong> Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></p>
                <p><strong>Uang Dibayar:</strong> Rp <?php echo number_format($uang_bayar, 0, ',', '.'); ?></p>
                <p><strong>Kembalian:</strong> Rp <?php echo number_format($kembalian, 0, ',', '.'); ?></p>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

</body>
</html>