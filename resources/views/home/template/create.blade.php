@extends('layouts.master')
@section('content')

<h3 class="mb-4">
    <i class="fa fa-plus"></i> Tambah Template
</h3>

<div class="card shadow-sm p-4">

    {{-- ✅ ALERT SUKSES --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- ❌ ALERT ERROR --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Gagal menyimpan!</strong> Periksa input kamu:
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<form action="{{ route('template.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- Nama Template -->
    <div class="mb-3">
        <label class="form-label">Nama Template</label>
        <input type="text"
               class="form-control @error('nama_template') is-invalid @enderror"
               name="nama_template"
               value="{{ old('nama_template') }}"
               required>
        @error('nama_template')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Gambar -->
    <div class="mb-3">
        <label class="form-label">Gambar</label>
        <input type="file"
               class="form-control @error('gambar') is-invalid @enderror"
               name="gambar"
               required>
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Doctype -->
    <div class="mb-3">
        <label class="form-label">Doctype</label>
        <input type="text"
               class="form-control @error('doctype') is-invalid @enderror"
               name="doctype"
               value="{{ old('doctype') }}"
               required>
        @error('doctype')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Kategori -->
    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select class="form-control @error('id_kategori') is-invalid @enderror"
                name="id_kategori" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategori as $k)
                <option value="{{ $k->id }}"
                    {{ old('id_kategori') == $k->id ? 'selected' : '' }}>
                    {{ $k->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('id_kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Admin -->
    <div class="mb-3">
        <label class="form-label">Admin</label>
        <select class="form-control @error('id_admin') is-invalid @enderror"
                name="id_admin" required>
            <option value="">-- Pilih Admin --</option>
            @foreach($admin as $a)
                <option value="{{ $a->id }}"
                    {{ old('id_admin') == $a->id ? 'selected' : '' }}>
                    {{ $a->nama_admin }}
                </option>
            @endforeach
        </select>
        @error('id_admin')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Link Canva -->
    <div class="mb-3">
        <label class="form-label">Link Canva</label>
        <input type="text"
               class="form-control @error('link_canva') is-invalid @enderror"
               name="link_canva"
               value="{{ old('link_canva') }}"
               placeholder="https://www.canva.com/..."
               required>
        @error('link_canva')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- BUTTON -->
    <div class="d-flex justify-content-between">
        <a href="{{ route('template.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>

        <button type="submit" class="btn btn-primary">
            <i class="fa fa-save"></i> Simpan
        </button>
    </div>

</form>

</div>

@endsection