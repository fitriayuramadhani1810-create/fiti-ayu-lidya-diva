<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>OpenTrip Adventure</title>
        <?php include 'nav.php'; ?>
  <style>

    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f5f5f5;
      color: #333;
    }

    header {
      background-color: #a4b1bdff;
      color: white;
      text-align: center;
      padding: 20px 10px;
    }

    header h1 {
      margin: 0;
      font-size: 2.2rem;
    }

    header p {
      margin: 5px 0 0;
      font-size: 1.1rem;
    }

    .container {
      max-width: 900px;
      margin: 20px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .section {
      margin-bottom: 30px;
    }

    .section h2 {
      color: #2196f3;
      margin-bottom: 10px;
    }

    .section p {
      line-height: 1.6;
    }

    .destinasi {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .card {
      background: #fafafa;
      border-radius: 8px;
      padding: 15px;
      text-align: center;
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }

    .card img {
      width: 100%;
      border-radius: 8px;
      height: 160px;
      object-fit: cover;
    }


  </style>
</head>
<body>
  <header>
    <h1>OpenTrip Adventure</h1>
    <p>Jelajahi keindahan alam Indonesia bersama teman baru</p>
  </header>

  <div class="container">
    <div class="section">
      <h2>Tentang OpenTrip</h2>
      <p>
        OpenTrip adalah perjalanan wisata bersama yang terbuka untuk siapa saja.
        Dengan konsep ini, kamu bisa liburan hemat, bertemu teman baru, 
        dan mengeksplorasi destinasi indah tanpa repot mengatur segalanya sendiri.  
      </p>
    </div>

    <div class="section">
      <h2>Destinasi Favorit</h2>
      <div class="destinasi">
        <div class="card">
         
          <h3>Pantai Bali</h3>
          <p>Menikmati sunset indah, pasir putih, dan suasana tropis yang memikat.</p>
        </div>
        <div class="card">
   
          <h3>Gunung Bromo</h3>
          <p>Menyaksikan sunrise spektakuler di puncak gunung legendaris Jawa Timur.</p>
        </div>
        <div class="card">
       
          <h3>Pulau Komodo</h3>
          <p>Bertemu komodo asli dan menjelajahi pulau eksotis yang menakjubkan.</p>
        </div>
      </div>
    </div>

    <div class="section">
      <h2>Kenapa Pilih OpenTrip?</h2>
      <p>
        ✔️ Harga lebih hemat <br>
        ✔️ Tidak perlu repot urus transportasi & akomodasi <br>
        ✔️ Bisa dapat teman baru dari berbagai daerah <br>
        ✔️ Dipandu tour leader berpengalaman  
      </p>
    </div>
  </div>


</body>
  <?php include 'footer.php'; ?>
</html>
