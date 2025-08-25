<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdventureTrip - Open Trip Indonesia</title>
    <?php include 'nav.php'; ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><rect fill="%2387CEEB" width="1200" height="600"/><polygon fill="%23228B22" points="0,400 300,350 600,380 900,340 1200,370 1200,600 0,600"/><polygon fill="%2332CD32" points="0,450 250,420 500,440 750,410 1000,430 1200,400 1200,600 0,600"/></svg>');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            max-width: 600px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        .btn {
            display: inline-block;
            padding: 15px 40px;
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }

        .btn:hover {
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
        }

        /* Trip Packages */
        .packages {
            padding: 5rem 2rem;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 3rem;
            margin-bottom: 4rem;
            color: #2c3e50;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .packages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 3rem;
        }

        .package-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            position: relative;
        }


        .package-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .package-image {
            height: 250px;
            background: linear-gradient(45deg, #ff0000, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgb(255, 0, 0);
        }

        .package-content {
            padding: 2rem;
        }

        .package-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .package-description {
            color: #555;
            margin-bottom: 1.5rem;
            line-height: 1.7;
        }

        .package-price {
            font-size: 1.8rem;
            font-weight: bold;
            color: #e74c3c;
            margin-bottom: 1.5rem;
        }

        .package-price::before {
            content: "💰 ";
        }

        .package-features {
            list-style: none;
            margin-bottom: 2rem;
        }

        .package-features li {
            padding: 0.5rem 0;
            color: #555;
            border-bottom: 1px solid #f0f0f0;
        }

        .package-features li:last-child {
            border-bottom: none;
        }

        .package-features li:before {
            content: "✨ ";
            color: #27ae60;
            font-weight: bold;
            margin-right: 8px;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            width: 100%;
            text-align: center;
            padding: 15px;
            border-radius: 12px;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgb(0, 47, 255);
        }

        .btn-secondary:hover {
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        /* Responsive */
        
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>🏔️ Jelajahi Keindahan Indonesia</h1>
            <p>Bergabunglah dengan open trip kami dan temukan petualangan tak terlupakan bersama teman-teman baru di destinasi wisata terbaik Indonesia</p>
            <a href="#packages" class="btn">Lihat Paket Trip Kami</a>
        </div>
    </section>

    <!-- Trip Packages -->
    <section id="packages" class="packages">
        <div class="container">
            <h2 class="section-title">Paket Open Trip Terpopuler</h2>
            <div class="packages-grid">
                <!-- Package 1 -->
                <div class="package-card">
                    <div class="package-image">🏝️ Pantai Raja Ampat</div>
                    <div class="package-content">
                        <h3 class="package-title">Raja Ampat Paradise 4D3N</h3>
                        <p class="package-description">Eksplorasi surga bawah laut Indonesia dengan snorkeling dan diving di spot-spot terbaik Raja Ampat. Nikmati keindahan terumbu karang yang masih pristine dan keanekaragaman hayati laut yang menakjubkan.</p>
                        <div class="package-price">Rp 2.850.000</div>
                        <ul class="package-features">
                            <li>Akomodasi homestay lokal yang nyaman</li>
                            <li>Makan 3x sehari masakan khas Papua</li>
                            <li>Peralatan snorkeling lengkap</li>
                            <li>Guide lokal berpengalaman</li>
                            <li>Transportasi boat antar pulau</li>
                            <li>Dokumentasi underwater photography</li>
                        </ul>
                        <a href="#" class="btn btn-secondary">Daftar Sekarang</a>
                    </div>
                </div>

                <!-- Package 2 -->
                <div class="package-card">
                    <div class="package-image">🌋 Gunung Bromo</div>
                    <div class="package-content">
                        <h3 class="package-title">Bromo Sunrise Adventure 2D1N</h3>
                        <p class="package-description">Saksikan sunrise spektakuler di Gunung Bromo dan jelajahi lautan pasir yang memukau. Pengalaman tak terlupakan melihat matahari terbit dari puncak Penanjakan dengan pemandangan 360 derajat.</p>
                        <div class="package-price">Rp 450.000</div>
                        <ul class="package-features">
                            <li>Hotel/homestay dengan pemanas air</li>
                            <li>Makan 2x (makan malam & sarapan)</li>
                            <li>Jeep Bromo untuk sunrise tour</li>
                            <li>Tiket masuk Taman Nasional</li>
                            <li>Guide wisata profesional</li>
                            <li>Jaket hangat (pinjaman)</li>
                        </ul>
                        <a href="#" class="btn btn-secondary">Daftar Sekarang</a>
                    </div>
                </div>

                <!-- Package 3 -->
                <div class="package-card">
                    <div class="package-image">🏖️ Pulau Komodo</div>
                    <div class="package-content">
                        <h3 class="package-title">Komodo Island Explorer 3D2N</h3>
                        <p class="package-description">Bertemu langsung dengan komodo di habitat aslinya dan nikmati keindahan Pink Beach yang eksotis. Snorkeling di perairan jernih dengan visibility hingga 30 meter dan terumbu karang yang masih alami.</p>
                        <div class="package-price">Rp 1.650.000</div>
                        <ul class="package-features">
                            <li>Penginapan boat/hotel berbintang</li>
                            <li>Full board meals (semua makan)</li>
                            <li>Tiket Taman Nasional Komodo</li>
                            <li>Snorkeling gear & life jacket</li>
                            <li>Ranger guide resmi</li>
                            <li>Transportasi speed boat AC</li>
                        </ul>
                        <a href="#" class="btn btn-secondary">Daftar Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

  <?php include 'footer.php'; ?>
  
</body>
</html>