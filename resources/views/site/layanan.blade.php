<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan - RSHP UNAIR</title>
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
        
        /* Page Header */
        .page-header {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            padding: 35px;
            margin-bottom: 35px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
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
        
        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 35px;
        }
        
        .service-card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            padding: 28px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            transition: box-shadow 0.3s;
        }
        
        .service-card:hover {
            box-shadow: 0 3px 10px rgba(0,0,0,0.12);
        }
        
        .service-icon {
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
        
        .service-card h3 {
            color: #333;
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 14px;
        }
        
        .service-card p {
            color: #666;
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 18px;
        }
        
        .service-features {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .service-features li {
            color: #555;
            font-size: 15px;
            padding: 10px 0;
            border-bottom: 1px dotted #ddd;
        }
        
        .service-features li:last-child {
            border-bottom: none;
        }
        
        .service-features strong {
            color: #1e88e5;
            font-weight: 700;
        }
        
        /* CTA Section */
        .cta-section {
            background: #fff;
            padding: 45px;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            margin-top: 35px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            text-align: center;
        }
        
        .cta-section h2 {
            font-size: 30px;
            font-weight: 700;
            color: #333;
            margin-bottom: 14px;
        }
        
        .cta-section p {
            font-size: 16px;
            color: #777;
            margin-bottom: 25px;
        }
        
        .btn-cta {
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
        
        .btn-cta:hover {
            background: #1976d2;
            box-shadow: 0 3px 6px rgba(0,0,0,0.15);
        }
        
        @media (max-width: 768px) {
            .services-grid {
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
                <a href="/layanan" class="active">Layanan</a>
                <a href="/kontak">Kontak</a>
                <a href="/struktur-organisasi">Struktur Organisasi</a>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="container">
        <div class="page-header">
            <h1>Layanan Kami</h1>
            <p>Pelayanan kesehatan hewan yang profesional dan berkualitas</p>
        </div>
        
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">🏥</div>
                <h3>Pemeriksaan Umum</h3>
                <p>Layanan pemeriksaan kesehatan hewan secara menyeluruh oleh dokter hewan profesional.</p>
                <ul class="service-features">
                    <li><strong>Pemeriksaan fisik lengkap:</strong> Cek kondisi kesehatan menyeluruh</li>
                    <li><strong>Konsultasi kesehatan:</strong> Diskusi dengan dokter hewan</li>
                    <li><strong>Penanganan penyakit umum:</strong> Diagnosis dan terapi</li>
                    <li><strong>Monitoring kesehatan:</strong> Pemantauan rutin berkala</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">💉</div>
                <h3>Vaksinasi</h3>
                <p>Program vaksinasi lengkap untuk melindungi hewan kesayangan dari berbagai penyakit.</p>
                <ul class="service-features">
                    <li><strong>Vaksin Rabies:</strong> Perlindungan dari rabies</li>
                    <li><strong>Vaksin Distemper:</strong> Pencegahan penyakit distemper</li>
                    <li><strong>Vaksin Parvovirus:</strong> Imunisasi parvo</li>
                    <li><strong>Jadwal vaksinasi:</strong> Program teratur</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🔬</div>
                <h3>Laboratorium</h3>
                <p>Fasilitas laboratorium modern untuk pemeriksaan dan diagnosis akurat.</p>
                <ul class="service-features">
                    <li><strong>Tes darah lengkap:</strong> Hematologi complete</li>
                    <li><strong>Urinalisis:</strong> Pemeriksaan urin</li>
                    <li><strong>Pemeriksaan mikroskopis:</strong> Analisa detail</li>
                    <li><strong>Tes kimia darah:</strong> Biokimia dan serologi</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">⚕️</div>
                <h3>Bedah & Operasi</h3>
                <p>Layanan pembedahan dengan peralatan modern dan tim medis berpengalaman.</p>
                <ul class="service-features">
                    <li><strong>Sterilisasi/Kastrasi:</strong> Operasi reproduksi</li>
                    <li><strong>Operasi mayor:</strong> Tindakan bedah besar</li>
                    <li><strong>Operasi minor:</strong> Bedah ringan</li>
                    <li><strong>Ruang operasi steril:</strong> Fasilitas standar</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🚑</div>
                <h3>IGD 24 Jam</h3>
                <p>Instalasi Gawat Darurat yang siap melayani 24 jam setiap hari.</p>
                <ul class="service-features">
                    <li><strong>Penanganan emergency:</strong> Kasus darurat</li>
                    <li><strong>Tim on-call 24/7:</strong> Siap sedia setiap saat</li>
                    <li><strong>Rawat inap intensif:</strong> Perawatan khusus</li>
                    <li><strong>Ambulans hewan:</strong> Layanan transport</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">📷</div>
                <h3>Radiologi</h3>
                <p>Pemeriksaan radiologi untuk diagnosis yang lebih akurat.</p>
                <ul class="service-features">
                    <li><strong>X-Ray digital:</strong> Rontgen modern</li>
                    <li><strong>USG:</strong> Ultrasonography</li>
                    <li><strong>Konsultasi hasil:</strong> Pembacaan radiolog</li>
                    <li><strong>Hasil cepat:</strong> Diagnosis akurat</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🦷</div>
                <h3>Perawatan Gigi</h3>
                <p>Layanan kesehatan gigi dan mulut untuk hewan kesayangan.</p>
                <ul class="service-features">
                    <li><strong>Scaling gigi:</strong> Pembersihan karang gigi</li>
                    <li><strong>Pencabutan gigi:</strong> Ekstraksi gigi</li>
                    <li><strong>Perawatan periodontal:</strong> Terapi gusi</li>
                    <li><strong>Konsultasi gigi:</strong> Evaluasi kesehatan</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">💊</div>
                <h3>Farmasi</h3>
                <p>Apotek lengkap dengan obat-obatan dan suplemen berkualitas.</p>
                <ul class="service-features">
                    <li><strong>Obat veteriner:</strong> Medikasi hewan</li>
                    <li><strong>Suplemen:</strong> Nutrisi tambahan</li>
                    <li><strong>Vitamin & mineral:</strong> Kelengkapan gizi</li>
                    <li><strong>Produk perawatan:</strong> Perlengkapan hewan</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🛁</div>
                <h3>Grooming</h3>
                <p>Layanan perawatan dan kecantikan untuk hewan kesayangan.</p>
                <ul class="service-features">
                    <li><strong>Mandi dan sikat:</strong> Pembersihan bulu</li>
                    <li><strong>Potong kuku:</strong> Perawatan kuku</li>
                    <li><strong>Styling bulu:</strong> Pemangkasan rapi</li>
                    <li><strong>Perawatan kulit:</strong> Treatment khusus</li>
                </ul>
            </div>
        </div>
        
        <div class="cta-section">
            <h2>Butuh Bantuan Segera?</h2>
            <p>Tim kami siap membantu Anda 24/7. Hubungi kami untuk konsultasi atau jadwalkan kunjungan</p>
            <a href="/kontak" class="btn-cta">Hubungi Kami</a>
        </div>
    </div>
</body>
</html>
