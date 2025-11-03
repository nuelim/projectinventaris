@extends('layouts.stok')

{{-- Judul halaman dinamis: 'Edit: ...' atau 'Penerimaan Baru' --}}
@section('title', isset($penerimaan) ? 'Edit: ' . $penerimaan->referensi : 'Penerimaan Baru')

@section('content')

    {{-- Kontainer utama untuk form --}}
    <div class="form-container">

        {{-- 1. Form action dan method diatur secara dinamis --}}
        <form method="POST" 
              action="{{ isset($penerimaan) ? route('stok.penerimaan.update', $penerimaan->id) : route('stok.penerimaan.store') }}">
            @csrf
            
            {{-- 2. Tambahkan @method('PUT') jika ini adalah mode Edit --}}
            @if(isset($penerimaan))
                @method('PUT')
            @endif

            <div class="form-action-bar">
                <div class="action-bar-left">
                    
                    @if(isset($penerimaan) && $penerimaan->status == 'Selesai')
                        @else
                        <button type="submit" class="btn-primary">
                            {{ isset($penerimaan) ? 'Simpan Perubahan' : 'Simpan sebagai Draft' }}
                        </button>
                    @endif

                    @if(isset($penerimaan) && $penerimaan->status == 'Selesai')
                        <span class="btn-primary" style="background-color: #999; cursor: not-allowed;">
                            <i class="fa-solid fa-lock"></i> Tervalidasi
                        </span>
                    @else
                        <button type="submit" name="validate" value="1" class="btn-primary" 
                                style="background-color: #10b981;" {{-- Warna hijau --}}
                                onclick="return confirm('Anda yakin ingin memvalidasi dokumen ini? Stok akan diperbarui.')">
                            <i class="fa-solid fa-check"></i> Validasi
                        </button>
                    @endif

                    <a href="{{ route('stok.penerimaan') }}" class="btn-secondary">Batal</a>
                </div>

                <div class="status-pipeline">
                    <div class="pipeline-step {{ (isset($penerimaan) && $penerimaan->status == 'Draft') || !isset($penerimaan) ? 'active' : '' }}">Draft</div>
                    <div class="pipeline-step {{ (isset($penerimaan) && $penerimaan->status == 'Selesai') ? 'active' : '' }}">Selesai</div>
                </div>
            </div>

            {{-- 4. Semua input diisi dengan data (jika ada) menggunakan helper old() --}}
            <div class="form-header-grid">
                
                <div class="form-field" style="grid-column: 1 / 3;">
                    <label>Referensi</label>
                    <input type="text" name="referensi" class="form-input" placeholder="mis. WH/IN/00001" required
                           value="{{ old('referensi', $penerimaan->referensi ?? '') }}">
                </div>

                <div class="form-field">
                    <label>Terima Dari</label>
                    <input type="text" name="kontak" class="form-input" required
                           value="{{ old('kontak', $penerimaan->kontak ?? '') }}">
                </div>
                <div class="form-field">
                    <label>Tipe Operasi</label>
                    {{-- Default 'Penerimaan' jika data baru --}}
                    <input type="text" name="tipe_operasi" class="form-input" required
                           value="{{ old('tipe_operasi', $penerimaan->tipe_operasi ?? 'Penerimaan') }}">
                </div>
                <div class="form-field">
                    <label>Tanggal Terjadwal</label>
                    {{-- Format tanggal Y-m-d untuk input type="date" --}}
                    <input type="date" name="tanggal_terjadwal" class="form-input" required
                           value="{{ old('tanggal_terjadwal', isset($penerimaan) ? \Carbon\Carbon::parse($penerimaan->tanggal_terjadwal)->format('Y-m-d') : '') }}">
                </div>
                <div class="form-field">
                    <label>Dokumen Sumber</label>
                    <input type="text" name="dokumen_sumber" class="form-input" placeholder="mis. PO0032"
                           value="{{ old('dokumen_sumber', $penerimaan->dokumen_sumber ?? '') }}">
                </div>
            </div>

            {{-- Navigasi Tab dari Kode 1 --}}
            <nav class="form-tabs">
                <div id="tab-operasi" class="tab-item active" data-tab="content-operasi">Operasi</div>
                <div id="tab-info" class="tab-item" data-tab="content-info">Informasi Tambahan</div>
                <div id="tab-catatan" class="tab-item" data-tab="content-catatan">Catatan</div>
            </nav>

            {{-- Konten Tab Operasi --}}
            <div id="content-operasi" class="tab-content active">
                <div class="component-table-container">
                <table class="component-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Demand</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="penerimaan-lini-tbody">
                        {{-- Jika mode Edit, isi baris yang ada --}}
                        @if(isset($penerimaan))
                            @foreach($penerimaan->linis as $lini)
                            <tr>
                                <td>
                                    <select name="produk_id[]" class="form-input" style="width: 100%;" required>
                                        <option value="">Pilih Produk...</option>
                                        @foreach($produk_list as $produk_opsi)
                                            @php
                                                $kode = $produk_opsi->kode_aset ? '['.$produk_opsi->kode_aset.'] ' : '';
                                            @endphp
                                            <option value="{{ $produk_opsi->id }}" 
                                                    {{ $produk_opsi->id == $lini->produk_id ? 'selected' : '' }}>
                                                {{ $kode }}{{ $produk_opsi->nama_produk }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="kuantitas_demand[]" class="form-input" 
                                           value="{{ $lini->kuantitas_demand }}" step="any" min="0.01" required>
                                </td>
                                <td>
                                    <input type="number" name="kuantitas_selesai[]" class="form-input" 
                                           value="{{ $lini->kuantitas_selesai }}" step="any" min="0" required>
                                </td>
                                <td>
                                    <button type="button" class="btn-delete hapus-baris-btn">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        @endif

                        {{-- Jika mode Create, atau jika tidak ada lini, tampilkan baris kosong --}}
                        @if(!isset($penerimaan) || $penerimaan->linis->isEmpty())
                        <tr class="empty-components-row">
                            <td colspan="3">Belum ada produk yang ditambahkan.</td>
                        </tr>
                        @endif
                    </tbody>
                    <tfoot>
                        <tr class="component-table-actions">
                            <td colspan="4">
                                <a href="#" id="tambah-lini-btn"><i class="fa-solid fa-plus"></i> Tambahkan baris</a>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
                
                <div class="other-info-box">
                    <div class="title">Informasi Lainnya</div>
                    <div class="content">
                        <i class="fa-solid fa-user-circle"></i>
                        <div>
                            <strong>Penanggung Jawab:</strong>
                            {{-- 5. Logika dinamis untuk Penanggung Jawab --}}
                            @php
                                // Ambil dari $penerimaan (edit) atau $penanggungJawab (create), default 'Admin'
                                $pj = $penerimaan->penanggung_jawab ?? ($penanggungJawab ?? 'Admin');
                            @endphp
                            <span>{{ $pj }}</span>
                            <input type="hidden" name="penanggung_jawab" value="{{ $pj }}">
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Konten Tab Info Tambahan --}}
            <div id="content-info" class="tab-content">...</div>

            {{-- Konten Tab Catatan --}}
            <div id="content-catatan" class="tab-content">
                {{-- 6. Textarea juga diisi dengan data lama --}}
                <textarea name="catatan" class="notes-textarea" placeholder="Tulis catatan internal Anda di sini...">{{ old('catatan', $penerimaan->catatan ?? '') }}</textarea>
            </div>

        </form> 
    </div>

