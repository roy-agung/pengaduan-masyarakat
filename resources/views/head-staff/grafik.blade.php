@extends('templates.app', ['title' => 'Grafik | Pengaduan Masyarakat'])

@section('content-dinamis')
<div class="d-flex justify-content-center mt-5">
    <div class="card shadow" style="width: 50rem;">
        <div class="card-body">
            <h3 class="card-title text-center">Grafik Laporan dan Tanggapan</h3>
            <canvas id="reportResponseChart" width="400" height="200"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('reportResponseChart').getContext('2d');

    // Data untuk grafik
    const data = {
        labels: ['Laporan', 'Tanggapan'],
        datasets: [{
            label: 'Jumlah',
            data: [{{ $reports_count }}, {{ $response_count }}],
            backgroundColor: [
                'rgba(54, 162, 235, 0.2)', // Biru untuk laporan
                'rgba(255, 206, 86, 0.2)'  // Kuning untuk tanggapan
            ],
            borderColor: [
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)'
            ],
            borderWidth: 1
        }]
    };

    // Konfigurasi untuk grafik
    const config = {
        type: 'bar', // Jenis grafik (bisa 'bar', 'line', 'pie', dll)
        data: data,
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    };

    // Render grafik
    new Chart(ctx, config);
</script>
@endsection
