<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Data Tindakan - RS IGD</title>
    <style>
        :root {
            --primary: #2c3e50;
            --success: #27ae60;
            --danger: #e74c3c;
            --bg: #f4f7f6;
            --white: #ffffff;
            --border: #ddd;
            --text-light: #ecf0f1;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg);
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* NAVIGATION BAR */
        .navbar {
            background-color: var(--primary);
            color: white;
            padding: 0 30px; /* Diubah agar padding li menyesuaikan */
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-brand {
            font-size: 20px;
            font-weight: bold;
        }

        .nav-links {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        .nav-links li {
            margin: 0;
        }

        .nav-links a {
            color: var(--text-light);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 25px 20px; /* Padding lebih besar agar area klik luas */
            display: inline-block;
            transition: 0.3s;
        }

        .nav-links a:hover {
            background-color: rgba(255,255,255,0.1);
            color: white;
        }

        
        /* MAIN CONTENT */
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: var(--white);
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .card h3 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 18px;
            color: var(--primary);
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }

        /* FORM STYLING */
        .form-grid {
            display: flex;
            gap: 15px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 200px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }

        /* BUTTONS */
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-add { background-color: var(--success); color: white; }
        .btn-add:hover { background-color: #219150; }

        .btn-del { 
            background-color: transparent; 
            color: var(--danger); 
            border: 1px solid var(--danger); 
            padding: 5px 12px; 
            font-size: 12px; 
        }
        .btn-del:hover { background-color: var(--danger); color: white; }

        /* TABLE STYLING */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #f8f9fa;
            color: #7f8c8d;
            font-size: 13px;
            text-transform: uppercase;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid #eee;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f1f1f1;
            font-size: 15px;
        }

        .price-column {
            text-align: right;
            font-weight: bold;
            color: var(--primary);
            font-family: 'Consolas', monospace;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .form-grid { flex-direction: column; align-items: stretch; }
            .btn { width: 100%; }
            .navbar { flex-direction: column; padding: 15px; }
            .nav-links { margin-top: 15px; }
            .nav-links a { padding: 10px; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-brand">🏥 RS IGD SYSTEM</div>
    <ul class="nav-links">
        <li><a href="{{ route('registrasi.index') }}">⬅️ REGISTRASI</a></li>
        
        <li><a href="{{ route('tindakan.index') }}" class="active"> TINDAKAN</a></li>
        <li><a href="{{ route('rekam_tindakan.index') }}">REKAM TINDAKAN</a></li>
        <li><a href="{{ route('pasien.index') }}">PASIEN</a></li>
        <li><a href="{{ route('petugas.index') }}"> PETUGAS</a></li>
        <li><a href="{{ route('obat.index') }}"> OBAT</a></li>
        <li><a href="{{ route('rekam_obat.index') }}">REKAM OBAT</a></li>
        <li><a href="{{ route('disposisi.index') }}">DISPOSISI</a></li>

    </ul>
</nav>

<div class="container">
    <div class="card">
        <h3>➕ Tambah Jenis Tindakan Baru</h3>
        <form action="{{ route('tindakan.store') }}" method="POST" class="form-grid">
            @csrf
            <div class="form-group">
                <label>Nama Layanan/Tindakan</label>
                <input type="text" name="nama_tindakan" placeholder="Contoh: Rontgen Dada" required>
            </div>
            <div class="form-group">
                <label>Biaya (Rp)</label>
                <input type="number" name="biaya" placeholder="Masukkan nominal..." required>
            </div>
            <button type="submit" class="btn btn-add">Simpan</button>
        </form>
    </div>

    <div class="card">
        <h3>📋 Daftar Layanan & Tarif</h3>
        <table>
            <thead>
                <tr>
                    <th>Nama Tindakan</th>
                    <th style="text-align: right;">Biaya Layanan</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $t)
                <tr>
                    <td>{{ $t->nama_tindakan }}</td>
                    <td class="price-column">Rp {{ number_format($t->biaya, 0, ',', '.') }}</td>
                    <td style="text-align: center;">
                        <form action="{{ route('tindakan.destroy', $t->id_tindakan) }}" method="POST" onsubmit="return confirm('Hapus tindakan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-del">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align: center; color: #999; padding: 30px;">Belum ada data tindakan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>