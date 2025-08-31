<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Menu Harian - SIMJK SPPG</title>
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
        
        .nutrition-info {
            font-size: 10px;
            line-height: 1.3;
        }
        
        .nutrition-summary {
            font-weight: bold;
            color: #333;
            margin-bottom: 3px;
        }
        
        .nutrition-details {
            color: #666;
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
        <h2>LAPORAN MENU HARIAN</h2>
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
                <th width="25%">Menu</th>
                <th width="35%">Informasi Gizi</th>
                <th width="20%">Sasaran</th>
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
                <td>{{ $item->menu ?? 'N/A' }}</td>
                <td class="nutrition-info">
                    @if($item->informasi_gizi && $item->informasi_gizi !== 'N/A')
                        @php
                            $gizi = $item->informasi_gizi;
                            
                            // Extract nutritional info
                            $kalori = 'N/A';
                            $protein = 'N/A';
                            $karbohidrat = 'N/A';
                            $lemak = 'N/A';
                            
                            // Extract calories
                            if (preg_match('/(\d+(?:\.\d+)?)\s*(?:kkal|kal)/i', $gizi, $matches)) {
                                $kalori = $matches[1] . ' kkal';
                            }
                            
                            // Extract protein
                            if (preg_match('/protein[:\s]+(\d+(?:\.\d+)?)\s*g/i', $gizi, $matches)) {
                                $protein = $matches[1] . 'g';
                            }
                            
                            // Extract carbs
                            if (preg_match('/karbo[hidrat]*[:\s]+(\d+(?:\.\d+)?)\s*g/i', $gizi, $matches)) {
                                $karbohidrat = $matches[1] . 'g';
                            }
                            
                            // Extract fat
                            if (preg_match('/lemak[:\s]+(\d+(?:\.\d+)?)\s*g/i', $gizi, $matches)) {
                                $lemak = $matches[1] . 'g';
                            }
                        @endphp
                        
                        <div class="nutrition-summary">
                            Kalori: {{ $kalori }}
                        </div>
                        <div class="nutrition-details">
                            Protein: {{ $protein }}<br>
                            Karbohidrat: {{ $karbohidrat }}<br>
                            Lemak: {{ $lemak }}
                        </div>
                        
                        @if(strlen($gizi) > 100)
                            <hr style="margin: 5px 0; border: 0.5px solid #ddd;">
                            <div style="font-size: 9px; color: #888;">
                                Detail: {{ $gizi }}
                            </div>
                        @endif
                    @else
                        <span style="color: #999;">Data tidak tersedia</span>
                    @endif
                </td>
                <td class="text-center">
                    {{ $item->sasaran ?? 'N/A' }}
                    @if($item->jumlah_porsi)
                        <br><small>({{ $item->jumlah_porsi }} porsi)</small>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div style="text-align: center; margin-top: 50px; color: #666;">
        <h3>Tidak ada data menu harian untuk ditampilkan</h3>
        <p>Filter: {{ $filterLabel ?? 'Semua Data' }}</p>
    </div>
    @endif
    
    <div class="footer">
        <p>Dokumen ini digenerate secara otomatis oleh Sistem Informasi Manajemen Jadwal & Kegiatan (SIMJK) SPPG</p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }} | Total: {{ $data->count() }} records</p>
    </div>
</body>
</html>