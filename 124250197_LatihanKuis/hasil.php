<?php
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$metode = $_POST['metode'];

list($namaKucing, $hargaKucing) = explode("-", $_POST['kucing']);

$totalTambahan = 0;
$listTambahan = [];

if (!empty($_POST['tambahan'])) {
    foreach ($_POST['tambahan'] as $item) {
        list($namaItem, $hargaItem) = explode("-", $item);
        $totalTambahan += $hargaItem;
        $listTambahan[] = [$namaItem, $hargaItem];
    }
}

$totalAkhir = $hargaKucing + $totalTambahan;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hasil Adopsi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

</head>

<body class="bg-hasil">

    <div class="container d-flex justify-content-center align-items-center vh-100">

        <div class="card hasil-card p-4 shadow">

            <div class="notif-box mb-3">
                <div class="d-flex">
                    <div>
                        <b>Terima kasih <?php echo $nama; ?> mau mengadopsi si <?php echo $namaKucing; ?></b><br>
                    </div>
                </div>
            </div>

            <h5 class="text-center mb-3">Detail Adopsi</h5>

            <p><b>Nama :</b> <?php echo $nama; ?></p>
            <p><b>Kucing :</b> <?php echo $namaKucing; ?></p>
            <p><b>Alamat :</b> <?php echo $alamat; ?></p>
            <p><b>Payment :</b> <?php echo $metode; ?></p>

            <hr>

            <p><b>Harga Meng :</b> Rp <?php echo number_format($hargaKucing); ?></p>

            <p><b>Tambahan :</b></p>
            <ul>
                <?php
                if (!empty($listTambahan)) {
                    foreach ($listTambahan as $item) {
                        echo "<li>$item[0] (Rp " . number_format($item[1]) . ")</li>";
                    }
                } else {
                    echo "<li>Tidak ada</li>";
                }
                ?>
            </ul>

            <p><b>Total Tambahan :</b> Rp <?php echo number_format($totalTambahan); ?></p>

            <hr>

            <p class="text-center total-text">
                🔥 Total Akhir: Rp <?php echo number_format($totalAkhir); ?>
            </p>

            <div class="text-center">
                <a href="index.html" class="btn btn-warning">Kembali</a>
            </div>

        </div>
    </div>

</body>

</html>