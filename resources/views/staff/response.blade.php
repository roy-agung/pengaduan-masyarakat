@extends('templates.app', ['title' => 'response | Pengaduan Masyarakat'])

@section('content-dinamis')

<a href="{{ route('dashboard.staff') }}" class="btn btn-success mb-3"><i class="bi bi-arrow-left"></i> Kembali></a>

    @if($report->user)
        <h1>{{ $report->user->email }}</h1> <!-- Menampilkan email user -->
    @else
        <h1>Email tidak tersedia</h1> <!-- Menampilkan pesan jika user tidak ada -->
    @endif

    <p>{{ \Carbon\Carbon::parse($report->date)->format('d-m-Y') }}</p>

    <!-- Menampilkan status tanggapan jika ada -->
    @if($response) <!-- Pastikan ada tanggapan -->
        <p><strong>Status tanggapan: </strong>{{ $response->response_status }}</p>
    @else
        <p><strong>Status tanggapan: </strong>Belum ada tanggapan.</p>
    @endif

    <!-- Menampilkan data lokasi laporan -->
    <h4>{{ $report->village }}, {{ $report->subdistrict }}, {{ $report->regency }}, {{ $report->province }}</h4>

    <!-- Menampilkan deskripsi laporan -->
    <p>{{ $report->description }}</p>

    @if($response && $response->histories)
    <ul>
        @foreach($response->histories as $progress)
            <li>{{ $progress['content'] }} - {{ \Carbon\Carbon::parse($progress['created_at'])->format('d-m-Y H:i') }}</li>
        @endforeach
    </ul>
@else
    <p>Belum ada progres.</p>
@endif


<div class="d-flex">
  <!-- Button trigger modal -->
  <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#exampleModal">
      Tambah Progres
  </button>

  <!-- Button nyatakan selesai -->
  @if($response && $response->response_status !== 'Done')
  <form action="{{ route('response.update', $response->id) }}" method="POST" style="display: inline-block;">
    @csrf
    @method('PATCH') <!-- Mengubah metode POST menjadi PATCH -->
    <button type="submit" class="btn btn-success">Nyatakan Selesai</button>
</form>
  @else
      <button class="btn btn-secondary" disabled>Status: Selesai</button>
  @endif
</div>
  
  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Progres Tindak Lanjut</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form action="{{ route('response.progress', $report->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <textarea name="content" class="form-control" rows="3" placeholder="Tambah progres"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Buat</button>
                </div>
            </form>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
