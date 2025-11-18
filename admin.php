<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Butik</title>
    <link rel="stylesheet" href="css/adminpage.css">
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
            <h2></h2>
            <ul>
                <li><a href="adminpage.php"><i class="zmdi zmdi-accounts"></i>Data Pengguna</a></li>
                <li><a href="stokbarang.php"><i class="zmdi zmdi-store"></i> Stok Barang</a></li>
                <li><a href="riwayatpesanan.php"><i class="zmdi zmdi-file-text"></i> Riwayat Pesanan</a></li>
                <li class="dropdown">
                    <a href="#"><i class="zmdi zmdi zmdi-account"></i> Akun</a>
                    <ul class="dropdown-menu">
                        <li><a href="pekerja.php">Pekerja</a></li>
                        <li><a href="kasir.php">Kasir</a></li>
                    </ul>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <h1>Daftar Akun Pengguna</h1>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data akan dimasukkan di sini -->
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <div id="logoutModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Apakah Anda yakin ingin logout?</h2>
            <button id="confirmLogout">Logout</button>
            <button id="cancelLogout">Batal</button>
        </div>
    </div>

    <script src="js/admin.js"></script>
</body>
</html>
