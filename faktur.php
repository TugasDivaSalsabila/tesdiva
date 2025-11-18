<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/faktur.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Comfortaa:wght@300..700&family=Croissant+One&family=Lora:ital,wght@0,400..700;1,400..700&family=M+PLUS+Rounded+1c&family=Martian+Mono&family=Merienda:wght@800&family=Merriweather+Sans:ital@1&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Roboto+Slab:wght@100..900&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&family=Teko:wght@300..700&family=Young+Serif&display=swap');
        </style>
    <title>Faktur</title>
    <style>

    </style>
</head>
<body>
    <div class="faktur">
        <div class="header">
            <h1>Nama Toko</h1>
            <p>Alamat Toko | Kontak</p>
        </div>
        <div class="info">
            <p>Nomor Faktur: <span id="no-faktur">#F12345</span></p>
            <p>Tanggal: <span id="tanggal">24-11-2024</span></p>
            <p>Pelanggan: <span id="pelanggan">Nama Pelanggan</span></p>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody id="items">
                <!-- Data barang akan diisi secara dinamis -->
            </tbody>
        </table>
        <div class="total">
            <p>Total: <span id="total-harga">Rp0</span></p>
        </div>
    </div>
    <button class="no-print" onclick="window.print()">Cetak Faktur</button>
</body>
</html>
