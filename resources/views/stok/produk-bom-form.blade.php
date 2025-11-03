@extends('layouts.stok')

@section('title', isset($bom) ? 'Edit BOM: ' . $produk->nama_produk : 'BOM Baru: ' . $produk->nama_produk)

@section('content')

    <div class="action-bar">
        <div class="action-bar-left">
            <div>
                <div class="breadcrumbs" style="font-size: 1.1rem; font-weight: 600; color: #555;">
                    <a href="{{ route('stok.produk.index') }}" 
                       style="color: #6a1b9a; text-decoration: none;">Produk</a>
                    <span style="margin: 0 0.5rem;">/</span>
                    <a href="{{ route('stok.produk.edit', $produk->id) }}" 
                       style="color: #6a1b9a; text-decoration: none; font-weight: 700;">
                        [{{ $produk->kode_aset ?? $produk->id }}] {{ $produk->nama_produk }}
                    </a>
                    <span style="margin: 0 0.5rem;">/</span>
                    <a href="{{ route('stok.produk.bom', $produk->id) }}" 
                       style="color: #6a1b9a; text-decoration: none;">BOM</a>
                    <span style="margin: 0 0.5rem;">/</span>
                    <span>{{ isset($bom) ? $bom->referensi : $defaultRef }}</span>
                </div>
            </div>
        </div>

        <div class="action-bar-right">
            <a href="#" class="btn-secondary">Gambaran Umum BoM</a>
        </div>
    </div>

    <div class="form-container" style="margin-top: 1.5rem;">
        
        <form method="POST" action="{{ isset($bom) ? route('stok.produk.bom.update', [$produk->id, $bom->id]) : route('stok.produk.bom.store', $produk->id) }}">
            @csrf
            @if(isset($bom))
                @method('PUT')
            @endif

            <div class="form-action-bar">
                <div class="action-bar-left">
                    <button type="submit" class="btn-primary">
                        {{ isset($bom) ? 'Simpan Perubahan' : 'Simpan' }}
                    </button>
                    <a href="{{ route('stok.produk.bom', $produk->id) }}" class="btn-secondary">Batal</a>
                </div>
            </div>

            <div class="form-header-grid">
                <div class="form-field" style="grid-column: 1 / 3;">
                    <label>Produk</label>
                    <span style="font-size: 1.1rem; font-weight: 700;">
                        [{{ $produk->kode_aset ?? $produk->id }}] {{ $produk->nama_produk }}
                    </span>
                    <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                </div>
                
                <div class="form-field">
                    <label for="kuantitas">Kuantitas</label>
                    <input type="number" step="any" min="0" id="kuantitas" name="kuantitas" class="form-input" 
                           value="{{ old('kuantitas', $bom->kuantitas ?? 1.00) }}">
                </div>

                <div class="form-field">
                    <label for="referensi">Referensi</label>
                    <input type="text" id="referensi" name="referensi" class="form-input" 
                           value="{{ old('referensi', $bom->referensi ?? $defaultRef) }}">
                </div>

                <div class="form-field" style="grid-column: 1 / 3;">
                    <label>Jenis BoM</label>
                    <div class="radio-group" style="margin-top: 0.5rem;">
                        <label>
                            <input type="radio" name="jenis_bom" value="Produksi produk ini" 
                                   {{ old('jenis_bom', $bom->jenis_bom ?? 'Produksi produk ini') == 'Produksi produk ini' ? 'checked' : '' }}> 
                            Produksi produk ini
                        </label>
                        <label>
                            <input type="radio" name="jenis_bom" value="Set"
                                   {{ old('jenis_bom', $bom->jenis_bom ?? '') == 'Set' ? 'checked' : '' }}> 
                            Set
                        </label>
                    </div>
                </div>
            </div>

            <nav class="form-tabs">
                <div id="tab-komponen" class="tab-item active" data-tab="content-komponen">Komponen</div>
                <div id="tab-lain" class="tab-item" data-tab="content-lain">Lain-lain</div>
            </nav>

            <div id="content-komponen" class="tab-content active">
                <div class="component-table-container">
                    <table class="component-table">
                        <thead>
                            <tr>
                                <th>Komponen</th>
                                <th>Kuantitas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="komponen-tbody">
                            {{-- 6. Pre-populate Komponen jika mode Edit --}}
                            @if(isset($bom))
                                @foreach($bom->komponens as $komponen)
                                <tr>
                                    <td>
                                        <select name="komponen_id[]" class="form-input" style="width: 100%;" required>
                                            <option value="">Pilih Komponen...</option>
                                            {{-- Loop semua produk --}}
                                            @foreach($komponen_list as $produk_opsi)
                                                @php
                                                    $kode = $produk_opsi->kode_aset ? '['.$produk_opsi->kode_aset.'] ' : '';
                                                @endphp
                                                <option value="{{ $produk_opsi->id }}" 
                                                        {{-- Pilih produk yang sesuai --}}
                                                        {{ $produk_opsi->id == $komponen->komponen_produk_id ? 'selected' : '' }}>
                                                    {{ $kode }}{{ $produk_opsi->nama_produk }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="komponen_kuantitas[]" class="form-input" 
                                               value="{{ $komponen->kuantitas }}" step="any" min="0.01" required>
                                    </td>
                                    <td>
                                        <button type="button" class="btn-delete hapus-baris-btn">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr class="empty-components-row">
                                    <td colspan="3">Belum ada komponen yang ditambahkan.</td>
                                </tr>
                            @endif
                        </tbody>
                        <tfoot>
                            <tr class="component-table-actions">
                                <td colspan="3">
                                    <a href="#" id="tambah-baris-btn"><i class="fa-solid fa-plus"></i> Tambahkan baris</a>
                                    <a href="#" id="katalog-btn"><i class="fa-solid fa-book-open"></i> Katalog</a>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div id="content-lain" class="tab-content">
                <p>Informasi tambahan atau konfigurasi lain akan muncul di sini...</p>
            </div>

        </form>
    </div>

@endsection

@push('scripts')
    <script>
        // Kirim data produk dari PHP (Controller) ke JavaScript
        // Ini harus berada di luar DOMContentLoaded agar nilainya ter-render oleh Blade
        const allProducts = @json($komponen_list);

        document.addEventListener('DOMContentLoaded', function() {
            
            // === LOGIKA DARI KODE 2 (TAB) ===
            const tabs = document.querySelectorAll('.tab-item');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const targetContentId = tab.getAttribute('data-tab');
                    const targetContent = document.getElementById(targetContentId);

                    tabs.forEach(t => t.classList.remove('active'));
                    tabContents.forEach(c => c.classList.remove('active'));

                    tab.classList.add('active');
                    if(targetContent) {
                        targetContent.classList.add('active');
                    }
                });
            });

            // === LOGIKA DARI KODE 1 (TAMBAH BARIS KOMPONEN) ===
            
            const tambahBarisBtn = document.getElementById('tambah-baris-btn');
            const komponenTbody = document.getElementById('komponen-tbody');

            // 5. Buat opsi dropdown <select> sekali saja (efisien)
            // Variabel 'allProducts' diambil dari atas (di luar listener ini)
            let productOptionsHTML = '<option value="">Pilih Komponen...</option>';
            allProducts.forEach(product => {
                let kode = product.kode_aset ? `[${product.kode_aset}] ` : '';
                productOptionsHTML += `<option value="${product.id}">${kode}${product.nama_produk}</option>`;
            });


            // 6. Saat tombol "Tambahkan baris" diklik
            tambahBarisBtn.addEventListener('click', function(e) {
                e.preventDefault();

                // Hapus baris "kosong" jika ada
                const emptyRow = komponenTbody.querySelector('.empty-components-row');
                if (emptyRow) {
                    emptyRow.remove();
                }

                // Buat <tr> baru
                const newRow = document.createElement('tr');
                
                // Isi <tr> dengan input.
                // PENTING: Gunakan name="...[]" agar Laravel membacanya sebagai array
                newRow.innerHTML = `
                    <td>
                        <select name="komponen_id[]" class="form-input" style="width: 100%;" required>
                            ${productOptionsHTML}
                        </select>
                    </td>
                    <td>
                        <input type="number" name="komponen_kuantitas[]" class="form-input" value="1.00" step="any" min="0.01" required>
                    </td>
                    <td>
                        <button type="button" class="btn-delete hapus-baris-btn">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                `;

                // Tambahkan baris baru ke <tbody>
                komponenTbody.appendChild(newRow);
            });

            // 7. Logika untuk menghapus baris (Event Delegation)
            komponenTbody.addEventListener('click', function(e) {
                // Cek apakah yang diklik adalah tombol hapus
                if (e.target.closest('.hapus-baris-btn')) {
                    e.preventDefault();
                    
                    // Ambil <tr> terdekat dan hapus
                    const row = e.target.closest('tr');
                    row.remove();

                    // Jika tbody jadi kosong, tampilkan lagi baris "kosong"
                    if (komponenTbody.children.length === 0) {
                        komponenTbody.innerHTML = `
                            <tr class="empty-components-row">
                                <td colspan="3">Belum ada komponen yang ditambahkan.</td>
                            </tr>
                        `;
                    }
                }
            });

        });
    </script>
@endpush