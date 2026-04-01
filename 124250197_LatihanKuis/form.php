<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Adopsi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

</head>

<body class="bg-form">

    <div class="container d-flex justify-content-center align-items-center vh-100">

        <div class="card form-card p-4 shadow">

            <h4 class="text-center mb-2">Adopsi Meng</h4>
            <p class="text-center text-muted">Saatnya membawa anak bulu untuk menghiburmu!</p>

            <form action="hasil.php" method="POST">

                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap anda"
                        required>
                </div>

                <div class="mb-3">
                    <label>Kucing Pilihan</label>
                    <select name="kucing" class="form-select" required>
                        <option disabled selected>Meng available</option>
                        <option value="Meimei-9000000">Meimei (9000k)</option>
                        <option value="Raafid-6000000">Raafid (6000k)</option>
                        <option value="Akma-2000000">Akma (2000k)</option>
                        <option value="Samiii-1300000">Samiii (1300k)</option>
                        <option value="Jarjitt-7000000">Jarjitt (7000k)</option>
                        <option value="Yantoo-3800000">Yantoo (3800k)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Alamat Rumah</label>
                    <textarea name="alamat" class="form-control" placeholder="Tulis Alamat Rumah Anda"
                        required></textarea>
                </div>

                <div class="mb-3">
                    <label>Tambahan untuk meng</label><br>

                    <label class="badge bg-light text-dark border me-2">
                        <input type="checkbox" name="tambahan[]" value="Vaksin-500000"> Vaksin (500k)
                    </label>

                    <label class="badge bg-light text-dark border me-2">
                        <input type="checkbox" name="tambahan[]" value="Aksesoris-150000"> Baju dan Aksesoris (150k)
                    </label>

                    <label class="badge bg-light text-dark border me-2">
                        <input type="checkbox" name="tambahan[]" value="Snack-100000"> Snack (100k)
                    </label>

                    <label class="badge bg-light text-dark border me-2">
                        <input type="checkbox" name="tambahan[]" value="Kandang-1200000"> Kandang Kucing (1200k)
                    </label>

                </div>

                <div class="mb-3">
                    <label>Metode Pembayaran</label>
                    <select name="metode" class="form-select" required>
                        <option disabled selected>Pilih metode</option>
                        <option>QRIS</option>
                        <option>Dana</option>
                        <option>Gopay</option>
                        <option>Ovo</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-warning w-100">
                    Adopsi Sekarang
                </button>

            </form>

        </div>
    </div>

</body>

</html>