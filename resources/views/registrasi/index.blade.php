<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran IGD & Triase</title>
    <style>
        :root {
            --primary: #2c3e50;
            --accent: #3498db;
            --bg: #f4f7f6;
            --white: #ffffff;
            --success: #27ae60;
            --warning: #f39c12;
        }

        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; padding: 0; }
        
        nav { background: var(--primary); padding: 0 25px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .nav-brand { color: white; font-weight: bold; font-size: 18px; }
        .nav-links { display: flex; list-style: none; margin: 0; padding: 0; }
        .nav-links li a { display: block; padding: 20px 15px; color: #ecf0f1; text-decoration: none; font-weight: bold; font-size: 13px; transition: 0.3s; }
        .nav-links li a:hover { background: rgba(255,255,255,0.1); }
        .nav-links li a.active { border-bottom: 4px solid var(--accent); }

        .container { max-width: 1400px; margin: 20px auto; padding: 0 20px; }
        .main-grid { display: grid; grid-template-columns: 350px 1fr; gap: 20px; }
        .card { background: var(--white); padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        
        h3 { color: var(--primary); margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; }

        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #555; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        
        .btn { padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; transition: 0.3s; }
        .btn-primary { background: var(--accent); color: white; }
        .btn-primary:hover { background: #2980b9; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 13px; }
        th { background: #f8f9fa; text-align: left; padding: 12px; border-bottom: 2px solid #dee2e6; color: #7f8c8d; }
        td { padding: 12px; border-bottom: 1px solid #eee; }

        /* Badge Prioritas */
        .p1 { color: white; background: #e74c3c; padding: 3px 8px; border-radius: 4px; font-weight: bold; } 
        .p2 { color: white; background: #e67e22; padding: 3px 8px; border-radius: 4px; }
        .p3 { color: black; background: #f1c40f; padding: 3px 8px; border-radius: 4px; }
        .p4 { color: white; background: #2ecc71; padding: 3px 8px; border-radius: 4px; }

        /* Badge Status */
        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .status-antre { background: #ebf5fb; color: #2980b9; border: 1px solid #3498db; }
        .status-selesai { background: #e9f7ef; color: #27ae60; border: 1px solid #2ecc71; }
        
        .no-antrean { font-family: 'Courier New', Courier, monospace; font-weight: bold; color: var(--primary); font-size: 16px; }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">🏥 RS IGD SYSTEM</div>
    <ul class="nav-links">
        <li><a href="{{ route('registrasi.index') }}" class="active">REGISTRASI IGD</a></li>
        <li><a href="{{ route('tindakan.index') }}"> TINDAKAN</a></li>
        <li><a href="{{ route('rekam_tindakan.index') }}">REKAM TINDAKAN</a></li>
        <li><a href="{{ route('pasien.index') }}">PASIEN</a></li>
        <li><a href="{{ route('petugas.index') }}"> PETUGAS</a></li>
        <li><a href="{{ route('obat.index') }}"> OBAT</a></li>
        <li><a href="{{ route('rekam_obat.index') }}">REKAM OBAT</a></li>
        <li><a href="{{ route('disposisi.index') }}">DISPOSISI</a></li>

    </ul>
</nav>

<div class="container">
    <div class="main-grid">
        <!-- FORM PENDAFTARAN -->
        <div class="card">
            <h3>Input Pendaftaran</h3>
            <form action="{{ route('registrasi.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Waktu Registrasi</label>
                    <input type="datetime-local" name="tanggal_registrasi" id="waktu_input" required>
                </div>

                <div class="form-group">
                    <label>Pasien</label>
                    <select name="id_pasien" required>
                        <option value="">-- Pilih Pasien --</option>
                        @foreach($pasiens as $p)
                            <option value="{{ $p->id_pasien }}">{{ $p->nama }} ({{ $p->nik }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Petugas Penerima</label>
                    <select name="id_petugas" required>
                        <option value="">-- Pilih Petugas --</option>
                        @foreach($petugas as $ptg)
                            <option value="{{ $ptg->id_petugas }}">{{ $ptg->nama_petugas }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Keluhan Utama</label>
                    <textarea name="keluhan" rows="2" placeholder="Apa yang dirasakan pasien?" required></textarea>
                </div>

                <div style="display: flex; gap: 10px;">
                    <div class="form-group" style="flex: 1;">
                        <label>Prioritas</label>
                        <select name="prioritas" required>
                            <option value="P1">P1 - Resusitasi</option>
                            <option value="P2">P2 - Emergent</option>
                            <option value="P3">P3 - Urgent</option>
                            <option value="P4">P4 - Non Urgent</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Suhu (°C)</label>
                        <input type="number" step="0.1" name="suhu" placeholder="36.5" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Tekanan Darah</label>
                    <input type="text" name="tekanan_darah" placeholder="120/80 mmHg" required>
                </div>

                <button type="submit" class="btn btn-primary">Daftarkan Pasien</button>
            </form>
        </div>

        <!-- TABEL DATA PASIEN HARI INI -->
        <div class="card">
            <h3>Kunjungan Pasien Hari Ini</h3>
            <table>
                <thead>
                    <tr>
                        <th>Antrean</th>
                        <th>Waktu</th>
                        <th>Nama Pasien</th>
                        <th>Prioritas</th>
                        <th>Tensi/Suhu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
    @foreach($data as $item)
    <tr>
        <td><span class="no-antrean">{{ $item->nomor_antrian ?? '---' }}</span></td>
        
        <td>{{ $item->tanggal_masuk ? date('H:i', strtotime($item->tanggal_masuk)) : '-' }} WIB</td>
        
        <td><strong>{{ $item->pasien->nama ?? 'N/A' }}</strong></td>
        
        <td>
            @if($item->triase)
                <span class="{{ strtolower($item->triase->prioritas) }}">{{ $item->triase->prioritas }}</span>
            @else
                <span style="color: #ccc;">-</span>
            @endif
        </td>
        
        <td>
            {{ $item->triase->tekanan_darah ?? '-' }} | {{ $item->triase->suhu ?? '-' }}°C
        </td>
        
        <td>
            <span class="status-badge {{ $item->status == 'Selesai' ? 'status-selesai' : 'status-antre' }}">
                {{ $item->status ?? 'Antre' }}
            </span>
        </td>

        <td>
             <form action="{{ route('registrasi.destroy', $item->id_registrasi) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('Hapus data ini?')" style="color:red; border:none; background:none; cursor:pointer; font-size: 11px;">Hapus</button>
             </form>
        </td>
             </tr>
             @endforeach
            </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    window.onload = function() {
        const sekarang = new Date();
        const tahun = sekarang.getFullYear();
        const bulan = String(sekarang.getMonth() + 1).padStart(2, '0');
        const hari = String(sekarang.getDate()).padStart(2, '0');
        const jam = String(sekarang.getHours()).padStart(2, '0');
        const menit = String(sekarang.getMinutes()).padStart(2, '0');
        const formatWaktu = `${tahun}-${bulan}-${hari}T${jam}:${menit}`;
        document.getElementById('waktu_input').value = formatWaktu;
    };
</script>

</body>
</html>