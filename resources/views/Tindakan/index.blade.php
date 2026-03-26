<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Data Tindakan - RS IGD</title>
    <style>
        :root { --primary: #2c3e50; --accent: #3498db; --success: #27ae60; --danger: #e74c3c; --bg: #f8f9fa; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--bg); margin: 0; padding: 0; }
        .container { max-width: 900px; margin: 20px auto; padding: 0 20px; }
        
    
        .navbar { background: var(--primary); padding: 0 25px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .nav-brand { color: white; font-weight: bold; font-size: 20px; }
        .nav-links { display: flex; list-style: none; margin: 0; padding: 0; }
        .nav-links li a { display: block; padding: 20px 15px; color: #ecf0f1; text-decoration: none; font-weight: 500; transition: 0.3s; }
        .nav-links li a:hover { background: rgba(255,255,255,0.1); color: white; }
        .nav-links li a.active { border-bottom: 4px solid var(--accent); color: white; }

        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .form-grid { display: grid; grid-template-columns: 2fr 1fr auto; gap: 10px; align-items: end; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #34495e; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; color: white; }
        .btn-add { background: var(--success); }
        .btn-del { background: var(--danger); font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #ecf0f1; padding: 12px; text-align: left; border-bottom: 2px solid #bdc3c7; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .price { text-align: right; font-family: 'Courier New', Courier, monospace; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-brand">🏥 RS IGD SYSTEM</div>
    <ul class="nav-links">
         <li><a href="{{ route('registrasi.index') }}">⬅️ REGISTRASI</a></li>
        <li><a href="{{ route('tindakan.index') }}" class="active"> TINDAKAN</a></li>
        <li><a href="{{ route('rekam_tindakan.index') }}">REKAM TINDAKAN</a></li>
    </ul>
</nav>

<div class="container">
    <div class="card">
        <h3>➕ Tambah Jenis Tindakan Baru</h3>
        <form action="{{ route('tindakan.store') }}" method="POST" class="form-grid">
            @csrf
            <div>
                <label>Nama Tindakan</label>
                <input type="text" name="nama_tindakan" placeholder="Contoh: Pasang Infus" required>
            </div>
            <div>
                <label>Biaya (Rp)</label>
                <input type="number" name="biaya" placeholder="50000" required>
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
                    <th style="text-align: right;">Biaya</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $t)
                <tr>
                    <td>{{ $t->nama_tindakan }}</td>
                    <td class="price">Rp {{ number_format($t->biaya, 0, ',', '.') }}</td>
                    <td style="text-align: center;">
                        <form action="{{ route('tindakan.destroy', $t->id_tindakan) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-del" onclick="return confirm('Hapus tindakan ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</body>
</html>