@extends('layouts.stok')

@section('title', 'BOM: ' . $produk->nama_produk)

@section('content')

    <div class="action-bar">
        <div class="action-bar-left">
            <a href="{{ route('stok.produk.bom.baru', $produk->id) }}" class="btn-primary">
                <i class="fa-solid fa-plus"></i> Baru
            </a>
        </div>

        <div class="action-bar-middle">
            <div class="breadcrumbs" style="font-size: 1.1rem; font-weight: 600; color: #555;">
                {{-- Tautan kembali ke halaman edit produk --}}
                <a href="{{ route('stok.produk.edit', $produk->id) }}" 
                   style="color: #6a1b9a; text-decoration: none; font-weight: 700;">
                    [{{ $produk->kode_aset ?? $produk->id }}] {{ $produk->nama_produk }}
                </a>
                <span style="margin: 0 0.5rem;">/</span>
                <span>BOM</span>
            </div>
            <h2 class="page-title-simple" style="margin-top: 0.25rem;">
                Daftar Kebutuhan Material (BOM)
            </h2>
        </div>

        <div class="action-bar-right">
            <div class="search-bar-with-filter">
                <i class="fa-solid fa-search"></i>
                <input type="text" placeholder="Cari BOM...">
            </div>
            <div class="pagination" style="margin-left: 1rem;">
                <span>1-{{ $boms->count() }} / {{ $boms->count() }}</span>
                <button class="pagination-btn" {{ $boms->count() <= 1 ? 'disabled' : '' }}><i class="fa-solid fa-chevron-left"></i></button>
                <button class="pagination-btn" {{ $boms->count() <= 1 ? 'disabled' : '' }}><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
    </div>

    <div id="table-view" class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Referensi</th>
                    <th>Jenis BoM</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($boms as $bom)
                <tr>
                    <td>
                        {{-- $bom->produk ada karena relasi yang kita buat --}}
                        <strong>[{{ $bom->produk->kode_aset ?? $bom->produk->id }}] {{ $bom->produk->nama_produk }}</strong>
                    </td>
                    <td>{{ $bom->referensi }}</td>
                    <td>{{ $bom->jenis_bom }}</td>
                    <td>
                        {{-- Kita siapkan rute untuk Edit & Hapus --}}
                        {{-- <a href="{{ route('stok.produk.bom.edit', [$produk->id, $bom->id]) }}" class="btn-edit"><i class="fa-solid fa-pencil"></i></a> --}}
                        <a href="{{ route('stok.produk.bom.edit', [$produk->id, $bom->id]) }}" class="btn-edit"><i class="fa-solid fa-pencil"></i></a>
                        
                        {{-- <form action="{{ route('stok.produk.bom.destroy', [$produk->id, $bom->id]) }}" method="POST" style="display:inline;"> --}}
                        <form action="{{ route('stok.produk.bom.destroy', [$produk->id, $bom->id]) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" 
                                    onclick="return confirm('Anda yakin ingin menghapus BOM ini?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 2rem;">
                            Belum ada BOM untuk produk ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection