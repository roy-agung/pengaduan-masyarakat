@extends('templates.app', ['title' => 'Article | Pengaduan Masyarakat'])

@section('content-dinamis')
    <form action="{{ route('report.add.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
        {{-- memunculkan teks dari with('failed') --}}
        @if (Session::get('failed'))
            <div id="alert" class="alert alert-danger">{{ Session::get('failed') }}</div>
        @endif
        {{-- memunculkan error dari $request->validate --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ol>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ol>
            </div>
        @endif

        @csrf
        <h3>Keluhan</h3>

        <!-- Input Tanggal Keluhan -->
        {{-- <label for="date">Tanggal Keluhan:</label>
        <input type="date" id="date" name="date" class="form-control" required> --}}

        <!-- Dropdown Provinsi -->
        <label for="province">Provinsi:</label>
        <select id="province" name="province" class="form-select">
            <option hidden selected>Pilih Provinsi</option>
        </select>

        <!-- Dropdown Kota/Kabupaten -->
        <label for="regency">Kota/Kabupaten:</label>
        <select id="regency" name="regency" class="form-select" disabled>
            <option hidden selected>Pilih Kota/Kabupaten</option>
        </select>

        <!-- Dropdown Kecamatan -->
        <label for="subdistrict">Kecamatan:</label>
        <select id="subdistrict" name="subdistrict" class="form-select" disabled>
            <option hidden selected>Pilih Kecamatan</option>
        </select>

        <!-- Dropdown Desa/Kelurahan -->
        <label for="village">Desa/Kelurahan:</label>
        <select id="village" name="village" class="form-select" disabled>
            <option hidden selected>Pilih Desa/Kelurahan</option>
        </select>

        <!-- Dropdown Type -->
        <label for="type">Jenis Keluhan:</label>
        <select id="type" name="type" class="form-select">
            <option hidden selected>Pilih Jenis Keluhan</option>
            <option value="kejahatan">Kejahatan</option>
            <option value="sosial">Sosial</option>
            <option value="pembangunan">Pembangunan</option>
        </select>

        <!-- Input Foto -->
        <label for="image">Unggah Foto:</label>
        <input type="file" id="image" name="image" class="form-control">

        <!-- Input Deskripsi -->
        <label for="description">Deskripsi:</label>
        <textarea id="description" name="description" class="form-control" rows="4"
            placeholder="Tulis description keluhan..."></textarea>

        <!-- Checkbox -->
        <div class="form-check">
            <input type="checkbox" id="statement" name="statement" value="1" class="form-check-input">
            <label for="agree-checkbox" class="form-check-label">Saya setuju dengan syarat dan ketentuan.</label>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection

@push('script')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            const apiBase = "https://www.emsifa.com/api-wilayah-indonesia/api/";

            // Load Provinsi
            $.ajax({
                url: apiBase + "provinces.json",
                method: "GET",
                success: function(data) {
                    $.each(data, function(index, province) {
                        $('#province').append(
                            `<option value="${province.name}" data-hidden="${province.id}">${province.name}</option>`
                        );
                    });
                },
                error: function() {
                    alert("Gagal memuat data province.");
                }
            });

            // Event saat Provinsi berubah
            $('#province').change(function() {
                var getSelect = $(this).find(':selected');
                var provinceId = getSelect.data('hidden');

                $('#regency').prop('disabled', false).empty().append(
                    '<option hidden selected>Pilih Kota/Kabupaten</option>');
                $('#subdistrict').prop('disabled', true).empty().append(
                    '<option hidden selected>Pilih Kecamatan</option>');
                $('#village').prop('disabled', true).empty().append(
                    '<option hidden selected>Pilih Desa/Kelurahan</option>');

                $.ajax({
                    url: apiBase + `regencies/${provinceId}.json`,
                    method: "GET",
                    success: function(data) {
                        $.each(data, function(index, regency) {
                            $('#regency').append(
                                `<option value="${regency.name}" data-hidden="${regency.id}">${regency.name}</option>`
                            );
                        });
                    },
                    error: function() {
                        alert("Gagal memuat data regency/kabupaten.");
                    }
                });
            });

            // Event saat Kota/Kabupaten berubah
            $('#regency').change(function() {
                var getSelect = $(this).find(':selected');
                var regencyId = getSelect.data('hidden');
                $('#subdistrict').prop('disabled', false).empty().append(
                    '<option hidden selected>Pilih Kecamatan</option>');
                $('#village').prop('disabled', true).empty().append(
                    '<option hidden selected>Pilih Desa/Kelurahan</option>');

                $.ajax({
                    url: apiBase + `districts/${regencyId}.json`,
                    method: "GET",
                    success: function(data) {
                        $.each(data, function(index, subdistrict) {
                            $('#subdistrict').append(
                                `<option value="${subdistrict.name}" data-hidden="${subdistrict.id}">${subdistrict.name}</option>`
                            );
                        });
                    },
                    error: function() {
                        alert("Gagal memuat data subdistrict.");
                    }
                });
            });

            // Event saat Kecamatan berubah
            $('#subdistrict').change(function() {
                var getSelect = $(this).find(':selected');
                var subdistrictId = getSelect.data('hidden');
                $('#village').prop('disabled', false).empty().append(
                    '<option hidden selected>Pilih Desa/Kelurahan</option>');

                $.ajax({
                    url: apiBase + `villages/${subdistrictId}.json`,
                    method: "GET",
                    success: function(data) {
                        $.each(data, function(index, village) {
                            $('#village').append(
                                `<option value="${village.name}">${village.name}</option>`
                            );
                        });
                    },
                    error: function() {
                        alert("Gagal memuat data village/kelurahan.");
                    }
                });
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
        const alert = document.getElementById('alert');
        if (alert) {
            setTimeout(() => alert.classList.add('alert-fade'), 2500); // Mulai transisi memudar setelah 2.5 detik
            setTimeout(() => alert.remove(), 3000); // Hapus elemen setelah 3 detik
        }
    });
    </script>
@endpush
