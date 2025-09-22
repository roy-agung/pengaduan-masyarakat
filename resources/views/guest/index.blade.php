@extends('templates.app', ['title' => 'Hasil Report | Pengaduan Masyarakat'])

@section('content-dinamis')
<a href="{{ route('report.add') }}" class="btn btn-success mb-3">+ Add Report</a>
@if (Session::get('success'))
<div class="alert alert-success">
    {{ Session::get('success') }}
</div>
@endif

<h3>Hasil Report</h3>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Jenis Keluhan</th>
      <th scope="col">Lokasi</th>
      <th scope="col">Deskripsi</th>
      <th scope="col">Tanggal</th>
      <th scope="col">Foto</th>
      <th scope="col">Aksi</th>
      <th scope="col">Status</th>
    </tr>
  </thead>
  <tbody>
    @php $no=1 @endphp
    @if (count($reports ?? []) > 0)
      @foreach ($reports as $report)
        <tr>
          <th scope="row">{{ $no++ }}</th>
          <td>{{ $report->type }}</td>
          <td>{{ $report->village }}, {{ $report->subdistrict }}, {{ $report->regency }}, {{ $report->province }}</td>
          <td>{{ $report->description }}</td>
          <td>{{ \Carbon\Carbon::parse($report->date)->format('d-m-Y') }}</td>
          <td>  
            @if ($report->image)
            <img src="{{ asset('storage/' . $report->image) }}" alt="Foto Keluhan" width="100">
          @else
            Tidak ada foto
          @endif
        </td>
        <td>
          <form action="{{ route('report.destroy', $report->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus report ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Delete</button>
          </form>
        </td>
        <td>
          @if ($report->response && $report->response->isNotEmpty())
              @php
                  $status = $report->response->first()->response_status;
                  $badgeClass = match ($status) {
                      'ON_PROCESS', 'DONE' => 'success', // Hijau
                      'REJECT' => 'danger', // Merah  
                  };
              @endphp
              <span class="badge bg-{{ $badgeClass }}">
                  {{ ucfirst(strtolower(str_replace('_', ' ', $status))) }}
              </span>
          @else
              <span class="badge bg-warning">Belum ada tanggapan</span>
          @endif
      </td>
        </tr>
      @endforeach
    @else
      <tr>
        <td colspan="8">Tidak ada data report yang ditemukan.</td>
      </tr>
    @endif
  </tbody>
</table>

<div class="d-flex justify-content-end mt-3">
  {{ $reports->links() }}
</div>
@endsection