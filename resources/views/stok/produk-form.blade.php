@extends('layouts.stok')

@section('title', isset($produk) ? 'Edit: ' . $produk->nama_produk : 'Produk Baru')

@section('content')

<div class="form-container">
    
    <form method="POST" 
          action="{{ isset($produk) ? route('stok.produk.update', $produk->id) : route('stok.produk.store') }}"
          enctype="multipart/form-data"> {{-- <-- TAMBAHKAN INI --}}
        @csrf
        @if(isset($produk))
            @method('PUT')
        @endif

        <div class="form-action-bar">
            <div class="action-bar-left">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-save"></i> 
                    {{ isset($produk) ? 'Simpan Perubahan' : 'Simpan' }}
                </button>
                <a href="{{ route('stok.produk.index') }}" class="btn-secondary">Batal</a>
                <a href="#" class="btn-secondary"><i class="fa-solid fa-cog"></i></a>
            </div>
        </div>

        <div style="padding: 0 1.5rem; border-bottom: 2px solid #e0e0e0; margin-top: -2px; background: #fff;">
            <nav class="sub-nav-menu" style="margin-left: 0;">
        @if(isset($produk))
        {{-- Tautan ini hanya berfungsi jika produk sudah ada (mode Edit) --}}
        <a href="#" class="sub-nav-link">On Hand</a>
        <a href="{{ route('stok.produk.bom', $produk->id) }}" class="sub-nav-link">
            Daftar Kebutuhan Material (BOM)
        </a>
        <a href="#" class="sub-nav-link">Dokumen</a>
        <a href="#" class="sub-nav-link">Aturan Order Ulang</a>
        @else
        {{-- Tautan dinonaktifkan saat membuat produk baru --}}
        <span class="sub-nav-link" style="color: #999; cursor: not-allowed;" title="Simpan produk terlebih dahulu">On Hand</span>
        <span class="sub-nav-link" style="color: #999; cursor: not-allowed;" title="Simpan produk terlebih dahulu">Daftar Kebutuhan Material (BOM)</span>
        <span class="sub-nav-link" style="color: #999; cursor: not-allowed;" title="Simpan produk terlebih dahulu">Dokumen</span>
        <span class="sub-nav-link" style="color: #999; cursor: not-allowed;" title="Simpan produk terlebih dahulu">Aturan Order Ulang</span>
        @endif
        </nav>
        </div>

        <div class="form-header-product">
            <div class="title-group">
                <h2>
                    <input type="text" name="nama_produk" class="form-input" placeholder="contoh. Cheese Burger" required
                           value="{{ old('nama_produk', $produk->nama_produk ?? '') }}">
                </h2>
                <i class="fa-regular fa-star fav-icon"></i>
            </div>
            
            <div class="form-group">
                <label for="gambar">Gambar Produk</label>
                
                {{-- Tampilkan gambar yang ada jika dalam mode edit --}}
                @if(isset($produk) && $produk->gambar)
                    <div class="image-placeholder" style="margin-bottom: 1rem; border: 1px solid #ccc;">
                        <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                @else
                {{-- Placeholder default jika tidak ada gambar --}}
                    <div class="image-placeholder" style="margin-bottom: 1rem;">
                        <i class="fa-solid fa-image"></i>
                        <span>Belum Ada Gambar</span>
                    </div>
                @endif
                
                {{-- Input untuk upload file baru --}}
                <input type="file" name="gambar" id="gambar" class="form-input">
                <small style="color: #6c757d; margin-top: 5px; display:block;">
                    (Opsional. Kosongkan jika tidak ingin mengubah gambar)
                </small>
            </div>
        </div>

        <nav class="form-tabs">
            <div id="tab-umum" class="tab-item active" data-tab="content-umum">Informasi Umum</div>
            <div id="tab-stok" class="tab-item" data-tab="content-stok">Stok Persediaan</div>
        </nav>

        <div id="content-umum" class="tab-content active">
            
            <div class="form-grid-2-col">
                
                <div class="form-column">
                    <div class="form-group">
                        <strong>Tipe Produk</strong>
                        <div class="radio-group">
                            <label>
                                <input type="radio" name="tipe_produk" value="Barang" 
                                       {{ old('tipe_produk', $produk->tipe_produk ?? 'Barang') == 'Barang' ? 'checked' : '' }}> Barang
                            </label>
                            <label>
                                <input type="radio" name="tipe_produk" value="Layanan"
                                       {{ old('tipe_produk', $produk->tipe_produk ?? '') == 'Layanan' ? 'checked' : '' }}> Layanan
                            </label>
                            <label>
                                <input type="radio" name="tipe_produk" value="Combo"
                                       {{ old('tipe_produk', $produk->tipe_produk ?? '') == 'Combo' ? 'checked' : '' }}> Combo
                            </label>
                        </div>
                    </div>
                    <div class="form-group checkbox-group">
                        <input type="checkbox" id="lacak_inventaris" name="lacak_inventaris" value="1"
                               {{ old('lacak_inventaris', $produk->lacak_inventaris ?? true) ? 'checked' : '' }}>
                        <label for="lacak_inventaris">Lacak Inventaris</label>
                    </div>
                    <div class="form-group">
                        <label for="kuantitas">Kuantitas di Tangan</label>
                        <input type="number" step="any" min="0" id="kuantitas" name="kuantitas" class="form-input" value="{{ old('kuantitas', $produk->kuantitas ?? 0) }}">
                        <small style="color: #6c757d; margin-top: 5px; display:block;"> Jumlah stok fisik saat ini. </small>
                    </div>
                </div>

                <div class="form-column">
                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="number" id="harga" name="harga" class="form-input" placeholder="6500000"
                               value="{{ old('harga', $produk->harga ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label for="kategori">Kategori</label>
                        @include('stok.partials.custom-dropdown', [
                            'name' => 'kategori',
                            'value' => old('kategori', $produk->kategori ?? ''),
                            'options' => $options['kategori']
                        ])
                    </div>
                    
                    <div class="form-group">
                        <label for="kode_aset">Kode Aset</label>
                        <input type="text" id="kode_aset" name="kode_aset" class="form-input"
                               value="{{ old('kode_aset', $produk->kode_aset ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label for="lokasi">Lokasi</label>
                        @include('stok.partials.custom-dropdown', [
                            'name' => 'lokasi',
                            'value' => old('lokasi', $produk->lokasi ?? ''),
                            'options' => $options['lokasi']
                        ])
                    </div>
                    
                    <div class="form-group">
                        <label for="bagian">Bagian</label>
                         @include('stok.partials.custom-dropdown', [
                            'name' => 'bagian',
                            'value' => old('bagian', $produk->bagian ?? ''),
                            'options' => $options['bagian']
                        ])
                    </div>

                    <div class="form-group">
                        <label for="kode_po">Kode PO</label>
                        <input type="text" id="kode_po" name="kode_po" class="form-input"
                               value="{{ old('kode_po', $produk->kode_po ?? '') }}">
                    </div>
                    
                    <div class="form-group">
                        <label for="kode_pr">Kode PR</label>
                        <input type="text" id="kode_pr" name="kode_pr" class="form-input"
                               value="{{ old('kode_pr', $produk->kode_pr ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label for="pengguna">Pengguna</label>
                        @include('stok.partials.custom-dropdown', [
                            'name' => 'pengguna',
                            'value' => old('pengguna', $produk->pengguna ?? ''),
                            'options' => $options['pengguna']
                        ])
                    </div>

                    <div class="form-group">
                        <label for="tanggal_masuk">Tanggal Masuk</label>
                        <input type="date" id="tanggal_masuk" name="tanggal_masuk" class="form-input"
                               value="{{ old('tanggal_masuk', $produk->tanggal_masuk ?? '') }}">
                    </div>
                    
                    <div class="form-group">
                        <label for="umur_aset">Umur Aset</label>
                        <input type="text" id="umur_aset" name="umur_aset" class="form-input"
                               value="{{ old('umur_aset', $produk->umur_aset ?? '') }}">
                    </div>
                </div>
            </div>

            <div class="internal-notes">
                <h4>CATATAN INTERNAL</h4>
                <textarea name="catatan_internal" class="notes-textarea" 
                          placeholder="Tulis catatan internal di sini...">{{ old('catatan_internal', $produk->catatan_internal ?? '') }}</textarea>
            </div>

        </div>

        <div id="content-stok" class="tab-content">
            <p>Informasi detail stok, pergerakan, dan aturan logistik akan muncul di sini...</p>
        </div>

    </form>
