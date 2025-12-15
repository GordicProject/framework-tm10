<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pet - RSHP UNAIR</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            padding: 25px;
        }

        .container {
            max-width: 1600px;
            margin: 0 auto;
            background: white;
            padding: 35px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        h1 {
            color: #1e88e5;
            margin-bottom: 25px;
            font-size: 28px;
        }

        .btn-primary {
            background-color: #1e88e5;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            margin-bottom: 20px;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background-color: #1976d2;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #1e88e5;
            color: white;
            font-weight: 600;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:hover {
            background-color: #e3f2fd;
        }

        .btn-action {
            padding: 6px 12px;
            margin-right: 5px;
            border-radius: 3px;
            text-decoration: none;
            font-size: 13px;
            display: inline-block;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .alert {
            padding: 12px 20px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-male {
            background-color: #e3f2fd;
            color: #1976d2;
        }

        .badge-female {
            background-color: #fce4ec;
            color: #c2185b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Pet (Hewan Peliharaan)</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('pet.create') }}" class="btn-primary">Tambah Pet</a>

        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pet</th>
                    <th>Tanggal Lahir</th>
                    <th>Warna/Tanda</th>
                    <th>Jenis Kelamin</th>
                    <th>Pemilik</th>
                    <th>Ras</th>
                    <th>Jenis Hewan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pets as $index => $pet)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $pet->nama }}</strong></td>
                        <td>{{ $pet->tanggal_lahir ? date('d/m/Y', strtotime($pet->tanggal_lahir)) : '-' }}</td>
                        <td>{{ $pet->warna_tanda ?? '-' }}</td>
                        <td>
                            @if($pet->jenis_kelamin == 'm')
                                <span class="badge badge-male">Jantan</span>
                            @elseif($pet->jenis_kelamin == 'f')
                                <span class="badge badge-female">Betina</span>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $pet->pemilik->nama ?? '-' }}</td>
                        <td>{{ $pet->rasHewan->nama_ras ?? '-' }}</td>
                        <td>{{ $pet->rasHewan->jenisHewan->nama_jenis_hewan ?? '-' }}</td>
                        <td>
                            <a href="{{ route('pet.edit', $pet->idpet) }}" class="btn-action" style="background-color: #28a745; color: white;">Edit</a>
                            <form action="{{ route('pet.destroy', $pet->idpet) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="empty-state">
                            Belum ada data pet
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
