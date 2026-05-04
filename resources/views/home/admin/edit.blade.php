@extends('layouts.master')
@section('content')

<h3 class="mb-4">
    <i class="fa fa-edit"></i> Edit Admin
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
            <strong>Gagal update!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<form action="{{ route('admin.update', $admin->id) }}" method="POST">
    @csrf
    @method('PUT')

    <!-- Nama Admin -->
    <div class="mb-3">
        <label>Nama Admin</label>
        <input type="text"
               name="nama_admin"
               class="form-control @error('nama_admin') is-invalid @enderror"
               value="{{ old('nama_admin', $admin->nama_admin) }}"
               required>
        @error('nama_admin')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email (TIDAK BISA DIUBAH) -->
    <div class="mb-3">
        <label>Email</label>
        <input type="email"
               class="form-control"
               value="{{ $admin->email }}"
               readonly>
    </div>

    <!-- Password (Opsional) -->
    <div class="mb-3">
        <label>Password (kosongkan jika tidak diubah)</label>
        <input type="password"
               name="password"
               class="form-control @error('password') is-invalid @enderror">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- BUTTON -->
    <div class="d-flex justify-content-between">
        <a href="{{ route('admin.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>

        <button type="submit" class="btn btn-primary">
            <i class="fa fa-save"></i> Update
        </button>
    </div>

</form>

</div>

@endsection