</div>

{{-- ... (seluruh form Anda) ... --}}

<div id="search-more-modal" class="modal-overlay">
    <div class="modal-content">
        
        <div class="modal-header">
            <h3 id="modal-title">Cari: ...</h3>
            <button id="modal-close-header" class="modal-close-btn">&times;</button>
        </div>

        <div class="modal-body">
            
            <div class="modal-subheader">
                <div class="search-bar position-relative">
                    <i class="fa-solid fa-search" style="position:absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #999;"></i>
                    <input type="text" placeholder="Cari..." class="form-input">
                </div>
                <div id="modal-pagination" class="pagination">
                    1-3 / 3
                </div>
            </div>

            <div id="modal-list-content" class="modal-list-container">
                </div>
        </div>

        <div class="modal-footer">
            <div>
                <button id="modal-new-btn" class="btn-primary">Baru</button>
            </div>
            <div>
                <button id="modal-close-footer" class="btn-secondary">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- ... (HTML modal #search-more-modal Anda yang sudah ada) ... --}}

<div id="create-new-modal" class="modal-overlay-stacked"> {{-- Perhatikan kelas baru --}}
    <div class="modal-content-stacked"> {{-- Perhatikan kelas baru --}}
        
        <div class="modal-header">
            <h3 id="create-modal-title">Buat ...</h3>
            <button id="create-modal-close-header" class="modal-close-btn">&times;</button>
        </div>

        <div class="modal-body-stacked">
            <div class="form-group">
                <label id="create-label-nama" for="create-input-nama">Nama ...</label>
                <input type="text" id="create-input-nama" class="form-input" placeholder="misal: Lampu">
            </div>
            <div class="form-group">
                <label id="create-label-kode" for="create-input-kode">Kode ...</label>
                <input type="text" id="create-input-kode" class="form-input" placeholder="">
            </div>
        </div>

        <div class="modal-footer">
            <div>
                <button id="create-modal-save-btn" class="btn-primary">Simpan</button>
            </div>
            <div>
                <button id="create-modal-close-footer" class="btn-secondary">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')

    <script>
        // =================================
        // 1. LOGIKA UNTUK TAB
        // =================================
        const serverOptions = @json($options);
        const tabs = document.querySelectorAll('.tab-item');
        const tabContents = document.querySelectorAll('.tab-content');
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const targetContentId = tab.getAttribute('data-tab');
                const targetContent = document.getElementById(targetContentId);
                tabs.forEach(t => t.classList.remove('active'));
                tabContents.forEach(c => c.classList.remove('active'));
                tab.classList.add('active');
                targetContent.classList.add('active');
            });
        });

        // =================================
        // 2. LOGIKA UNTUK CUSTOM DROPDOWN
        // =================================
        document.addEventListener('click', function(e) {
            // Menangani BUKA/TUTUP dropdown
            const inputToggle = e.target.closest('.custom-dropdown-input');
            if (inputToggle) {
                const wrapper = inputToggle.closest('.custom-dropdown-wrapper');
                const menu = wrapper.querySelector('.custom-dropdown-menu');
                // Tutup semua menu lain dulu
                document.querySelectorAll('.custom-dropdown-menu.show').forEach(m => {
                    if (m !== menu) m.classList.remove('show');
                });
                menu.classList.toggle('show');
            }

            // Menangani PILIH item
            // Menangani PILIH item

            const item = e.target.closest('.custom-dropdown-item');

            if (item) {

                const wrapper = item.closest('.custom-dropdown-wrapper');

                const input = wrapper.querySelector('input[type="text"]');

                const hiddenInput = wrapper.querySelector('input[type="hidden"]');

                const menu = item.closest('.custom-dropdown-menu');

                

                // Ambil nilai dari atribut data-value

                const newValue = item.dataset.value; 

                

                input.value = newValue;

                hiddenInput.value = newValue;

                menu.classList.remove('show');

            }

            // Tutup dropdown jika klik di luar (kecuali link "Cari lebih...")
            if (!inputToggle && !item && !e.target.closest('.search-more-link')) {
                document.querySelectorAll('.custom-dropdown-menu.show').forEach(menu => {
                    menu.classList.remove('show');
                });
            }
        });

        // =================================
        // 3. LOGIKA UNTUK MODAL GABUNGAN
        // =================================
        document.addEventListener('DOMContentLoaded', function() {
            
            // Variabel global untuk simpan tipe modal
            let currentModalType = ''; 

            // === Elemen-elemen MODAL 1 (Daftar) ===
            const modalOverlay = document.getElementById('search-more-modal');
            const modalTitle = document.getElementById('modal-title');
            const modalListContent = document.getElementById('modal-list-content');
            const modalPagination = document.getElementById('modal-pagination');
            const modalNewBtn = document.getElementById('modal-new-btn');
            const searchMoreLinks = document.querySelectorAll('.search-more-link');
            const closeButtons = [
                document.getElementById('modal-close-header'),
                document.getElementById('modal-close-footer')
            ];

            // === Elemen-elemen MODAL 2 (Form Baru) ===
            const createModalOverlay = document.getElementById('create-new-modal');
            const createModalTitle = document.getElementById('create-modal-title');
            const createModalLabelNama = document.getElementById('create-label-nama');
            const createModalInputNama = document.getElementById('create-input-nama');
            const createModalLabelKode = document.getElementById('create-label-kode');
            const createModalInputKode = document.getElementById('create-input-kode');
            const createCloseButtons = [
                document.getElementById('create-modal-close-header'),
                document.getElementById('create-modal-close-footer')
            ];

            // === Elemen BARU untuk Simpan Modal 2 === // <-- BARU
            const createModalSaveBtn = document.getElementById('create-modal-save-btn'); // <-- BARU
            
            // Ambil CSRF token dari form utama (PENTING UNTUK POST) // <-- BARU
            const csrfToken = document.querySelector('form input[name="_token"]').value; // <-- BARU

            // === Data Modal (mengambil dari 'serverOptions' di atas) ===

            // === Data Modal (mengambil dari 'serverOptions' di atas) ===

            const modalData = {

                'kategori': { 

                    title: 'Kategori Produk', 

                    items: serverOptions.kategori || [], 

                    count: (serverOptions.kategori || []).length 

                },

                'lokasi': { 

                    title: 'Lokasi Penyimpanan', 

                    items: serverOptions.lokasi || [], 

                    count: (serverOptions.lokasi || []).length 

                },

                'bagian': { 

                    title: 'Bagian/Departemen', 

                    items: serverOptions.bagian || [], 

                    count: (serverOptions.bagian || []).length 

                },

                'pengguna': { 

                    title: 'Pengguna Aset', 

                    items: serverOptions.pengguna || [], 

                    count: (serverOptions.pengguna || []).length 

                }

            };

            // --- Fungsi untuk MODAL 1 ---
            function openModal(e) {
                e.preventDefault(); 
                
                const type = e.target.dataset.type;
                currentModalType = type; // Simpan tipe data secara global
                
                const data = modalData[type] || { title: 'Item', items: ['Data tidak ditemukan'], count: 0 };
                
                // 1. Ubah Judul Modal
                const titleText = type.charAt(0).toUpperCase() + type.slice(1);
                modalTitle.textContent = 'Cari: ' + titleText;

                // 2. Ubah Paginasi
                modalPagination.textContent = `1-${data.count} / ${data.count}`;

                // 3. Buat dan isi konten daftar (tabel)
                let contentHTML = '<table><thead><tr><th>Kode</th><th>' + data.title + '</th></tr></thead><tbody>';

                data.items.forEach(item => {

                    // item sekarang adalah objek {kode: '...', nilai: '...'}

                    // Kita akses propertinya:

                    contentHTML += '<tr><td>' + (item.kode || '') + '</td><td>' + item.nilai + '</td></tr>';

                });
                contentHTML += '</tbody></table>';
                modalListContent.innerHTML = contentHTML;

                // 4. Aktifkan tombol "Baru"
                modalNewBtn.disabled = false;

                // 5. Tampilkan Modal 1
                modalOverlay.classList.add('show');
            }
            
            function closeModal() {
                modalOverlay.classList.remove('show');
            }

            // --- Fungsi untuk MODAL 2 ---
            function openCreateModal() {
                const type = currentModalType;
                const titleText = type.charAt(0).toUpperCase() + type.slice(1);
                
                createModalTitle.textContent = 'Buat ' + titleText;
                createModalLabelNama.textContent = 'Nama ' + titleText;
                createModalLabelKode.textContent = 'Kode ' + titleText;

                if (type === 'kategori') {
                    createModalInputNama.placeholder = 'misal: Lampu';
                    createModalInputKode.placeholder = 'misal: LMP001';
                } else if (type === 'lokasi') {
                    createModalInputNama.placeholder = 'misal: Gudang Utama';
                    createModalInputKode.placeholder = 'misal: GDU-01';
                } else {
                    createModalInputNama.placeholder = '';
                    createModalInputKode.placeholder = '';
                }

                createModalOverlay.classList.add('show');
            }

            function closeCreateModal() {
                createModalOverlay.classList.remove('show');
            }

            // --- Fungsi BARU untuk Menyimpan Modal 2 --- // <-- BARU
            function saveCreateModal() {
                // 1. Ambil data dari form modal 2
                const tipe = currentModalType;
                const nilai = createModalInputNama.value;
                const kode = createModalInputKode.value;

                // 2. Kirim data ke backend menggunakan Fetch API
                fetch("{{ route('stok.pilihan.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken, // Kirim token
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        tipe: tipe,
                        nilai: nilai,
                        kode: kode
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // 3. Jika sukses, update dropdown di halaman utama
                        
                        // Temukan wrapper dropdown yang sesuai di form utama
                        // 1. Tambahkan data baru (sebagai OBJEK) ke 'modalData'

                        modalData[data.option.tipe].items.push(data.option); // data.option adalah {id, tipe, nilai, kode}modalData[data.option.tipe].items.push(data.option.nilai);

                        // 2. Update jumlahnya

                        modalData[data.option.tipe].count++;
                        const hiddenInput = document.querySelector(`input[name="${tipe}"]`);
                        if (hiddenInput) {
                            const wrapper = hiddenInput.closest('.custom-dropdown-wrapper');
                            const visibleInput = wrapper.querySelector('.custom-dropdown-input');
                            const dropdownMenu = wrapper.querySelector('.custom-dropdown-menu');
                            
                            // a. Set nilai input utama
                            visibleInput.value = data.option.nilai;
                            hiddenInput.value = data.option.nilai;
                            
                            // b. Tambahkan opsi baru ke daftar dropdown
                            const newOption = document.createElement('div');
                            newOption.classList.add('custom-dropdown-item');
                            newOption.textContent = data.option.nilai;
                            // Tambahkan sebelum link "Cari lebih..."
                            dropdownMenu.insertBefore(newOption, dropdownMenu.querySelector('.dropdown-search-more'));
                        }

                        // 4. Tutup kedua modal
                        closeCreateModal(); // Tutup modal 2
                        closeModal(); // Tutup modal 1

                        // 5. Bersihkan input modal 2
                        createModalInputNama.value = '';
                        createModalInputKode.value = '';

                    } else {
                        // Handle error (misal: validasi gagal)
                        alert('Gagal menyimpan: ' + (data.message || 'Error tidak diketahui'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan jaringan.');
                });
            } // <-- BARU

            // --- Event Listeners ---
            
            // Listener untuk "Cari lebih..." (Buka Modal 1)
            searchMoreLinks.forEach(link => {
                link.addEventListener('click', openModal);
            });

            // Listener untuk tombol "Tutup" (di Modal 1)
            closeButtons.forEach(button => {
                button.addEventListener('click', closeModal);
            });
            
            // Listener untuk klik di luar (Tutup Modal 1)
            modalOverlay.addEventListener('click', function(e) {
                if (e.target === modalOverlay) {
                    closeModal();
                }
            });

            // Listener untuk tombol "Baru" (di Modal 1 -> Buka Modal 2)
            modalNewBtn.addEventListener('click', openCreateModal);

            // Listener untuk tombol "Tutup" (di Modal 2)
            createCloseButtons.forEach(button => {
                button.addEventListener('click', closeCreateModal);
            });

            // Listener untuk klik di luar (Tutup Modal 2)
            createModalOverlay.addEventListener('click', function(e) {
                if (e.target === createModalOverlay) {
                    closeCreateModal();
                }
             });
            
            // === Listener BARU untuk Tombol SIMPAN (di Modal 2) === // <-- BARU
            createModalSaveBtn.addEventListener('click', saveCreateModal); // <-- BARU

        });
    </script>
@endpush