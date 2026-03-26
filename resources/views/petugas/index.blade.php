<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data Petugas - IGD</title>
    <style>
        :root {
            --primary: #2c3e50;
            --accent: #16a085;
            --danger: #e74c3c;
            --bg: #f8f9fa;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--bg);
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        header {
            margin-bottom: 30px;
            border-bottom: 3px solid var(--accent);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 10px;
        }

        h2 { margin: 0; color: var(--primary); }

        /* Layout Grid: Kiri Form, Kanan Tabel */
        .main-layout {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 25px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        /* Form Styling */
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px; }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary { background: var(--accent); color: white; width: 100%; }
        .btn-primary:hover { background: #148f77; }
        .btn-danger { background: var(--danger); color: white; font-size: 12px; }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            text-align: left;
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: var(--primary);
            color: white;
            text-transform: uppercase;
            font-size: 13px;
        }

        tr:hover { background-color: #f9f9f9; }

        .alert {
            padding: 15px;
            background-color: #d4edda;
            color: #155724;
            border-radius: 4px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        .badge-jabatan {
            background: #e1f5fe;
            color: #0288d1;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h2>Master Data Petugas IGD</h2>
        <a href="{{ route('registrasi.index') }}" style="color: var(--accent); text-decoration: none; font-weight: bold;">← Kembali ke Registrasi</a>
    </header>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="main-layout">
        <div class="card">
            <h3 style="margin-top: 0; font-size: 18px;">Tambah Petugas</h3>
            <form action="{{ route('petugas.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_petugas" placeholder="Nama dan Gelar" required>
                </div>

                <div class="form-group">
                    <label>Jabatan</label>
                    <select name="jabatan" required>
                        <option value="">-- Pilih Jabatan --</option>
                        <option value="Dokter Umum">Dokter Umum</option>
                        <option value="Dokter Spesialis">Dokter Spesialis</option>
                        <option value="Perawat">Perawat</option>
                        <option value="Administrasi">Administrasi</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="number" name="telepon" placeholder="0812xxxxxx">
                </div>

                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </form>
        </div>

        <div class="card" style="padding: 0; overflow: hidden;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Petugas</th>
                        <th>Jabatan</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td style="font-weight: bold;">{{ $item->nama_petugas }}</td>
                        <td><span class="badge-jabatan">{{ $item->jabatan }}</span></td>
                        <td>{{ $item->telepon ?? '-' }}</td>
                        <td>
                            <form action="{{ route('petugas.destroy', $item->id_petugas) }}" method="POST" onsubmit="return confirm('Hapus petugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px; color: #999;">Belum ada data petugas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>