@extends('templates.app', ['title' => 'staff | Pengaduan Masyarakat'])

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
@endsection

@section('content-dinamis')
    @if (Session::get('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
        </div>
    @endif

    <div class="mb-3 d-flex justify-content-between">
        <form action="{{ route('dashboard.staff') }}" method="GET">
            <label for="sort" class="me-2">Urutkan berdasarkan vote:</label>
            <select name="sort" id="sort" class="form-select w-auto d-inline">
                <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Terkecil</option>
                <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Terbesar</option>
            </select>
            <button type="submit" class="btn btn-outline-primary">Filter</button>
        </form>
    </div>
    <a href="{{ route('export.excel')}}" class="btn btn-success" aria-current="page">Export Data (excel)</a>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">Gambar & Pengirim</th>
                <th scope="col">Lokasi & Tanggal</th>
                <th scope="col">Deskripsi</th>
                <th scope="col">Jumlah Vote</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @if (count($reports ?? []) > 0)
                @foreach ($reports as $report)
                    <tr>
                        <td>
                            @if ($report->image)
                                <img src="{{ asset('storage/' . $report->image) }}" alt="Foto Keluhan" width="100"
                                    class="report-image" data-bs-toggle="modal" data-bs-target="#imageModal"
                                    data-image="{{ asset('storage/' . $report->image) }}">
                            @else
                                Tidak ada foto
                            @endif
                            <p>{{ $report->user_email }}</p>
                        </td>
                        <td>{{ $report->village }}, {{ $report->subdistrict }}, {{ $report->regency }},
                            {{ $report->province }}, <br>{{ \Carbon\Carbon::parse($report->date)->format('d-m-Y') }} </td>
                        <td>{{ $report->description }}</td>
                        <td>
                            <span class="vote-count">{{ count(json_decode($report->voting, true) ?? []) }}</span>
                        </td>
                        <td>
                            @if ($report->response && $report->response->isNotEmpty())
                                @php
                                    $status = $report->response->first()->response_status;
                                @endphp

                                @if ($status === 'REJECT')
                                    <span class="text-muted">Aksi tidak tersedia</span>
                                @else
                                    <div class="dropdown">
                                        <button class="btn btn-secondary dropdown-toggle" type="button"
                                            id="dropdownMenuButton{{ $report->id }}" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            Aksi
                                        </button>
                                        <ul class="dropdown-menu"
                                            aria-labelledby="dropdownMenuButton{{ $report->id }}">
                                            <li>
                                                <button class="dropdown-item" data-bs-toggle="modal"
                                                    data-bs-target="#tindakModal" data-report-id="{{ $report->id }}">
                                                    Tindak Lanjut
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                @endif
                            @else
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button"
                                        id="dropdownMenuButton{{ $report->id }}" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        Aksi
                                    </button>
                                    <ul class="dropdown-menu"
                                        aria-labelledby="dropdownMenuButton{{ $report->id }}">
                                        <li>
                                            <button class="dropdown-item" data-bs-toggle="modal"
                                                data-bs-target="#tindakModal" data-report-id="{{ $report->id }}">
                                                Tindak Lanjut
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5">Tidak ada data report yang ditemukan.</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="d-flex justify-content-end mt-3">
        {{ $reports->appends(['sort' => request('sort')])->links() }}
    </div>

    <!-- Modal untuk menampilkan gambar detail -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Detail Gambar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Detail Gambar" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    {{-- Modal tindak lanjut --}}
    <div class="modal fade" id="tindakModal" tabindex="-1" aria-labelledby="tindakModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tindakModalLabel">Tindak Lanjut</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="tindak-lanjut-form" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <input type="hidden" name="report_id" id="report-id">
                        <div class="mb-3">
                            <label for="response-status" class="form-label">Tanggapan</label>
                            <select class="form-select" name="response_status" id="response-status" required>
                                <option value="" selected hidden>Pilih Tanggapan</option>
                                <option value="ON_PROCESS">Proses Penyelesaian/Perbaikan</option>
                                <option value="REJECT">Tolak</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const reportImages = document.querySelectorAll('.report-image');

            reportImages.forEach(image => {
                image.addEventListener('click', function () {
                    const imageUrl = this.getAttribute('data-image');
                    document.getElementById('modalImage').src = imageUrl;
                });
            });

            const tindakLanjutButtons = document.querySelectorAll('[data-bs-target="#tindakModal"]');
            const modalLabel = document.getElementById('tindakModalLabel');
            const reportIdField = document.getElementById('report-id');
            const tindakForm = document.getElementById('tindak-lanjut-form');

            tindakLanjutButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const reportId = this.getAttribute('data-report-id');
                    modalLabel.textContent = `Tindak Lanjut Laporan #${reportId}`;
                    reportIdField.value = reportId;
                    tindakForm.action = `/report/${reportId}/status`;
                });
            });
        });
    </script>
@endpush
