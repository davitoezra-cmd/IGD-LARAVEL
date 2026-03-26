<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien IGD</title>
    <style>
        :root {
            --primary: #2c3e50;
            --accent: #3498db;
            --danger: #e74c3c;
            --bg: #f8f9fa;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--bg);
            margin: 0;
            padding: 20px;
        }

        .container { max-width: 1200px; margin: 0 auto; }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 10px;
            border-bottom: 3px solid var(--accent);
            margin-bottom: 25px;
        }

        h2 { margin: 0; color: var(--primary); }

        .main-layout {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        /* Form Styling */
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px; }
        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        textarea { height: 80px; resize: none; }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-submit { background: var(--accent); color: white; width: 100%; }
        .btn-submit:hover { background: #2980b9; }
        .btn-danger { background: var(--danger); color: white; font-size: 11px; }

        /* Table Styling */
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #eee; }
        th { background: var(--primary); color: white; font-size: 13px; }
        tr:hover { background: #fcfcfc; }

        .alert {
            padding: 12px;
            background: #d4edda;
            color: #155724;
            border-radius: 4px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        .error-list {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            list-style: none;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h2>Master Data Pasien IGD</h2>
        <a href="{{ route('registrasi.index') }}" style="color: var(--accent); text-decoration: none; font-weight: bold;">← Ke Registrasi</a>
    </header>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <ul class="error-list">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <div class="main-layout">
        <div class="card">
            <h3 style="margin-top:0">Pendaftaran Pasien</h3>
            <form action="{{ route('pasien.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>NIK (16 Digit)</label>
                    <input type="number" name="nik" placeholder="35xxxxxxxxxxxxxx" required>
                </div>
                <div class="form-group">
                    <label>Nama Pasien</label>
                    <input type="text" name="nama" placeholder="Nama Lengkap" required>
                </div>
                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="number" name="telepon" placeholder="0812..." required>
                </div>
                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat" placeholder="Alamat sesuai KTP" required></textarea>
                </div>
                <button type="submit" class="btn btn-submit">Simpan Data Pasien</button>
            </form>
        </div>

        <div class="card" style="padding:0; overflow: hidden;">
            <table>
                <thead>
                    <tr>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                    <tr>
                        <td style="font-family: monospace;">{{ $item->nik }}</td>
                        <td><strong>{{ $item->nama }}</strong></td>
                        <td style="font-size: 13px;">{{ $item->alamat }}</td>
                        <td>{{ $item->telepon }}</td>
                        <td>
                            <form action="{{ route('pasien.destroy', $item->id_pasien) }}" method="POST" onsubmit="return confirm('Hapus data pasien ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 20px; color: #999;">Data pasien kosong.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>