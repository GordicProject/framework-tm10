<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemilik - RSHP UNAIR</title>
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
            max-width: 1140px;
            margin: 35px auto;
            padding: 0 25px;
        }
        
        /* Page Header */
        .page-header {
            background: #fff;
            padding: 35px;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            margin-bottom: 35px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            border-left: 4px solid #1e88e5;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }
        
        .page-header p {
            color: #666;
            font-size: 16px;
        }
        
        .btn-add {
            padding: 11px 24px;
            background: #1e88e5;
            color: #fff;
            text-decoration: none;
            border-radius: 3px;
            font-weight: 600;
            font-size: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: none;
            cursor: pointer;
        }
        
        .btn-add:hover {
            background: #1976d2;
            box-shadow: 0 3px 6px rgba(0,0,0,0.15);
        }
        
        /* Table */
        .table-container {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #f5f5f5;
        }
        
        thead th {
            padding: 18px 20px;
            text-align: left;
            font-weight: 700;
            color: #333;
            font-size: 15px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        tbody td {
            padding: 16px 20px;
            color: #555;
            font-size: 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        tbody tr:hover {
            background: #fafafa;
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }
        
        .btn-action {
            padding: 8px 16px;
            border-radius: 3px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            margin-right: 8px;
            display: inline-block;
        }
        
        .btn-edit {
            background: #43a047;
            color: white;
        }
        
        .btn-edit:hover {
            background: #388e3c;
        }
        
        .btn-delete {
            background: #e53935;
            color: white;
        }
        
        .btn-delete:hover {
            background: #c62828;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-state p {
            font-size: 18px;
            margin-bottom: 20px;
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
                <a href="/jenis-hewan">Jenis Hewan</a>
                <a href="/pemilik" class="active">Pemilik</a>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="container">
        <div class="page-header">
            <div>
                <h1>Data Pemilik Hewan</h1>
                <p>Kelola data pemilik hewan di RSHP UNAIR</p>
            </div>
            <a href="#" class="btn-add">+ Tambah Pemilik</a>
        </div>
        
        <div class="table-container">
            @if(isset($pemiliks) && count($pemiliks) > 0)
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pemiliks as $index => $pemilik)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $pemilik->user->nama }}</td>
                        <td>{{ $pemilik->alamat }}</td>
                        <td>{{ $pemilik->no_wa }}</td>
                        <td>{{ $pemilik->user->email }}</td>
                        <td>
                            <a href="#" class="btn-action btn-edit">Edit</a>
                            <a href="#" class="btn-action btn-delete">Hapus</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <p>📦 Belum ada data pemilik hewan</p>
                <a href="#" class="btn-add">Tambah Data Pertama</a>
            </div>
            @endif
        </div>
    </div>
</body>
</html>
