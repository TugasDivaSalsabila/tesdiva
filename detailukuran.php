<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Ukuran</title>
    <link rel="stylesheet" href="css/detailukuran.css">
    <link rel="stylesheet" href="fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="navbar">
        <div class="logo">Syakirah Butik</div>
        <div class="logout">
            <a href="logout.php" id="logoutButton"><i class="fas fa-power-off"></i></a>
        </div>
    </div>

    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <ul>
                <li><a href="detailukuran.php"><i class="zmdi zmdi-info-outline"></i>Detail Ukuran</a></li>
                <li><a href="#"><i class="zmdi zmdi-arrow-left"></i> Kembali</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Form untuk Customer dan Detail Ukuran -->
            <form action="simpan_detail.php" method="POST">
                <div class="input-form">
                    <h2>Detail Ukuran Baju</h2>
                    <label for="lingkar_dada">Lingkar Dada (cm):</label>
                    <input type="text" id="lingkar_dada" name="lingkar_dada" required>

                    <label for="bahu">Bahu (cm):</label>
                    <input type="text" id="bahu" name="bahu" required>

                    <label for="pinggang">Pinggang (cm):</label>
                    <input type="text" id="pinggang" name="pinggang" required>

                    <label for="pinggul">Pinggul (cm):</label>
                    <input type="text" id="pinggul" name="pinggul" required>

                    <label for="lengan">Lengan (cm):</label>
                    <input type="text" id="lengan" name="lengan" required>

                    <label for="lingkar_pergelangan">Lingkar Pergelangan (cm):</label>
                    <input type="text" id="lingkar_pergelangan" name="lingkar_pergelangan" required>

                    <label for="panjang_tangan">Panjang Tangan (cm):</label>
                    <input type="text" id="panjang_tangan" name="panjang_tangan" required>

                    <label for="panjang_baju">Panjang Baju (cm):</label>
                    <input type="text" id="panjang_baju" name="panjang_baju" required>

                    <button type="submit">Simpan Data</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>


</body>
</html>
