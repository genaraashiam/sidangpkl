@extends('layouts.master')

@section('content')

<div class="container-fluid">

    <!-- Judul -->
    <h3 class="mb-4">
        <i class="fa fa-edit"></i> Edit Kategori
    </h3>

    <!-- Card -->
    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Input -->
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fa fa-tag me-1"></i> Nama Kategori
                    </label>
                    <input type="text"
                           name="nama_kategori"
                           value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                           class="form-control"
                           placeholder="Masukkan nama kategori"
                           required>
                </div>

                <!-- Button -->
                <div class="d-flex justify-content-between">

                    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i> Update
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection