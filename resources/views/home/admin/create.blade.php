@extends('layouts.master')
@section('content')

<h3 class="mb-4">
    <i class="fa fa-plus"></i> Tambah Admin
</h3>

<div class="card shadow-sm p-4">

    {{-- ALERT SUKSES --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Gagal menyimpan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<form action="{{ route('admin.store') }}" method="POST">
    @csrf

    <!-- Nama Admin -->
    <div class="mb-3">
        <label>Nama Admin</label>
        <input type="text"
               name="nama_admin"
               class="form-control @error('nama_admin') is-invalid @enderror"
               value="{{ old('nama_admin') }}"
               required>
        @error('nama_admin')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email -->
    <div class="mb-3">
        <label>Email</label>
        <input type="email"
               name="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email') }}"
               required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password -->
    <div class="mb-3">
        <label>Password</label>
        <input type="password"
               name="password"
               class="form-control @error('password') is-invalid @enderror"
               required>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Konfirmasi Password -->
    <div class="mb-3">
        <label>Konfirmasi Password</label>
        <input type="password"
               name="password_confirmation"
               class="form-control"
               required>
    </div>

    <!-- BUTTON -->
    <div class="d-flex justify-content-between">
        <a href="{{ route('admin.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>

        <button type="submit" class="btn btn-primary">
            <i class="fa fa-save"></i> Simpan
        </button>
    </div>

</form>

</div>

@endsection