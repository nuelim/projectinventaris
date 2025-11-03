<div class="custom-dropdown-wrapper">
    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    
    <input type="text" id="{{ $name }}" 
           class="form-input custom-dropdown-input" 
           value="{{ $value }}" 
           placeholder="Pilih..." 
           readonly>

    <div class="custom-dropdown-menu">
        @foreach($options as $option)
            {{-- $option sekarang adalah objek {kode, nilai} --}}
            <div class="custom-dropdown-item" data-value="{{ $option->nilai }}">
                {{-- Tampilkan KODE dan NAMA --}}
                <strong style="min-width: 80px; display: inline-block;">[{{ $option->kode }}]</strong> {{ $option->nilai }}
            </div>
        @endforeach
        
        <div class="dropdown-search-more">
            <a href="#" class="search-more-link" data-type="{{ $name }}">Cari lebih...</a>
        </div>
    </div>
</div>