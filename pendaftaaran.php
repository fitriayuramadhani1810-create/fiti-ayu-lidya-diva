<DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open Trip Gunung</title>
    <?php include 'nav.php'; ?>
    <style>
        
        body {
            font-family: Arial, sans-serif;
            background: #f3f3f3;
            margin: 0;
            padding: 0;
        }
        header {
            background: #2e8b57;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .container {
            padding: 20px;
            max-width: 900px;
            margin: auto;
            background: white;
        }
        img {
            width: 100%;
            border-radius: 10px;
        }
        h2 {
            color: #2e8b57;
        }
        ul {
            line-height: 1.8;
        }
        form {
            margin-top: 30px;
            padding: 20px;
            background: #e8f5e9;
            border-radius: 10px;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 15px;
            padding: 10px 15px;
            background: #2e8b57;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #246c46;
        }
    </style>
</head>
<body>

<header>
    <h1>Open Trip Gunung Prau</h1>
    <p>Gabung petualangan mendaki Gunung Prau bareng teman-teman baru!</p>
</header>

<div class="container">
    <img src="data:image/jpeg;base64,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" alt="Gunung Prau">

    <h2>Detail Trip</h2>
    <ul>
        <li>📍 Lokasi: Gunung Prau, Dieng, Jawa Tengah</li>
        <li>🗓️ Tanggal: 12 - 14 September 2025</li>
        <li>💰 Harga: Rp 450.000/orang</li>
        <li>🚐 Include: Transport PP, makan 3x, guide, tenda, dokumentasi</li>
    </ul>

    <h2>Form Pendaftaran</h2>
    <form action="#" method="POST">
        <label for="nama">Nama Lengkap:</label>
        <input type="text" id="nama" name="nama" required>

        <label for="wa">No. WhatsApp:</label>
        <input type="text" id="wa" name="wa" required>

        <label for="alamat">Alamat Domisili:</label>
        <input type="text" id="alamat" name="alamat">

         <label for="alamat">jumlah perserta:</label>
        <input type="number" id="number" name="number">

         <label for="alamat">Riwayat penyakit:</label>
        <input type="text" id="alamat" name="alamat">

        <label for="pesan">Pesan Tambahan (opsional):</label>
        <textarea id="pesan" name="pesan" rows="4"></textarea>

        <button type="submit">Daftar Sekarang</button>
    </form>
</div>
  <?php include 'footer.php'; ?>
</body>
</html>