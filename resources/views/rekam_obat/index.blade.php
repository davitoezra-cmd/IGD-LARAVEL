<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekam Obat - RS IGD</title>
    <style>
        /* CSS VARIABEL & DASAR */
        :root {
            --primary: #2c3e50;
            --accent: #3498db;
            --bg: #f4f7f6;
            --white: #ffffff;
            --text: #333;
            --border: #ddd;
            --danger: #e74c3c;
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
            font-size: 18px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        .nav-links li { margin-left: 20px; }

        .nav-links a {
            color: #ecf0f1;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-links a.active {
            border-bottom: 2px solid var(--accent);
            padding-bottom: 5px;
        }

        /* LAYOUT */
        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 25px;
        }

        .card {
            background: var(--white);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        h3 {
            margin-top: 0;
            font-size: 16px;
            color: var(--primary);
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        /* FORM ELEMENTS */
        .form-group { margin-bottom: 12px; }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            font-size: 13px;
        }

        select, input {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid var(--border);
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .btn-submit {
            background-color: var(--accent);
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-submit:hover { background-color: #2980b9; }

        /* TABLE ELEMENTS */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }

        th {
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            color: #7f8c8d;
            border-bottom: 2px solid #eee;
            padding: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #f1f1f1;
            font-size: 13px;
        }

        .badge-obat {
            background: #e8f4fd;
            color: var(--accent);
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: bold;
        }

        .btn-delete {
            color: var(--danger);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        /* ALERT */
        .alert {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .container { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<nav>
    <a href="#" class="nav-brand">🏥 RS IGD</a>
    <ul class="nav-links">
        <li><a href="{{ route('registrasi.index') }}">REGISTRASI</a></li>
        <li><a href="{{ route('pasien.index') }}">PASIEN</a></li>
        <li><a href="{{ route('obat.index') }}">OBAT</a></li>
        <li><a href="{{ route('rekam_obat.index') }}" class="active">REKAM OBAT</a></li>
        <li><a href="{{ route('disposisi.index') }}">DISPOSISI</a></li>
        <li><a href="{{ route('tindakan.index') }}">TINDAKAN</a></li>
        <li><a href="{{ route('rekam_tindakan.index') }}">REKAM TINDAKAN</a></li>
        <li><a href="{{ route('petugas.index') }}">PETUGAS</a></li>
        
    </ul>
</nav>

<div class="container">
    <div class="card">
        <h3>Input Rekam Obat</h3>
        
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <form action="{{ route('rekam_obat.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Pilih Pasien</label>
                <select name="id_registrasi" required>
                    <option value="">-- Pilih --</option>
                    @foreach($registrasi as $r)
                        <option value="{{ $r->id_registrasi }}">
                            [{{ $r->nomor_antrian }}] {{ $r->pasien->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Nama Obat</label>
                <select name="id_obat" required>
                    <option value="">-- Pilih --</option>
                    @foreach($obat as $o)
                        <option value="{{ $o->id_obat }}">{{ $o->nama_obat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jumlah Obat</label>
                <input type="number" name="jumlah" placeholder="" required>
            </div>

            <button type="submit" class="btn-submit">Simpan </button>
        </form>
    </div>

    <div class="card">
        <h3>Riwayat Pemberian Obat</h3>
        <table>
            <thead>
                <tr>
                    <th>Pasien</th>
                    <th>Obat</th>
                    <th>Jumlah</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>
                        <strong>{{ $item->registrasi->pasien->nama ?? 'N/A' }}</strong><br>
                        <small style="color:#999">{{ $item->registrasi->nomor_antrian ?? '-' }}</small>
                    </td>
                    <td><span class="badge-obat">{{ $item->obat->nama_obat ?? 'N/A' }}</span></td>
                    <td>{{ $item->jumlah }} Item</td>
                    <td style="text-align: center;">
                        <form action="{{ route('rekam_obat.destroy', $item->id_rekam_obat) }}" method="POST" onsubmit="return confirm('Hapus data?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: #999; padding: 20px;">Belum ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>