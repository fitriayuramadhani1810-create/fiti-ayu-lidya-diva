<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - AdventureTrip</title>
    <?php include 'nav.php'; ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f4f4f4;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 2rem;
            font-size: 2.5rem;
        }

        .contact-box {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .contact-info {
            text-align: center;
        }

        .contact-item {
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .contact-item h3 {
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .contact-form {
            margin-top: 2rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        .btn {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            width: 100%;
        }

        .btn:hover {
            background: #5a6fd8;
        }

        @media (max-width: 600px) {
            .container {
                padding: 1rem;
            }
            
            h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hubungi Kami</h1>
        
        <div class="contact-box">
            <div class="contact-info">
                <div class="contact-item">
                    <h3>WhatsApp</h3>
                    <p>+62 89512579423</p>
                </div>
                
                <div class="contact-item">
                    <h3>Email</h3>
                    <p>info@wancanamounty.com</p>
                </div>
                
                <div class="contact-item">
                    <h3>Alamat</h3>
                    <p>Jakarta, Indonesia</p>
                </div>
            </div>
        </div>

        <div class="contact-box">
            <form class="contact-form">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" required>
                </div>

                <div class="form-group">
                    <label>WhatsApp</label>
                    <input type="tel" required>
                </div>

                <div class="form-group">
                    <label>Paket Trip</label>
                    <select>
                        <option>Pilih paket</option>
                        <option>Raja Ampat 4D3N</option>
                        <option>Bromo 2D1N</option>
                        <option>Komodo 3D2N</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Pesan</label>
                    <textarea placeholder="Tulis pesan Anda..."></textarea>
                </div>

                <button type="submit" class="btn">Kirim Pesan</button>
            </form>
        </div>
    </div>
      <?php include 'footer.php'; ?>
</body>
</html>