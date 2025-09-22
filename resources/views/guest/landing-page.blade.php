@extends('templates.app', ['title' => 'Hasil Report | Pengaduan Masyarakat'])

@section('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="{{ asset('assets/CSS/guest.css') }}">
@endsection

@section('content-dinamis')
@if (Session::get('success'))
<div id="alert" class="alert alert-success mb-4">
    {{ Session::get('success') }}
</div>
@endif

<div class="d-flex justify-content-center mb-4">
    <form action="{{ route('landing-page') }}" method="GET" class="d-flex w-75">
        @csrf
        <select name="province" id="province-select" class="form-select me-2">
            <option value="">Pilih Provinsi</option>
        </select>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-filter"></i> Cari
        </button>
    </form>
</div>



<div class="row bg-light p-2">
    <div class="col-md-8">
        @if (count($reports ?? []) > 0)
            @foreach ($reports as $report)
                <div class="card mb-2" style="width: 100%; max-width: 500px;">
                    <div class="card-body p-2">
                        <div class="d-flex align-items-start">
                            @if ($report->image)
                                <img src="{{ asset('storage/' . $report->image) }}" alt="Foto Keluhan" 
                                     class="report-image me-2" style="width: 150px;" 
                                     data-bs-toggle="modal" data-bs-target="#modal-{{ $report->id }}" 
                                     data-report-id="{{ $report->id }}">
                            @else
                                Tidak ada foto
                            @endif
                            <div class="flex-grow-1">
                                {{-- Judul --}}
                                <h5>{{ Str::limit($report->description, 50) }}</h5>
                                {{-- User --}}
                                <p><strong>{{ $report->user_email}}</strong></p>
                                {{-- viewer --}}
                                <p><small><i class="bi bi-eye"> {{ $report->viewers }} Views</i></small></p>
                            </div>
                            {{-- Tombol Vote --}}
                            <form action="{{ route('vote.report', $report->id) }}" method="POST" class="ms-auto">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fas fa-heart {{ in_array(auth()->id(), json_decode($report->voting, true) ?? []) ? 'liked' : '' }}" id="likeIcon-{{ $report->id }}"></i>
                                    <p>Vote</p>
                                    <span class="vote-count">{{ count(json_decode($report->voting, true) ?? []) }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal untuk menampilkan gambar dan komentar -->
                <div class="modal fade" id="modal-{{ $report->id }}" tabindex="-1" 
                     aria-labelledby="modalLabel-{{ $report->id }}" 
                     aria-hidden="true" 
                     data-report-id="{{ $report->id }}">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalLabel-{{ $report->id }}">{{ $report->type }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>Lokasi:</strong> {{ $report->village }}, {{ $report->subdistrict }}, {{ $report->regency }}, {{ $report->province }}</p>
                                <p><strong>Deskripsi Lengkap:</strong> {{ $report->description }}</p>
                                <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($report->date)->format('d-m-Y') }}</p>
                                @if ($report->image)
                                    <img src="{{ asset('storage/' . $report->image) }}" alt="Foto Keluhan" class="img-fluid mb-3">
                                @else
                                    Tidak ada foto
                                @endif

                                <!-- Menampilkan komentar -->
                                <div class="mt-3">
                                    <h5>Komentar:</h5>
                                    @foreach ($report->comments as $comment)
                                        <div class="comment">
                                            
                                            <p><strong>{{ $comment->user->email }}:</strong> {{ $comment->content }}</p>
                                        </div>
                                    @endforeach

                                    <!-- Formulir untuk menambahkan komentar -->
                                    <form action="{{ route('comments.store', $report->id) }}" method="POST">
                                        @csrf
                                        <div class="form-group">
                                            <textarea name="content" class="form-control" rows="3" placeholder="Tambah komentar..."></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-outline-primary mt-2">Kirim Komentar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            @endforeach
        @else
            <div class="text-center py-4">
                Tidak ada data report yang ditemukan.
            </div>
        @endif
    </div>
</div>

<div class="d-flex justify-content-end mt-4">
    {{ $reports->links() }}
</div>

@endsection

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const provinceSelect = document.getElementById('province-select');

        // Ambil data provinsi dari API
        fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')
            .then(response => response.json())
            .then(data => {
                data.forEach(province => {
                    const option = document.createElement('option');
                    option.value = province.name;
                    option.textContent = province.name;
                    provinceSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Gagal memuat data provinsi:', error);
            });
    });
    
    document.addEventListener('DOMContentLoaded', () => {
        const alert = document.getElementById('alert');
        if (alert) {
            setTimeout(() => alert.classList.add('alert-fade'), 2500); // Mulai transisi memudar setelah 2.5 detik
            setTimeout(() => alert.remove(), 3000); // Hapus elemen setelah 3 detik
        }
    });

    document.querySelectorAll('.report-image').forEach(image => {
    image.addEventListener('click', function() {
        const reportId = this.dataset.reportId;

        // Kirim permintaan AJAX untuk meningkatkan jumlah penonton
        fetch(`/reports/${reportId}/increment-viewers`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({})
        })
        .then(response => response.json())
        .then(data => {
            console.log('Jumlah penonton diperbarui:', data);
        })
        .catch(error => console.error('Error memperbarui jumlah penonton:', error));
    });
});

</script>
@endpush
