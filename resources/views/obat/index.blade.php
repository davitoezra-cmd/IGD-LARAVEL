<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Obat - RS IGD</title>
    <style>
        /* CSS DASAR */
        :root {
            --primary: #2c3e50;
            --accent: #3498db;
            --bg: #f4f7f6;
            --white: #ffffff;
            --text: #333;
            --border: #ddd;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg);
            margin: 0;
            padding: 0;
            color: var(--text);
        }

        /* NAVBAR */
        nav {
            background-color: var(--primary);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .nav-brand {
            color: white;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        .nav-links li {
            margin-left: 20px;
        }

        .nav-links a {
            color: #ecf0f1;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .nav-links a.active {
            border-bottom: 2px solid var(--accent);
            padding-bottom: 5px;
        }

        /* CONTAINER */
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 350px 1fr; /* Kiri form, kanan tabel */
            gap: 30px;
        }

        /* CARD STYLE */
        .card {
            background: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        h3 {
            margin-top: 0;
            color: var(--primary);
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            font-size: 18px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 5px;
            box-sizing: border-box; /* Biar padding gak nambah lebar */
        }

        .btn {
            background-color: var(--accent);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #2980b9;
        }

        /* TABEL */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #f8f9fa;
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid #eee;
            color: #7f8c8d;
            font-size: 13px;
            text-transform: uppercase;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .id-badge {
            background: #ebf5fb;
            color: var(--accent);
            padding: 3px 8px;
            border-radius: 4px;
            font-family: monospace;
            font-weight: bold;
        }

        .btn-delete {
            color: #e74c3c;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-delete:hover {
            text-decoration: underline;
        }

        /* ALERT */
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 800px) {
            .container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<nav>
    <a href="#" class="nav-brand">🏥 RS IGD SYSTEM</a>
    <ul class="nav-links">
        <li><a href="{{ route('registrasi.index') }}">REGISTRASI</a></li>
        <li><a href="{{ route('pasien.index') }}">PASIEN</a></li>
        <li><a href="{{ route('obat.index') }}" class="active">OBAT</a></li>
        <li><a href="{{ route('petugas.index') }}">PETUGAS</a></li>
        <li><a href="{{ route('rekam_obat.index') }}">REKAM OBAT</a></li>
        <li><a href="{{ route('disposisi.index') }}">DISPOSISI</a></li>
        <li><a href="{{ route('tindakan.index') }}">TINDAKAN</a></li>
    </ul>
</nav>

<div class="container">
    <div class="card">
        <h3>Tambah Obat</h3>
        
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('obat.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Obat</label>
                <input type="text" name="nama_obat" placeholder="Contoh: Amoxicillin" required>
            </div>
            <button type="submit" class="btn">Simpan Data</button>
        </form>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="border:none; margin:0;">Daftar Obat</h3>
            <span style="font-size: 12px; color: #999;">Total: {{ count($data) }} Item</span>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Obat</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $obat)
                <tr>
                    <td><span class="id-badge">#{{ $obat->id_obat }}</span></td>
                    <td><strong>{{ $obat->nama_obat }}</strong></td>
                    <td style="text-align: center;">
                        <form action="{{ route('obat.destroy', $obat->id_obat) }}" method="POST" onsubmit="return confirm('Hapus obat ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align: center; color: #999; padding: 30px;">Belum ada data obat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>