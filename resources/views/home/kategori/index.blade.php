@extends('layouts.master')
@section('content')

<h3 class="mb-4">Data Kategori</h3>

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Kategori</h5>

        <a class="btn btn-primary" href="{{ route('kategori.create') }}">
            <i class="fa fa-plus me-1"></i> Tambah Kategori
        </a>
    </div>

    <div class="table-responsive p-3">
        <table class="table table-bordered table-hover">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($kategori as $k)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $k->nama_kategori }}</td>

                    <td>
                        <a class="btn btn-warning btn-sm"
                           href="{{ route('kategori.edit', $k->id) }}">
                            <i class="fa fa-edit"></i> Edit 
                        </a>

                        <a class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin hapus?')"
                           href="{{ route('kategori.destroy', $k->id) }}">
                            <i class="fa fa-trash"></i>  Hapus
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center">
                        Data kategori tidak tersedia
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection