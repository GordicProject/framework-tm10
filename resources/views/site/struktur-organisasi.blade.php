<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Organisasi - RSHP UNAIR</title>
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
        
        .org-chart {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            padding: 45px 35px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            overflow-x: auto;
        }
        
        .org-level {
            display: flex;
            justify-content: center;
            margin-bottom: 35px;
            position: relative;
        }
        
        .org-card {
            background: #1e88e5;
            color: white;
            padding: 25px;
            border-radius: 3px;
            text-align: center;
            min-width: 250px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: relative;
        }
        
        .org-card.director {
            background: #1976d2;
        }
        
        .org-card.manager {
            background: #42a5f5;
        }
        
        .org-card.staff {
            background: #64b5f6;
        }
        
        .org-photo {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            border: 2px solid white;
        }
        
        .org-card h3 {
            font-size: 17px;
            margin-bottom: 8px;
            font-weight: 700;
        }
        
        .org-card .position {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 8px;
        }
        
        .org-card .name {
            font-size: 15px;
            font-weight: 600;
        }
        
        .org-level-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 35px;
        }
        
        .org-level-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }
        
        .connector {
            height: 25px;
            border-left: 1px solid #ddd;
            margin: 0 auto;
            width: 1px;
        }
        
        .team-section {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            padding: 35px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            margin-top: 25px;
        }
        
        .team-section h2 {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin-bottom: 28px;
            text-align: center;
        }
        
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }
        
        .team-card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            padding: 28px;
            text-align: center;
            transition: box-shadow 0.3s;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }
        
        .team-card:hover {
            box-shadow: 0 3px 10px rgba(0,0,0,0.12);
        }
        
        .team-photo {
            width: 90px;
            height: 90px;
            background: #e3f2fd;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
        }
        
        .team-card h4 {
            color: #333;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .team-card .role {
            color: #666;
            font-size: 14px;
            margin-bottom: 8px;
        }
        
        .team-card .specialization {
            color: #999;
            font-size: 13px;
            font-style: italic;
        }
        
        @media (max-width: 768px) {
            .org-chart {
                padding: 30px 15px;
            }
            
            .org-card {
                min-width: 200px;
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
                <a href="/kontak">Kontak</a>
                <a href="/struktur-organisasi" class="active">Struktur Organisasi</a>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <div class="page-header">
            <h1>Struktur Organisasi</h1>
            <p>Rumah Sakit Hewan Pendidikan Universitas Airlangga</p>
        </div>
        
        <div class="org-chart">
            <!-- Level 1: Direktur -->
            <div class="org-level">
                <div class="org-card director">
                    <div class="org-photo">👨‍⚕️</div>
                    <h3>DIREKTUR RSHP</h3>
                    <div class="position">Pimpinan Rumah Sakit Hewan</div>
                    <div class="name">Prof. Dr. drh. [Nama Direktur]</div>
                </div>
            </div>
            
            <div class="connector"></div>
            
            <!-- Level 2: Manager -->
            <div class="org-level-2">
                <div class="org-card manager">
                    <div class="org-photo">👨‍💼</div>
                    <h3>Kepala Pelayanan Medis</h3>
                    <div class="position">Koordinator Layanan Medis</div>
                    <div class="name">Dr. drh. [Nama], M.Sc</div>
                </div>
                
                <div class="org-card manager">
                    <div class="org-photo">👩‍💼</div>
                    <h3>Kepala Administrasi</h3>
                    <div class="position">Koordinator Administrasi</div>
                    <div class="name">drh. [Nama], M.M</div>
                </div>
                
                <div class="org-card manager">
                    <div class="org-photo">👨‍💼</div>
                    <h3>Kepala Pendidikan</h3>
                    <div class="position">Koordinator Pendidikan</div>
                    <div class="name">Dr. drh. [Nama], Ph.D</div>
                </div>
            </div>
            
            <div class="connector"></div>
            
            <!-- Level 3: Staff -->
            <div class="org-level-3">
                <div class="org-card staff">
                    <div class="org-photo">⚕️</div>
                    <h3>IGD & Rawat Inap</h3>
                    <div class="position">Unit Pelayanan</div>
                </div>
                
                <div class="org-card staff">
                    <div class="org-photo">🔬</div>
                    <h3>Laboratorium</h3>
                    <div class="position">Unit Penunjang</div>
                </div>
                
                <div class="org-card staff">
                    <div class="org-photo">💊</div>
                    <h3>Farmasi</h3>
                    <div class="position">Unit Penunjang</div>
                </div>
                
                <div class="org-card staff">
                    <div class="org-photo">📋</div>
                    <h3>Rekam Medis</h3>
                    <div class="position">Unit Administrasi</div>
                </div>
                
                <div class="org-card staff">
                    <div class="org-photo">💰</div>
                    <h3>Keuangan</h3>
                    <div class="position">Unit Administrasi</div>
                </div>
                
                <div class="org-card staff">
                    <div class="org-photo">🎓</div>
                    <h3>Pelatihan</h3>
                    <div class="position">Unit Pendidikan</div>
                </div>
            </div>
        </div>
        
        <div class="team-section">
            <h2>Tim Dokter Hewan</h2>
            <div class="team-grid">
                <div class="team-card">
                    <div class="team-photo">👨‍⚕️</div>
                    <h4>Dr. drh. Ahmad Sulaiman, M.Sc</h4>
                    <div class="role">Dokter Hewan Senior</div>
                    <div class="specialization">Spesialis Bedah</div>
                </div>
                
                <div class="team-card">
                    <div class="team-photo">👩‍⚕️</div>
                    <h4>drh. Siti Nurhaliza, M.Vet</h4>
                    <div class="role">Dokter Hewan</div>
                    <div class="specialization">Spesialis Penyakit Dalam</div>
                </div>
                
                <div class="team-card">
                    <div class="team-photo">👨‍⚕️</div>
                    <h4>drh. Budi Santoso, Ph.D</h4>
                    <div class="role">Dokter Hewan</div>
                    <div class="specialization">Spesialis Radiologi</div>
                </div>
                
                <div class="team-card">
                    <div class="team-photo">👩‍⚕️</div>
                    <h4>drh. Dewi Lestari, M.Si</h4>
                    <div class="role">Dokter Hewan</div>
                    <div class="specialization">Spesialis Laboratorium</div>
                </div>
                
                <div class="team-card">
                    <div class="team-photo">👨‍⚕️</div>
                    <h4>drh. Eko Prasetyo, M.Vet</h4>
                    <div class="role">Dokter Hewan</div>
                    <div class="specialization">Spesialis Hewan Kecil</div>
                </div>
                
                <div class="team-card">
                    <div class="team-photo">👩‍⚕️</div>
                    <h4>drh. Rina Wati, M.Sc</h4>
                    <div class="role">Dokter Hewan</div>
                    <div class="specialization">Spesialis Reproduksi</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
