@extends('layouts.stok')

@section('title', 'Stok Overview - Inventaris Aset')

@section('content')

    <div class="sub-header">
        <div class="subheader-left">
            <h2 class="page-title">Gambaran Umum Inventaris</h2>
        </div>
        <div class="subheader-middle">
            <div class="search-bar">
                <i class="fa-solid fa-search"></i>
                <input type="text" placeholder="Cari...">
            </div>
        </div>
        <div class="subheader-right">
            <div class="pagination">
                <button class="pagination-btn" disabled><i class="fa-solid fa-chevron-left"></i></button>
                <span>1-2 / 2</span>
                <button class="pagination-btn"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
    </div>

    <div class="content-grid">
        
        <div class="info-card">
            <h3 class="card-header">Penerimaan</h3>
            <div class="card-body">
                <span class="info-label">1 Untuk Diterima</span>
                <a href="#" class="info-link">
                    Operasi <span>1</span>
                </a>
            </div>
            <div class="card-chart">
                <canvas id="penerimaanChart"></canvas>
            </div>
        </div>

        <div class="info-card">
            <h3 class="card-header">Order Pengiriman</h3>
            <div class="card-body">
                <span class="info-label">1 Untuk Dikirim</span>
                <a href="#" class="info-link">
                    Operasi <span>1</span>
                </a>
            </div>
            <div class="card-chart">
                <canvas id="pengirimanChart"></canvas>
            </div>
        </div>

    </div> @endsection

@push('scripts')
<script>
    // Data dummy untuk grafik
    const dummyData = [12, 19, 3, 5, 14, 3, 7];
    const chartLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    const chartOptions = {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { x: { display: false }, y: { display: false } },
        elements: { bar: { borderRadius: 4 } }
    };
    // Grafik 1: Penerimaan (Oranye)
    const ctxPenerimaan = document.getElementById('penerimaanChart').getContext('2d');
    new Chart(ctxPenerimaan, {
        type: 'bar',
        data: { labels: chartLabels, datasets: [{ label: 'Penerimaan', data: dummyData, backgroundColor: 'rgba(255, 159, 64, 0.7)' }] },
        options: chartOptions
    });
    // Grafik 2: Pengiriman (Hijau Toska/Teal)
    const ctxPengiriman = document.getElementById('pengirimanChart').getContext('2d');
    new Chart(ctxPengiriman, {
        type: 'bar',
        data: { labels: chartLabels, datasets: [{ label: 'Pengiriman', data: dummyData.slice().reverse(), backgroundColor: 'rgba(75, 192, 192, 0.7)' }] },
        options: chartOptions
    });
</script>
@endpush