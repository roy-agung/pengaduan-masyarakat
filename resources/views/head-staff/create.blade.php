@extends('templates.app', ['title' => 'Add-Account | Pengaduan Masyarakat'])

@section('content-dinamis')
<div class="container my-4">

    {{-- Flash Message --}}
    @if (Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        {{-- Tabel Akun Staff --}}
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Akun Staff</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Email</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @if (count($user) > 0)
                                    @foreach ($user as $item)
                                        <tr>
                                            <td>{{ $no++ }}</td>
                                            <td>{{ $item['email'] }}</td>
                                            <td>
                                                <button class="btn btn-outline-danger btn-sm" onclick="showModalDelete('{{ $item->id }}', '{{ $item->name }}')">
                                                    Hapus
                                                </button>
                                                <button class="btn btn-outline-warning btn-sm" onclick="showModalReset('{{ $item->id }}', '{{ $item->email }}')">
                                                    Reset Password
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="3" class="text-center fw-bold">Data Masih Kosong</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Tambah Akun --}}
        <div class="col-lg-5">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Tambah Akun</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.add.store') }}" method="POST">
                        @csrf

                        {{-- Flash Error Messages --}}
                        @if (Session::get('failed'))
                            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ol>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ol>
                            </div>
                        @endif

                        <div class="form-group mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" id="name" class="form-control"
                                value="{{ old('name') }}" placeholder="Masukkan nama">
                        </div>
                        <div class="form-group mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control"
                                value="{{ old('email') }}" placeholder="Masukkan email">
                        </div>
                        <div class="form-group mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select name="role" id="role" class="form-select">
                                <option hidden selected disabled>Pilih Role</option>
                                <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="Masukkan password">
                        </div>
                        <button type="submit" class="btn btn-success w-100">Buat Akun</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-end mt-4">
        {{ $user->links() }}
    </div>
</div>

{{-- Modal Hapus Akun --}}
<div class="modal fade" id="showAkunModal" tabindex="-1" aria-labelledby="showAkunModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-delete-akun" method="POST">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="showAkunModalLabel">Hapus Data Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus akun ini? <span id="nama-akun" class="fw-bold"></span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal Reset Password --}}
<div class="modal fade" id="showResetModal" tabindex="-1" aria-labelledby="showResetModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-reset-password" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title" id="showResetModalLabel">Reset Password Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin mereset password untuk akun dengan email <span id="email-akun" class="fw-bold"></span>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                    <button type="submit" class="btn btn-warning">Reset Password</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('script')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    function showModalDelete(id, name) {
        let action = '{{ route('akun.delete', ':id') }}';
        action = action.replace(':id', id);
        $('#form-delete-akun').attr('action', action);
        $('#nama-akun').text(name);
        $('#showAkunModal').modal('show');
    }

    function showModalReset(id, email) {
        let action = '{{ route('akun.reset', ':id') }}';
        action = action.replace(':id', id);
        $('#form-reset-password').attr('action', action);
        $('#email-akun').text(email);
        $('#showResetModal').modal('show');
    }
</script>
@endpush