@extends('templates.app', ['title' => 'Hasil Report | Pengaduan Masyarakat'])

@section('content-dinamis')
<a href="" class="btn btn-success mb-3">Export Data (excel)</a>
<table class="table table-striped table-bordered">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Jenis Keluhan</th>
      <th scope="col">Lokasi</th>
      <th scope="col">Deskripsi</th>
      <th scope="col">Tanggal</th>
      <th scope="col">Foto</th>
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
