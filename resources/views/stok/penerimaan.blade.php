@extends('layouts.stok')

@section('title', 'Penerimaan - Inventaris Aset')

@section('content')

    <div class="action-bar">
        <div class="action-bar-left">
            <a href="{{ route('stok.penerimaan.baru') }}" class="btn-primary">
                <i class="fa-solid fa-plus"></i> Baru
            </a>
            <h2 class="page-title-simple">Penerimaan</h2>
            
            <div class="search-bar-with-filter">
                <i class="fa-solid fa-search"></i>
                <input type="text" placeholder="Cari...">
            </div>
        </div>

        <div class="action-bar-right">
            <div class="pagination">
                <span>1-{{ $penerimaans->count() }} / {{ $penerimaans->count() }}</span>
                <button class="pagination-btn" disabled><i class="fa-solid fa-chevron-left"></i></button>
                <button class="pagination-btn"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
            
            <div class="view-controls">
                <button id="list-view-btn" class="view-btn active" aria-label="List View">
                    <i class="fa-solid fa-list"></i>
                </button>
                <button id="kanban-view-btn" class="view-btn" aria-label="Kanban View">
                    <i class="fa-solid fa-grip"></i>
                </button>
            </div>
            
            <i class="fa-solid fa-calendar-days icon-btn"></i>
            <i class="fa-solid fa-clock-rotate-left icon-btn"></i>
        </div>
    </div>

    @if (session('success'))
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500;">
            {{ session('success') }}
        </div>
    @endif

    <div id="table-view" class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Referensi</th>
                    <th>Kontak</th>
                    <th>Tanggal Terjadwal</th>
                    <th>Dokumen Sumber</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penerimaans as $penerimaan)
                    <tr>
                        <td>{{ $penerimaan->referensi }}</td>
                        <td>{{ $penerimaan->kontak }}</td>
                        <td>{{ \Carbon\Carbon::parse($penerimaan->tanggal_terjadwal)->diffForHumans() }}</td>
                        <td>{{ $penerimaan->dokumen_sumber }}</td>
                        <td>
                            @php
                                $statusClass = 'status-draft'; // default
                                if ($penerimaan->status === 'Selesai') $statusClass = 'status-selesai';
                                if ($penerimaan->status === 'Siap') $statusClass = 'status-siap';
                                if ($penerimaan->status === 'Dibatalkan') $statusClass = 'status-dibatalkan';
                            @endphp
                            <span class="status-label {{ $statusClass }}">{{ $penerimaan->status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('stok.penerimaan.edit', $penerimaan->id) }}" class="btn-edit">
                                <i class="fa-solid fa-pencil"></i>
                            </a>
                            
                            <form action="{{ route('stok.penerimaan.destroy', $penerimaan->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" 
                                        onclick="return confirm('Anda yakin ingin menghapus {{ $penerimaan->referensi }}?')">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 2rem;">Belum ada data penerimaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="kanban-view" class="kanban-container">
        <div class="kanban-grid">
            
            @foreach ($penerimaans as $penerimaan)
                <div class="kanban-card">
                    <div class="kanban-actions">
                        <a href="{{ route('stok.penerimaan.edit', $penerimaan->id) }}" class="btn-edit">
                            <i class="fa-solid fa-pencil"></i> Edit
                        </a>
                        <form action="{{ route('stok.penerimaan.destroy', $penerimaan->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete"
                                    onclick="return confirm('Anda yakin ingin menghapus {{ $penerimaan->referensi }}?')">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                    @php
                        $statusClass = 'status-draft';
                        if ($penerimaan->status === 'Selesai') $statusClass = 'status-selesai';
                        if ($penerimaan->status === 'Siap') $statusClass = 'status-siap';
                        if ($penerimaan->status === 'Dibatalkan') $statusClass = 'status-dibatalkan';
                    @endphp
                    <span class="kanban-status {{ $statusClass }}">{{ $penerimaan->status }}</span>
                    <h4>{{ $penerimaan->referensi }}</h4>
                    <p class="kontak">{{ $penerimaan->kontak }}</p>
                    <p class="tanggal">{{ \Carbon\Carbon::parse($penerimaan->tanggal_terjadwal)->format('d M Y') }}</p>
                </div>
            @endforeach

        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Dapatkan elemen-elemen
        const listBtn = document.getElementById('list-view-btn');
        const kanbanBtn = document.getElementById('kanban-view-btn');
        const tableView = document.getElementById('table-view');
        const kanbanView = document.getElementById('kanban-view');

        // Pastikan semua elemen ada
        if (listBtn && kanbanBtn && tableView && kanbanView) {
            
            // Saat tombol List di-klik
            listBtn.addEventListener('click', function() {
                // Tampilkan tabel, sembunyikan kanban
                tableView.style.display = 'block';
                kanbanView.style.display = 'none';
                
                // Atur tombol aktif
                listBtn.classList.add('active');
                kanbanBtn.classList.remove('active');
            });

            // Saat tombol Kanban di-klik
            kanbanBtn.addEventListener('click', function() {
                // Sembunyikan tabel, tampilkan kanban
                tableView.style.display = 'none';
                kanbanView.style.display = 'block';

                // Atur tombol aktif
                listBtn.classList.remove('active');
                kanbanBtn.classList.add('active');
            });
        }
    </script>
@endpush