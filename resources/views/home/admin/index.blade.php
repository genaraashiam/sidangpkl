@extends('layouts.master')
@section('content')

<h3 class="mb-4">
    <i class="fa fa-user"></i> Data Admin
</h3>

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Admin</h5>

        <a href="{{ route('admin.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-1"></i> Tambah Admin
        </a>
    </div>

    <div class="card-body">

        {{-- ✅ ALERT SUKSES --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Admin</th>
                        <th>Email</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($admin as $a)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $a->nama_admin }}</td>
                        <td>{{ $a->email }}</td>

                        <td>
                            <!-- EDIT -->
                            <a href="{{ route('admin.edit', $a->id) }}"
                               class="btn btn-warning btn-sm">
                                <i class="fa fa-edit"></i> Edit
                            </a>

                            <!-- DELETE -->
                            <form action="{{ route('admin.destroy', $a->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus?')">
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            Data admin tidak tersedia
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection