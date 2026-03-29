<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disposisi Pasien - RS IGD</title>
    <style>
        :root {
            --primary: #2c3e50;
            --accent: #3498db;
            --bg: #f4f7f6;
            --white: #ffffff;
            --text: #333;
            --border: #ddd;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--bg);
            margin: 0; padding: 0; color: var(--text);
        }

        /* NAVBAR */
        nav {
            background-color: var(--primary);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-brand { color: white; font-weight: bold; text-decoration: none; }
        .nav-links { list-style: none; display: flex; gap: 20px; margin: 0; }
        .nav-links a { color: #ecf0f1; text-decoration: none; font-size: 13px; font-weight: 600; }
        .nav-links a.active { border-bottom: 2px solid var(--accent); padding-bottom: 5px; }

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

        h3 { margin-top: 0; font-size: 16px; color: var(--primary); border-bottom: 1px solid #eee; padding-bottom: 10px; }

        /* FORM */
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px; }
        select { width: 100%; padding: 10px; border: 1px solid var(--border); border-radius: 4px; background: white; }
        .btn-submit {
            background-color: var(--accent);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { text-align: left; font-size: 12px; color: #7f8c8d; border-bottom: 2px solid #eee; padding: 10px; }
        td { padding: 12px 10px; border-bottom: 1px solid #f1f1f1; font-size: 14px; }

        /* BADGE STATUS */
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .rujuk { background: #fdf2f2; color: #e74c3c; }
        .rawat_inap { background: #f0fdf4; color: #16a34a; }
        .rawat_jalan { background: #eff6ff; color: #2563eb; }

        .btn-delete { color: #e74c3c; border: none; background: none; cursor: pointer; font-size: 12px; font-weight: bold; }

        .alert { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px; }

        @media (max-width: 768px) { .container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<nav>
    <a href="#" class="nav-brand">🏥 RS IGD</a>
    <ul class="nav-links">
        <li><a href="{{ route('registrasi.index') }}">REGISTRASI</a></li>
        <li><a href="{{ route('pasien.index') }}">PASIEN</a></li>
        <li><a href="{{ route('rekam_obat.index') }}">REKAM OBAT</a></li>
        <li><a href="{{ route('disposisi.index') }}" class="active">DISPOSISI</a></li>
        <li><a href="{{ route('tindakan.index') }}">TINDAKAN</a></li>
        <li><a href="{{ route('rekam_tindakan.index') }}">REKAM TINDAKAN</a></li>
        <li><a href="{{ route('petugas.index') }}">PETUGAS</a></li>
        <li><a href="{{ route('obat.index') }}">OBAT</a></li>
        
    </ul>
</nav>

<div class="container">
    <div class="card">
        <h3>Input Disposisi</h3>
        
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <form action="{{ route('disposisi.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Pilih Pasien</label>
                <select name="id_registrasi" required>
                    <option value="">-- Pilih Antrean --</option>
                    @foreach($registrasi as $r)
                        <option value="{{ $r->id_registrasi }}">
                            [{{ $r->nomor_antrian }}] {{ $r->pasien->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jenis Disposisi</label>
                <select name="jenis_disposisi" required>
                    <option value="">-- Pilih Keputusan --</option>
                    <option value="rujuk">Rujuk </option>
                    <option value="rawat_inap">Rawat Inap</option>
                    <option value="rawat_jalan">Rawat Jalan </option>
                </select>
            </div>

            <button type="submit" class="btn-submit">Simpan Disposisi</button>
        </form>
    </div>

    <div class="card">
        <h3>Riwayat Keputusan Pasien</h3>
        <table>
            <thead>
                <tr>
                    <th>Pasien</th>
                    <th>Keputusan Akhir</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>
                        <strong>{{ $item->registrasi->pasien->nama ?? 'N/A' }}</strong><br>
                        <small style="color:#999">Antrean: {{ $item->registrasi->nomor_antrian ?? '-' }}</small>
                    </td>
                    <td>
                        <span class="badge {{ $item->jenis_disposisi }}">
                            {{ str_replace('_', ' ', $item->jenis_disposisi) }}
                        </span>
                    </td>
                    <td style="text-align: center;">
                        <form action="{{ route('disposisi.destroy', $item->id_disposisi) }}" method="POST" onsubmit="return confirm('Hapus data?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align: center; color: #999; padding: 20px;">Belum ada data disposisi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>