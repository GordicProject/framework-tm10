<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - RSHP UNAIR</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fafafa;
            color: #333;
            line-height: 1.65;
        }
        
        /* Header */
        .main-header {
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        
        .header-top {
            background: #1e88e5;
            padding: 10px 0;
        }
        
        .header-top-content {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 25px;
            display: flex;
            justify-content: flex-end;
            gap: 25px;
        }
        
        .header-top a {
            color: #fff;
            text-decoration: none;
            font-size: 14px;
        }
        
        .header-top a:hover {
            text-decoration: underline;
        }
        
        .header-main {
            max-width: 1140px;
            margin: 0 auto;
            padding: 18px 25px;
            display: flex;
            align-items: center;
        }
        
        .logo-area {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo-circle {
            width: 55px;
            height: 55px;
            background: #1e88e5;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }
        
        .logo-area h1 {
            font-size: 22px;
            font-weight: 700;
            color: #1e88e5;
            margin: 0;
            line-height: 1.2;
        }
        
        .logo-area p {
            font-size: 14px;
            color: #777;
            margin: 3px 0 0 0;
        }
        
        /* Navigation */
        .nav-bar {
            background: #f5f5f5;
            border-bottom: 1px solid #ddd;
        }
        
        .nav-container {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 25px;
        }
        
        .nav-menu {
            display: flex;
            gap: 5px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .nav-menu a {
            display: block;
            padding: 14px 22px;
            color: #555;
            text-decoration: none;
            font-size: 15px;
            font-weight: normal;
            transition: background 0.2s;
        }
        
        .nav-menu a.active {
            background: #1e88e5;
            color: white;
        }
        
        .nav-menu a:hover {
            background: #ddd;
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .page-header {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            padding: 35px;
            margin-bottom: 35px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            text-align: center;
        }
        
        .page-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }
        
        .page-header p {
            font-size: 16px;
            color: #777;
        }
        
        .contact-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 35px;
        }
        
        .contact-info {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            padding: 35px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }
        
        .contact-info h2 {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin-bottom: 28px;
        }
        
        .info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 25px;
            padding-bottom: 25px;
            border-bottom: 1px dotted #ddd;
        }
        
        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .info-icon {
            width: 45px;
            height: 45px;
            background: #e3f2fd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-right: 18px;
            flex-shrink: 0;
        }
        
        .info-content h3 {
            color: #333;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .info-content p {
            color: #666;
            font-size: 15px;
            line-height: 1.6;
        }
        
        .info-content a {
            color: #1e88e5;
            text-decoration: none;
        }
        
        .info-content a:hover {
            text-decoration: underline;
        }
        
        .contact-form {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            padding: 35px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }
        
        .contact-form h2 {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin-bottom: 28px;
        }
        
        .form-group {
            margin-bottom: 18px;
        }
        
        .form-group label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 15px;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 11px 15px;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 15px;
            font-family: inherit;
            transition: border-color 0.2s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #1e88e5;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .btn-submit {
            background: #1e88e5;
            color: white;
            padding: 11px 24px;
            border: none;
            border-radius: 3px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            width: 100%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .btn-submit:hover {
            background: #1976d2;
            box-shadow: 0 3px 6px rgba(0,0,0,0.15);
        }
        
        .map-section {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            padding: 35px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }
        
        .map-section h2 {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .map-container {
            width: 100%;
            height: 400px;
            background: #e0e0e0;
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
        }
        
        @media (max-width: 968px) {
            .contact-section {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-top">
            <div class="header-top-content">
                <a href="tel:031-5992785">📞 (031) 599-2785</a>
                <a href="/login">Login</a>
            </div>
        </div>
        <div class="header-main">
            <div class="logo-area">
                <div class="logo-circle">🏥</div>
                <div>
                    <h1>RSHP UNAIR</h1>
                    <p>Rumah Sakit Hewan Pendidikan</p>
                </div>
            </div>
        </div>
    </header>
    
    <nav class="nav-bar">
        <div class="nav-container">
            <div class="nav-menu">
                <a href="/">Beranda</a>
                <a href="/layanan">Layanan</a>
                <a href="/kontak" class="active">Kontak</a>
                <a href="/struktur-organisasi">Struktur Organisasi</a>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <div class="page-header">
            <h1>Hubungi Kami</h1>
            <p>Silakan hubungi kami untuk informasi lebih lanjut atau konsultasi</p>
        </div>
        
        <div class="contact-section">
            <div class="contact-info">
                <h2>Informasi Kontak</h2>
                
                <div class="info-item">
                    <div class="info-icon">📍</div>
                    <div class="info-content">
                        <h3>Alamat</h3>
                        <p>Kampus C Universitas Airlangga<br>
                        Jl. Mulyorejo, Surabaya<br>
                        Jawa Timur 60115</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">📞</div>
                    <div class="info-content">
                        <h3>Telepon</h3>
                        <p><a href="tel:+62315992785">(031) 599-2785</a><br>
                        <a href="tel:+62315993016">(031) 599-3016</a></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">📧</div>
                    <div class="info-content">
                        <h3>Email</h3>
                        <p><a href="mailto:rshp@unair.ac.id">rshp@unair.ac.id</a><br>
                        <a href="mailto:info.rshp@unair.ac.id">info.rshp@unair.ac.id</a></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">🕐</div>
                    <div class="info-content">
                        <h3>Jam Operasional</h3>
                        <p><strong>Senin - Jumat:</strong> 08.30 - 21.30<br>
                        <strong>Sabtu:</strong> 09.00 - 16.00<br>
                        <strong>IGD:</strong> 24 Jam (Setiap Hari)</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">🌐</div>
                    <div class="info-content">
                        <h3>Media Sosial</h3>
                        <p>
                            <a href="#">Facebook: RSHP UNAIR</a><br>
                            <a href="#">Instagram: @rshp.unair</a><br>
                            <a href="#">Twitter: @rshpunair</a>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <h2>Kirim Pesan</h2>
                <form action="#" method="POST">
                    <div class="form-group">
                        <label for="name">Nama Lengkap *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Nomor Telepon *</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subjek *</label>
                        <select id="subject" name="subject" required>
                            <option value="">Pilih Subjek</option>
                            <option value="konsultasi">Konsultasi</option>
                            <option value="jadwal">Jadwal Pemeriksaan</option>
                            <option value="layanan">Informasi Layanan</option>
                            <option value="keluhan">Keluhan</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Pesan *</label>
                        <textarea id="message" name="message" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">Kirim Pesan</button>
                </form>
            </div>
        </div>
        
        <div class="map-section">
            <h2>Lokasi Kami</h2>
            <div class="map-container">
                <p>🗺️ Google Maps akan ditampilkan di sini</p>
            </div>
        </div>
    </div>
</body>
</html>
