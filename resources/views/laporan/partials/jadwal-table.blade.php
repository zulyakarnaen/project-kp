@if($data && $data->count() > 0)
<table class="modern-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Nama</th>
            <th>Kegiatan</th>
            <th>Divisi</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $index => $item)
        <tr>
            <td data-label="No"><div class="table-number">{{ $data->firstItem() + $index }}</div></td>
            <td data-label="Tanggal">
                <div class="date-info">
                    <div class="date-day">{{ \Carbon\Carbon::parse($item->hari_tanggal)->format('d/m/Y') }}</div>
                    <div class="date-text">{{ \Carbon\Carbon::parse($item->hari_tanggal)->locale('id')->dayName }}</div>
                </div>
            </td>
            <td data-label="Waktu">
                <div class="time-info">
                    @php
                        // Ambil waktu mentah dari database tanpa parsing Carbon
                        $waktu = $item->waktu ?? '';
                    @endphp
                    
                    @if(!empty($waktu))
                        @if(strpos($waktu, '-') !== false)
                            @php
                                // Split waktu range: "08:00-10:00"
                                $waktuArray = explode('-', $waktu);
                                $jamMulai = trim($waktuArray[0]);
                                $jamSelesai = isset($waktuArray[1]) ? trim($waktuArray[1]) : '';
                            @endphp
                            <span class="time-start">{{ $jamMulai }}</span>
                            @if(!empty($jamSelesai))
                                <span class="time-separator">-</span>
                                <span class="time-end">{{ $jamSelesai }}</span>
                            @endif
                        @else
                            <span class="time-badge">{{ $waktu }}</span>
                        @endif
                    @else
                        <span class="time-badge">N/A</span>
                    @endif
                </div>
            </td>
            <td data-label="Nama"><span class="activity-badge">{{ $item->nama_petugas ?? 'N/A' }}</span></td>
            <td data-label="Kegiatan"><span class="activity-badge">{{ $item->kegiatan_harian ?? 'N/A' }}</span></td>
            <td data-label="Divisi"><span class="division-badge">{{ $item->divisi ?? 'N/A' }}</span></td>
            <td data-label="Status">
                @php
                    try {
                        $tanggalJadwal = \Carbon\Carbon::parse($item->hari_tanggal);
                        $sekarang = \Carbon\Carbon::now();
                        
                        // Determine status based on date and time
                        if ($tanggalJadwal->lt($sekarang->startOfDay())) {
                            $status = 'Selesai';
                            $statusClass = 'status-selesai';
                        } elseif ($tanggalJadwal->isSameDay($sekarang)) {
                            // Check if within time range for today
                            $waktuString = $item->waktu ?? '';
                            if (strpos($waktuString, '-') !== false) {
                                $waktuArray = explode('-', $waktuString);
                                $jamSelesai = trim($waktuArray[1] ?? '');
                                if (!empty($jamSelesai)) {
                                    try {
                                        $jamSelesaiArray = explode(':', $jamSelesai);
                                        $datetimeSelesai = $tanggalJadwal->copy()->setTime(
                                            (int)($jamSelesaiArray[0] ?? 0), 
                                            (int)($jamSelesaiArray[1] ?? 0)
                                        );
                                        
                                        if ($datetimeSelesai->lt($sekarang)) {
                                            $status = 'Selesai';
                                            $statusClass = 'status-selesai';
                                        } else {
                                            $status = 'Berlangsung';
                                            $statusClass = 'status-berlangsung';
                                        }
                                    } catch (Exception $e) {
                                        $status = 'Hari Ini';
                                        $statusClass = 'status-berlangsung';
                                    }
                                } else {
                                    $status = 'Hari Ini';
                                    $statusClass = 'status-berlangsung';
                                }
                            } else {
                                $status = 'Hari Ini';
                                $statusClass = 'status-berlangsung';
                            }
                        } else {
                            $status = 'Upcoming';
                            $statusClass = 'status-upcoming';
                        }
                    } catch (Exception $e) {
                        $status = 'N/A';
                        $statusClass = 'status-upcoming';
                    }
                @endphp
                <span class="status-badge {{ $statusClass }}">{{ $status }}</span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<div class="empty-state">
    <i class="fas fa-calendar-alt"></i>
    <h4>Belum Ada Data Jadwal</h4>
    <p>Tidak ada data jadwal yang tersedia untuk ditampilkan 
        @if($filter !== 'all')
            dengan filter <strong>{{ ucfirst($filter) }}</strong>
        @endif
    </p>
    <div class="empty-actions">
        @if($filter !== 'all')
            <a href="{{ route('laporan.index', ['report_type' => 'jadwal', 'filter' => 'all']) }}" class="btn-empty-action">
                <div class="btn-shine"></div>
                <i class="fas fa-list me-1"></i>Lihat Semua Data
            </a>
        @endif
        <a href="{{ route('laporan.index', ['report_type' => 'jadwal']) }}" class="btn-empty-action">
            <div class="btn-shine"></div>
            <i class="fas fa-refresh me-1"></i>Reset Filter
        </a>
    </div>
</div>
@endif