@extends('layouts.stok')

@section('title', 'Produk - Inventaris Aset')

@section('content')

    <div class="action-bar">
        <div class="action-bar-left">
            <a href="{{ route('stok.produk.baru') }}" class="btn-primary">
                <i class="fa-solid fa-plus"></i> Baru
            </a>
            <h2 class="page-title-simple" style="display: flex; align-items: center; gap: 0.5rem;">
                Produk
                <a href="#" class="icon-btn" style="font-size: 1.5rem; color: #555;"><i class="fa-solid fa-cog"></i></a>
            </h2>
        </div>
        <div class="action-bar-middle">
            <div class="search-bar-with-filter">
                <i class="fa-solid fa-search"></i>
                <input type="text" placeholder="Cari Produk...">
            </div>
        </div>
        <div class="action-bar-right">
            <div class="pagination">
                <span>1-{{ $produk->count() }} / {{ $produk->count() }}</span>
                <button class="pagination-btn" disabled><i class="fa-solid fa-chevron-left"></i></button>
                <button class="pagination-btn" disabled><i class="fa-solid fa-chevron-right"></i></button>
            </div>
            <div class="view-controls">
                <button id="list-view-btn" class="view-btn active" aria-label="List View"><i class="fa-solid fa-list"></i></button>
                <button id="kanban-view-btn" class="view-btn" aria-label="Kanban View"><i class="fa-solid fa-grip"></i></button>
            </div>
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
                    <th>Nama Produk</th>
                    <th>Kode Aset</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produk as $pdk)
                <tr>
                    <td><strong>{{ $pdk->nama_produk }}</strong></td>
                    <td>{{ $pdk->kode_aset }}</td>
                    <td>{{ $pdk->kategori }}</td>
                    <td>{{ $pdk->lokasi }}</td>
                    <td>
                        <a href="{{ route('stok.produk.edit', $pdk->id) }}" class="btn-edit">
                            <i class="fa-solid fa-pencil"></i>
                        </a>
                        <form action="{{ route('stok.produk.destroy', $pdk->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" 
                                    onclick="return confirm('Anda yakin ingin menghapus {{ $pdk->nama_produk }}?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 2rem;">Belum ada data produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="kanban-view" class="kanban-container">
        <div class="kanban-grid" style="text-align: center; padding: 2rem; color: #777;">
            Tampilan Kanban untuk Produk akan muncul di sini.
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const listBtn = document.getElementById('list-view-btn');
        const kanbanBtn = document.getElementById('kanban-view-btn');
        const tableView = document.getElementById('table-view');
        const kanbanView = document.getElementById('kanban-view');
        if (listBtn && kanbanBtn && tableView && kanbanView) {
            listBtn.addEventListener('click', function() {
                tableView.style.display = 'block'; kanbanView.style.display = 'none';
                listBtn.classList.add('active'); kanbanBtn.classList.remove('active');
            });
            kanbanBtn.addEventListener('click', function() {
                tableView.style.display = 'none'; kanbanView.style.display = 'block';
                listBtn.classList.remove('active'); kanbanBtn.classList.add('active');
            });
        }
    </script>
@endpush