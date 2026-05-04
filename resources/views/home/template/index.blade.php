@extends('layouts.master')
@section('content')

<h3 class="mb-4">Daftar Template</h3>

<div class="card shadow-sm mb-4">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Template</h5>

        <!-- 🔥 BUTTON DENGAN ICON -->
        <a class="btn btn-primary" href="{{ route('template.create') }}">
            <i class="fa fa-plus me-1"></i> Tambah Template
        </a>
    </div>

    {{-- 🔍 SEARCH --}}
    <div class="p-3">
        <form method="GET" action="{{ route('template.index') }}">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                       placeholder="Cari template / kategori..."
                       value="{{ request('search') }}">
                <button class="btn btn-primary">
                    <i class="fa fa-search me-1"></i> Cari
                </button>
            </div>
        </form>
    </div>

    <div class="row p-3">
        @forelse ($template as $t)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">

                    <!-- Gambar -->
                    <img src="{{ asset('image/' . $t->gambar) }}"
                         class="card-img-top"
                         style="height:200px; object-fit:cover;">

                    <!-- Isi -->
                    <div class="card-body">
                        <h6>{{ $t->nama_template }}</h6>

                        @if($t->link_canva)
                            <a href="{{ $t->link_canva }}" target="_blank"
                               class="text-info small d-block mt-1">
                                {{ $t->link_canva }}
                            </a>
                        @endif

                        <p class="text-muted small">
                            {{ $t->doctype }}
                        </p>

                        <small class="text-secondary">
                            {{ $t->tanggal_upload
                                ? \Carbon\Carbon::parse($t->tanggal_upload)->translatedFormat('d F Y')
                                : '-' }}
                        </small>

                        <p class="mt-2 mb-1">
                            <strong>Kategori:</strong> {{ $t->kategori->nama_kategori ?? '-' }}
                        </p>

                        <p>
                            <strong>Admin:</strong> {{ $t->admin->nama_admin ?? '-' }}
                        </p>
                    </div>

                    <!-- Footer -->
                    <div class="card-footer text-center">
                        <a class="btn btn-warning btn-sm" href="{{ route('template.edit', $t->id) }}">
                            <i class="fa fa-edit"></i> Edit
                        </a>

                        <a class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin hapus?')"
                           href="{{ route('template.destroy', $t->id) }}">
                            <i class="fa fa-trash"></i> Hapus
                        </a>

                        <a class="btn btn-success btn-sm" href="{{ route('template.show', $t->id) }}">
                            <i class="fa fa-check"></i> Gunakan
                        </a>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p>Data template tidak ditemukan</p>
            </div>
        @endforelse
    </div>

</div>

@endsection