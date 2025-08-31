<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Jadwal - SIMJK SPPG</title>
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
        
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        
        .badge-warning {
            background-color: #ffc107;
            color: #333;
        }
        
        .badge-info {
            background-color: #17a2b8;
            color: white;
        }
        
        .badge-secondary {
            background-color: #6c757d;
            color: white;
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
        <h2>LAPORAN JADWAL</h2>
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
                <th width="15%">Tanggal</th>
                <th width="12%">Waktu</th>
                <th width="20%">Nama Petugas</th>
                <th width="25%">Kegiatan</th>
                <th width="15%">Divisi</th>
                <th width="8%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">
                    <strong>{{ \Carbon\Carbon::parse($item->hari_tanggal)->format('d/m/Y') }}</strong><br>
                    <small>{{ \Carbon\Carbon::parse($item->hari_tanggal)->locale('id')->dayName }}</small>
                </td>
                <td class="text-center">
                    {{-- Tampilkan waktu mentah tanpa parsing --}}
                    {{ $item->getRawOriginal('waktu') ?? $item->waktu ?? 'N/A' }}
                </td>
                <td>{{ $item->nama_petugas ?? 'N/A' }}</td>
                <td>{{ $item->kegiatan_harian ?? 'N/A' }}</td>
                <td class="text-center">{{ $item->divisi ?? 'N/A' }}</td>
                <td class="text-center">
                    @php
                        try {
                            $tanggalJadwal = \Carbon\Carbon::parse($item->hari_tanggal);
                            $sekarang = \Carbon\Carbon::now();
                            
                            if ($tanggalJadwal->lt($sekarang->startOfDay())) {
                                $status = 'Selesai';
                                $badgeClass = 'badge-success';
                            } elseif ($tanggalJadwal->isSameDay($sekarang)) {
                                $status = 'Hari Ini';
                                $badgeClass = 'badge-warning';
                            } else {
                                $status = 'Upcoming';
                                $badgeClass = 'badge-info';
                            }
                        } catch (Exception $e) {
                            $status = 'N/A';
                            $badgeClass = 'badge-secondary';
                        }
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div style="text-align: center; margin-top: 50px; color: #666;">
        <h3>Tidak ada data jadwal untuk ditampilkan</h3>
        <p>Filter: {{ $filterLabel ?? 'Semua Data' }}</p>
    </div>
    @endif
    
    <div class="footer">
        <p>Dokumen ini digenerate secara otomatis oleh Sistem Informasi Manajemen Jadwal & Kegiatan (SIMJK) SPPG</p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }} | Total: {{ $data->count() }} records</p>
    </div>
</body>
</html>