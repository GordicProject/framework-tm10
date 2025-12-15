<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSHP - Rumah Sakit Hewan UNAIR</title>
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
        
        
        /* Container */
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        /* Hero Section */
        .hero-banner {
            background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%);
            padding: 70px 0;
            margin-bottom: 45px;
        }
        
        .hero-banner h1 {
            font-size: 38px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 18px;
            line-height: 1.3;
        }
        
        .hero-banner p {
            font-size: 19px;
            color: #fff;
            margin-bottom: 28px;
            opacity: 0.95;
        }
        
        .hero-buttons {
            display: flex;
            gap: 15px;
        }
        
        .btn-primary {
            padding: 13px 32px;
            background: #fff;
            color: #1e88e5;
            border-radius: 3px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .btn-primary:hover {
            background: #f5f5f5;
        }
        
        .btn-secondary {
            padding: 11px 30px;
            background: transparent;
            color: #fff;
            border: 2px solid #fff;
            border-radius: 3px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
        }
        
        .btn-secondary:hover {
            background: rgba(255,255,255,0.15);
        }
        
        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 45px;
        }
        
        .info-card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            padding: 28px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            transition: box-shadow 0.3s;
        }
        
        .info-card:hover {
            box-shadow: 0 3px 10px rgba(0,0,0,0.12);
        }
        
        .card-icon {
            width: 55px;
            height: 55px;
            background: #e3f2fd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 18px;
        }
        
        .info-card h3 {
            color: #333;
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 14px;
        }
        
        .info-card p {
            color: #666;
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 18px;
        }
        
        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .info-list li {
            color: #555;
            font-size: 15px;
            padding: 10px 0;
            border-bottom: 1px dotted #ddd;
        }
        
        .info-list li:last-child {
            border-bottom: none;
        }
        
        .info-list strong {
            color: #1e88e5;
            font-weight: 700;
        }
        
        .card-button {
            display: inline-block;
            padding: 11px 24px;
            background: #1e88e5;
            color: #fff;
            text-decoration: none;
            border-radius: 3px;
            font-weight: 600;
            font-size: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .card-button:hover {
            background: #1976d2;
            box-shadow: 0 3px 6px rgba(0,0,0,0.15);
        }
        
        /* News Section */
        .news-section {
            background: #fff;
            padding: 45px;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            margin-top: 35px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }
        
        .news-header {
            margin-bottom: 35px;
            border-left: 4px solid #1e88e5;
            padding-left: 18px;
        }
        
        .news-title {
            font-size: 30px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }
        
        .news-subtitle {
            color: #777;
            font-size: 16px;
        }
        
        /* Responsive */
        
        @media (max-width: 768px) {
            .header-main {
                padding: 15px 20px;
            }
            
            .logo-container {
                flex-direction: column;
                gap: 15px;
            }
            
            .divider {
                display: none;
            }
            
            .top-bar {
                padding: 8px 20px;
                gap: 15px;
            }
            
            .container {
                padding: 0 15px;
            }
            
            .news-card {
                flex: 0 0 100%;
            }
            
            .rsh-text {
                font-size: 18px;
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
                <a href="/" class="active">Beranda</a>
                <a href="/layanan">Layanan</a>
                <a href="/kontak">Kontak</a>
                <a href="/struktur-organisasi">Struktur Organisasi</a>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <div class="hero-banner">
        <div class="container">
            <h1>Rumah Sakit Hewan Pendidikan Universitas Airlangga</h1>
            <p>Memberikan pelayanan kesehatan hewan yang profesional dan berkualitas</p>
            <div class="hero-buttons">
                <a href="/layanan" class="btn-primary">Layanan Kami</a>
                <a href="/kontak" class="btn-secondary">Kontak</a>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container">
        <!-- Cards Grid -->
        <div class="cards-grid">
            <!-- Info Card -->
            <div class="info-card">
                <div class="card-icon">ℹ️</div>
                <h3>Tentang RSHP UNAIR</h3>
                <p>Rumah Sakit Hewan Pendidikan Universitas Airlangga merupakan fasilitas pelayanan kesehatan hewan yang dilengkapi dengan peralatan medis modern dan didukung oleh tenaga medis profesional.</p>
                <ul class="info-list">
                    <li><strong>Jam Operasional:</strong> Senin - Sabtu, 08.00 - 16.00 WIB</li>
                    <li><strong>Lokasi:</strong> Kampus C UNAIR, Mulyorejo, Surabaya</li>
                    <li><strong>Telepon:</strong> (031) 5992785</li>
                </ul>
            </div>

            <!-- Service Card -->
            <div class="info-card">
                <div class="card-icon">🏥</div>
                <h3>Layanan Medis</h3>
                <p>Kami menyediakan berbagai layanan kesehatan hewan mulai dari pemeriksaan rutin, vaksinasi, hingga operasi dan perawatan intensif.</p>
                <a href="/layanan" class="card-button">Selengkapnya</a>
            </div>

            <!-- Contact Card -->
            <div class="info-card">
                <div class="card-icon">📞</div>
                <h3>Hubungi Kami</h3>
                <p>Butuh konsultasi atau ingin membuat janji? Hubungi kami melalui telepon atau kunjungi langsung rumah sakit kami.</p>
                <a href="/kontak" class="card-button">Kontak</a>
            </div>
        </div>
        
        <!-- Info Section -->
        <div class="news-section">
            <div class="news-header">
                <h2 class="news-title">Informasi & Berita</h2>
                <p class="news-subtitle">Update terbaru dari RSHP UNAIR</p>
            </div>
            
            <div class="cards-grid">
                <div class="info-card">
                    <h3>Layanan Rawat Inap</h3>
                    <p>Fasilitas rawat inap dengan kandang yang nyaman dan bersih untuk hewan kesayangan Anda yang membutuhkan perawatan intensif.</p>
                </div>
                
                <div class="info-card">
                    <h3>Laboratorium</h3>
                    <p>Pemeriksaan laboratorium lengkap untuk diagnosis yang akurat dengan peralatan modern dan hasil yang cepat.</p>
                </div>
                
                <div class="info-card">
                    <h3>Apotek</h3>
                    <p>Menyediakan obat-obatan dan vitamin berkualitas untuk hewan kesayangan Anda dengan harga terjangkau.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
