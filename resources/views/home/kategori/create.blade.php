@extends('layouts.master')

@section('content')

<h3 class="mb-4">
    <i class="fa-solid fa-folder-plus"></i> Tambah Kategori
</h3>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">
                    <i class="fa-solid fa-tag"></i> Nama Kategori
                </label>
                <input type="text"
                       name="nama_kategori"
                       class="form-control"
                       placeholder="Masukkan nama kategori"
                       required>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save"></i> Simpan
            </button>

            <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>

        </form>

    </div>
</div>

@endsection