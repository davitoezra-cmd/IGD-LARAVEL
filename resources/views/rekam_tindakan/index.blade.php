<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pelayanan Tindakan Pasien - RS IGD</title>
    <style>
        :root { --primary: #3498db; --dark: #2c3e50; --bg: #f0f2f5; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; padding: 0; }
        .container { max-width: 1100px; margin: 20px auto; padding: 0 20px; }
        
        /* Navbar Styling */
        .navbar { background: var(--dark); padding: 0 25px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .nav-brand { color: white; font-weight: bold; font-size: 20px; }
        .nav-links { display: flex; list-style: none; margin: 0; padding: 0; }
        .nav-links li a { display: block; padding: 20px 15px; color: #ecf0f1; text-decoration: none; font-weight: 500; transition: 0.3s; }
        .nav-links li a:hover { background: rgba(255,255,255,0.1); color: white; }
        .nav-links li a.active { border-bottom: 4px solid var(--primary); color: white; }

        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .badge-id { background: #e8f4fd; color: #2980b9; padding: 5px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        h2 { color: var(--dark); border-left: 5px solid var(--primary); padding-left: 15px; margin-top: 0; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; align-items: end; }
        select, input { width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; }
        label { display: block; font-size: 13px; margin-bottom: 5px; font-weight: 600; color: #666; }
        .btn-submit { background: var(--primary); color: white; border: none; padding: 12px 25px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid #eee; color: #888; text-transform: uppercase; font-size: 11px; }
        td { padding: 15px; border-bottom: 1px solid #f9f9f9; vertical-align: middle; }
        .patient-name { font-weight: bold; color: var(--dark); }
        .date-time { color: #7f8c8d; font-size: 13px; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-brand">🏥 RS IGD SYSTEM</div>
    <ul class="nav-links">
        <li><a href="{{ route('registrasi.index') }}">⬅️ REGISTRASI</a></li>
        <li><a href="{{ route('tindakan.index') }}"> TINDAKAN</a></li>
        <li><a href="{{ route('rekam_tindakan.index') }}" class="active">REKAM TINDAKAN</a></li>
        <li><a href="{{ route('pasien.index') }}">PASIEN</a></li>
        <li><a href="{{ route('petugas.index') }}"> PETUGAS</a></li>
        <li><a href="{{ route('obat.index') }}"> OBAT</a></li>
        <li><a href="{{ route('rekam_obat.index') }}">REKAM OBAT</a></li>
        <li><a href="{{ route('disposisi.index') }}">DISPOSISI</a></li>
    </ul>
</nav>

<div class="container">
    <div class="card">
        <h2>🏥 Pelayanan Tindakan Medis</h2>
        <p>Input tindakan yang diberikan kepada pasien di ruang IGD.</p>
        
        <form action="{{ route('rekam_tindakan.store') }}" method="POST" class="form-row">
            @csrf
            <div>
                <label>Pilih Pasien (Registrasi)</label>
                <select name="id_registrasi" required>
                    <option value="">-- Pilih Antrean Pasien --</option>
                    @foreach(\App\Models\Registrasi::with('pasien')->get() as $reg)
                        <option value="{{ $reg->id_registrasi }}">
                            {{ $reg->pasien->nama }} (ID: {{ $reg->id_registrasi }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Tindakan Medis</label>
                <select name="id_tindakan" required>
                    <option value="">-- Pilih Tindakan --</option>
                    @foreach(\App\Models\Tindakan::all() as $tin)
                        <option value="{{ $tin->id_tindakan }}">{{ $tin->nama_tindakan }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Waktu Pelaksanaan</label>
                <input type="datetime-local" name="tanggal_tindakan" id="waktu_sekarang" required>
            </div>
            <button type="submit" class="btn-submit">Catat Tindakan</button>
        </form>
    </div>

    <div class="card">
        <h3>📋 Riwayat Tindakan Pasien Hari Ini</h3>
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>ID Pasien</th>
                    <th>Nama Pasien</th>
                    <th>Tindakan Diberikan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $rekam)
                <tr>
                    <td class="date-time">{{ date('d/m H:i', strtotime($rekam->tanggal_tindakan)) }}</td>
                    <td><span class="badge-id">REG-{{ $rekam->id_registrasi }}</span></td>
                    <td class="patient-name">{{ $rekam->registrasi->pasien->nama ?? 'N/A' }}</td>
                    <td><strong>{{ $rekam->tindakan->nama_tindakan ?? 'N/A' }}</strong></td>
                    <td>
                        <form action="{{ route('rekam_tindakan.destroy', $rekam->id_rekam) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" style="color: #e74c3c; background:none; border:none; cursor:pointer; font-size: 12px;">Hapus Catatan</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    window.onload = function() {
        let now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        document.getElementById('waktu_sekarang').value = now.toISOString().slice(0, 16);
    }
</script>

</body>
</html>