@endsection

@push('scripts')
    <script>
        // 1. Kirim data produk dari PHP (Controller) ke JavaScript
        const allProducts = @json($produk_list ?? []);

        document.addEventListener('DOMContentLoaded', function() {
            
            // === LOGIKA TAB (dari Kode 2) ===
            // Dapatkan semua tombol tab
            const tabs = document.querySelectorAll('.tab-item');
            // Dapatkan semua area konten tab
            const tabContents = document.querySelectorAll('.tab-content');

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    // Ambil target konten dari atribut 'data-tab'
                    const targetContentId = tab.getAttribute('data-tab');
                    const targetContent = document.getElementById(targetContentId);

                    // 1. Non-aktifkan semua tab dan konten
                    tabs.forEach(t => t.classList.remove('active'));
                    tabContents.forEach(c => c.classList.remove('active'));

                    // 2. Aktifkan tab yang diklik dan konten targetnya
                    tab.classList.add('active');
                    targetContent.classList.add('active');
                });
            });


            // === LOGIKA TAMBAH BARIS PENERIMAAN (dari Kode 1) ===
            
            const tambahLiniBtn = document.getElementById('tambah-lini-btn');
            const liniTbody = document.getElementById('penerimaan-lini-tbody');

            // 2. Buat opsi dropdown <select> sekali saja
            let productOptionsHTML = '<option value="">Pilih Produk...</option>';
            allProducts.forEach(product => {
                let kode = product.kode_aset ? `[${product.kode_aset}] ` : '';
                productOptionsHTML += `<option value="${product.id}">${kode}${product.nama_produk}</option>`;
            });


            // 3. Saat tombol "Tambahkan baris" diklik
            tambahLiniBtn.addEventListener('click', function(e) {
                e.preventDefault();

                // Hapus baris "kosong" jika ada
                const emptyRow = liniTbody.querySelector('.empty-components-row');
                if (emptyRow) {
                    emptyRow.remove();
                }

                // Buat <tr> baru
                const newRow = document.createElement('tr');
                
                // Isi <tr> dengan input
                newRow.innerHTML = `
                    <td>
                        <select name="produk_id[]" class="form-input" style="width: 100%;" required>
                            ${productOptionsHTML}
                        </select>
                    </td>
                    <td>
                        <input type="number" name="kuantitas_demand[]" class="form-input" value="1.00" step="any" min="0.01" required>
                    </td>
                    <td>
                        <button type="button" class="btn-delete hapus-baris-btn">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                `;

                // Tambahkan baris baru ke <tbody>
                liniTbody.appendChild(newRow);
            });

            // 4. Logika untuk menghapus baris (Event Delegation)
            liniTbody.addEventListener('click', function(e) {
                if (e.target.closest('.hapus-baris-btn')) {
                    e.preventDefault();
                    
                    const row = e.target.closest('tr');
                    row.remove();

                    // Jika tidak ada baris tersisa, tampilkan pesan "kosong"
                    if (liniTbody.children.length === 0) {
                        liniTbody.innerHTML = `
                            <tr class="empty-components-row">
                                <td colspan="3">Belum ada produk yang ditambahkan.</td>
                            </tr>
                        `;
                    }
                }
            });

        });
    </script>
@endpush