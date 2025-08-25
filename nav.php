<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navigasi OpenTrip</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }

    /* Navbar */
    nav {
      background-color: #2196f3; /* Biru khas travel */
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    nav .logo {
      font-size: 1.5rem;
      font-weight: bold;
      color: white;
      text-decoration: none;
    }

    nav ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      gap: 20px;
    }

    nav ul li {
      display: inline;
    }

    nav ul li a {
      text-decoration: none;
      color: white;
      font-size: 1rem;
      font-weight: 500;
      padding: 8px 12px;
      border-radius: 6px;
      transition: background 0.3s;
    }

    nav ul li a:hover {
      background-color: #1976d2; /* Biru lebih gelap */
    }
  </style>
</head>
<body>
  <nav>
    <a href="#" class="logo">OpenTrip</a>
    <ul>
      <li><a href="beranda.php">Beranda</a></li>
      <li><a href="tentang.php">Tentang</a></li>
      <li><a href="pendaftaaran.php">Pendaftaran</a></li>
      <li><a href="kontaak.php">Kontak</a></li>
    </ul>
  </nav>
</body>
</html>
