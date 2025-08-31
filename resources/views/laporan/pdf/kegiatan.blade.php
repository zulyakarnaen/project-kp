<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kegiatan - SIMJK SPPG</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            line-height: 1.4;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            color: #666;
        }
        
        .header p {
            margin: 5px 0;
            color: #888;
        }
        
        .info-section {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .info-label {
            font-weight: bold;
            color: #333;
        }
        
        .info-value {
            color: #666;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th {
            background-color: #333;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }
        
        td {
            padding: 6px 8px;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .text-center {
            text-align: center;
        }
        
        .description {
            max-width: 200px;
            word-wrap: break-word;
        }
        
        .participants {
            max-width: 150px;
            word-wrap: break-word;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISTEM INFORMASI MANAJEMEN JADWAL & KEGIATAN</h1>
        <h2>LAPORAN KEGIATAN</h2>
        <p>Satuan Pusat Pelayanan Gizi</p>
    </div>
    
    <div class="info-section">
        <div class="info-row">
            <span class="info-label">Tanggal Cetak:</span>
            <span class="info-value">{{ now()->format('d/m/Y H:i:s') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Filter:</span>
            <span class="info-value">{{ $filterLabel ?? 'Semua Data' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Total Data:</span>
            <span class="info-value">{{ $data->count() }} records</span>
        </div>
        @if(isset($customStartDate) && isset($customEndDate))
        <div class="info-row">
            <span class="info-label">Periode:</span>
            <span class="info-value">{{ $customStartDate }} s/d {{ $customEndDate }}</span>
        </div>
        @endif
    </div>
    
    @if($data && $data->count() > 0)
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th width="20%">Nama Kegiatan</th>
                <th width="10%">Waktu</th>
                <th width="15%">Tempat</th>
                <th width="15%">Penanggung Jawab</th>
                <th width="8%">Partisipan</th>
                <th width="15%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">
                    <strong>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</strong><br>
                    <small>{{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->dayName }}</small>
                </td>
                <td>{{ $item->nama_kegiatan ?? 'N/A' }}</td>
                <td class="text-center">
                    @if(isset($item->waktu_mulai) && isset($item->waktu_selesai))
                        @php
                            $waktuMulai = $item->waktu_mulai;
                            $waktuSelesai = $item->waktu_selesai;
                            
                            // Handle jika waktu adalah Carbon object
                            if ($waktuMulai instanceof \Carbon\Carbon) {
                                $waktuMulai = $waktuMulai->format('H:i');
                            }
                            if ($waktuSelesai instanceof \Carbon\Carbon) {
                                $waktuSelesai = $waktuSelesai->format('H:i');
                            }
                        @endphp
                        {{ $waktuMulai }} - {{ $waktuSelesai }}
                    @elseif(isset($item->waktu_mulai))
                        @php
                            $waktuMulai = $item->waktu_mulai;
                            if ($waktuMulai instanceof \Carbon\Carbon) {
                                $waktuMulai = $waktuMulai->format('H:i');
                            }
                        @endphp
                        {{ $waktuMulai }}
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $item->tempat ?? 'N/A' }}</td>
                <td>{{ $item->penanggung_jawab ?? 'N/A' }}</td>
                <td class="text-center participants">
                    @php
                        // Count participants from daftar_partisipan
                        $partisipanArray = [];
                        $actualCount = 0;
                        
                        if($item->daftar_partisipan) {
                            $partisipanArray = array_filter(array_map('trim', explode(',', $item->daftar_partisipan)));
                            $actualCount = count($partisipanArray);
                        }
                        
                        // Use count from list if available, or from manual field
                        $displayCount = $actualCount > 0 ? $actualCount : ($item->jumlah_partisipan ?? 0);
                    @endphp
                    <strong>{{ $displayCount }} orang</strong>
                    @if(count($partisipanArray) > 0)
                        <br><small>{{ implode(', ', array_slice($partisipanArray, 0, 3)) }}
                        @if(count($partisipanArray) > 3)
                            <br>dan {{ count($partisipanArray) - 3 }} lainnya
                        @endif
                        </small>
                    @endif
                </td>
                <td class="description">{{ $item->keterangan ?? 'Tidak ada deskripsi' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div style="text-align: center; margin-top: 50px; color: #666;">
        <h3>Tidak ada data kegiatan untuk ditampilkan</h3>
        <p>Filter: {{ $filterLabel ?? 'Semua Data' }}</p>
    </div>
    @endif
    
    <div class="footer">
        <p>Dokumen ini digenerate secara otomatis oleh Sistem Informasi Manajemen Jadwal & Kegiatan (SIMJK) SPPG</p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }} | Total: {{ $data->count() }} records</p>
    </div>
</body>
</html>