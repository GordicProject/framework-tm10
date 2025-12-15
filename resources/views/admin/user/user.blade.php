<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User - RSHP UNAIR</title>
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
            max-width: 1400px;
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
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin: 2px;
        }

        .badge-admin {
            background-color: #dc3545;
            color: white;
        }

        .badge-dokter {
            background-color: #17a2b8;
            color: white;
        }

        .badge-perawat {
            background-color: #28a745;
            color: white;
        }

        .badge-resepsionis {
            background-color: #ffc107;
            color: #212529;
        }

        .badge-pemilik {
            background-color: #6c757d;
            color: white;
        }

        .badge-default {
            background-color: #e9ecef;
            color: #495057;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data User dengan Role</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('user.create') }}" class="btn-primary">Tambah User</a>

        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID User</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->iduser }}</td>
                        <td><strong>{{ $user->nama }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->roles->count() > 0)
                                @foreach($user->roles as $role)
                                    @php
                                        $badgeClass = 'badge-default';
                                        if(strtolower($role->nama_role) == 'administrator') $badgeClass = 'badge-admin';
                                        elseif(strtolower($role->nama_role) == 'dokter') $badgeClass = 'badge-dokter';
                                        elseif(strtolower($role->nama_role) == 'perawat') $badgeClass = 'badge-perawat';
                                        elseif(strtolower($role->nama_role) == 'resepsionis') $badgeClass = 'badge-resepsionis';
                                        elseif(strtolower($role->nama_role) == 'pemilik') $badgeClass = 'badge-pemilik';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $role->nama_role }}</span>
                                @endforeach
                            @else
                                <span class="badge badge-default">Tidak ada role</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('user.edit', $user->iduser) }}" class="btn-action" style="background-color: #28a745; color: white;">Edit</a>
                            <form action="{{ route('user.destroy', $user->iduser) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            Belum ada data user
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
