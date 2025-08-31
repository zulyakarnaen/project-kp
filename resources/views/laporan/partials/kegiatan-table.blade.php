@if($data && $data->count() > 0)
<table class="modern-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Kegiatan</th>
            <th>Waktu</th>
            <th>Tempat</th>
            <th>Penanggung Jawab</th>
            <th>Partisipan</th>
            <th>Deskripsi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $index => $item)
        <tr>
            <td data-label="No"><div class="table-number">{{ $data->firstItem() + $index }}</div></td>
            <td data-label="Tanggal">
                <div class="date-info">
                    <div class="date-day">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</div>
                    <div class="date-text">{{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->dayName }}</div>
                </div>
            </td>
            <td data-label="Nama Kegiatan"><span class="activity-badge">{{ $item->nama_kegiatan ?? 'N/A' }}</span></td>
            <td data-label="Waktu">
                <div class="time-info">
                    @if(isset($item->waktu_mulai) && isset($item->waktu_selesai))
                        <span class="time-start">{{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }}</span>
                        <span class="time-separator">-</span>
                        <span class="time-end">{{ \Carbon\Carbon::parse($item->waktu_selesai)->format('H:i') }}</span>
                    @elseif(isset($item->waktu_mulai))
                        <span class="time-badge">{{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }}</span>
                    @else
                        <span class="time-badge">N/A</span>
                    @endif
                </div>
            </td>
            <td data-label="Tempat">
                <div class="tempat-info">
                    <i class="fas fa-map-marker-alt me-1"></i>
                    <span class="tempat-text">{{ $item->tempat ?? 'N/A' }}</span>
                </div>
            </td>
            <td data-label="Penanggung Jawab"><span class="activity-badge">{{ $item->penanggung_jawab ?? 'N/A' }}</span></td>
            <td data-label="Partisipan">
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
                <span class="partisipan-badge">
                    <i class="fas fa-users me-1"></i>{{ $displayCount }} orang
                </span>
                @if(count($partisipanArray) > 0)
                    <div class="partisipan-dropdown" onclick="toggleParticipants({{ $item->id }})">
                        <small class="text-muted participant-toggle">
                            <i class="fas fa-eye me-1"></i>Lihat Detail
                        </small>
                        <div class="participants-list" id="participants-{{ $item->id }}" style="display:none">
                            <div class="participants-content">
                                <h6><i class="fas fa-users me-1"></i>Daftar Partisipan:</h6>
                                <ul class="participant-names">
                                    @foreach($partisipanArray as $partisipan)
                                        <li>{{ trim($partisipan) }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
            </td>
            <td data-label="Deskripsi">
                <div class="description-text">
                    @php
                        $description = $item->keterangan ?? 'Tidak ada deskripsi';
                        $isLong = strlen($description) > 100;
                    @endphp
                    
                    @if($isLong)
                        <div class="description-short" id="desc-short-{{ $item->id }}">
                            {{ Str::limit($description, 100) }}
                            <button type="button" class="btn-expand-desc" onclick="expandDescription({{ $item->id }})">
                                <i class="fas fa-chevron-down me-1"></i>Selengkapnya
                            </button>
                        </div>
                        <div class="description-full" id="desc-full-{{ $item->id }}" style="display:none">
                            {{ $description }}
                            <button type="button" class="btn-collapse-desc" onclick="collapseDescription({{ $item->id }})">
                                <i class="fas fa-chevron-up me-1"></i>Sembunyikan
                            </button>
                        </div>
                    @else
                        {{ $description }}
                    @endif
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<style>
/* Additional styles for kegiatan table */
.partisipan-dropdown {
    margin-top: 0.5rem;
    cursor: pointer;
}

.participant-toggle {
    color: #4285f4;
    font-weight: 600;
    transition: all 0.3s ease;
}

.participant-toggle:hover {
    color: #7c3aed;
}

.participants-list {
    margin-top: 0.8rem;
    padding: 1rem;
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.participants-content h6 {
    color: #1e293b;
    font-weight: 700;
    margin-bottom: 0.8rem;
    font-size: 0.9rem;
}

.participant-names {
    list-style: none;
    padding: 0;
    margin: 0;
}

.participant-names li {
    padding: 0.3rem 0;
    color: #475569;
    font-weight: 500;
    border-bottom: 1px solid rgba(226, 232, 240, 0.5);
}

.participant-names li:last-child {
    border-bottom: none;
}

.description-text {
    color: #64748b;
    line-height: 1.5;
    max-width: 300px;
}

.btn-expand-desc,
.btn-collapse-desc {
    background: none;
    border: none;
    color: #4285f4;
    font-weight: 600;
    font-size: 0.8rem;
    cursor: pointer;
    margin-top: 0.5rem;
    transition: all 0.3s ease;
}

.btn-expand-desc:hover,
.btn-collapse-desc:hover {
    color: #7c3aed;
}

.description-full {
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
</style>

<script>
function toggleParticipants(itemId) {
    const participantsList = document.getElementById('participants-' + itemId);
    const isVisible = participantsList.style.display !== 'none';
    
    // Hide all other participant lists
    document.querySelectorAll('.participants-list').forEach(el => {
        if (el.id !== 'participants-' + itemId) {
            el.style.display = 'none';
        }
    });
    
    participantsList.style.display = isVisible ? 'none' : 'block';
}

function expandDescription(itemId) {
    const shortDesc = document.getElementById('desc-short-' + itemId);
    const fullDesc = document.getElementById('desc-full-' + itemId);
    
    shortDesc.style.display = 'none';
    fullDesc.style.display = 'block';
}

function collapseDescription(itemId) {
    const shortDesc = document.getElementById('desc-short-' + itemId);
    const fullDesc = document.getElementById('desc-full-' + itemId);
    
    fullDesc.style.display = 'none';
    shortDesc.style.display = 'block';
}
</script>
@else
<div class="empty-state">
    <i class="fas fa-tasks"></i>
    <h4>Belum Ada Data Kegiatan</h4>
    <p>Tidak ada data kegiatan yang tersedia untuk ditampilkan 
        @if($filter !== 'all')
            dengan filter <strong>{{ ucfirst($filter) }}</strong>
        @endif
    </p>
    <div class="empty-actions">
        @if($filter !== 'all')
            <a href="{{ route('laporan.index', ['report_type' => 'kegiatan', 'filter' => 'all']) }}" class="btn-empty-action">
                <div class="btn-shine"></div>
                <i class="fas fa-list me-1"></i>Lihat Semua Data
            </a>
        @endif
        <a href="{{ route('laporan.index', ['report_type' => 'kegiatan']) }}" class="btn-empty-action">
            <div class="btn-shine"></div>
            <i class="fas fa-refresh me-1"></i>Reset Filter
        </a>
    </div>
</div>
@endif