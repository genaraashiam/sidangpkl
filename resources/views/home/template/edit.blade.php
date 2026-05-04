@extends('layouts.master')
@section('content')

<h3 class="mb-4">Edit Template</h3>

<div class="card shadow-sm p-4">

<form action="{{ route('template.update', $template->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- Nama Template -->
    <div class="mb-3">
        <label class="form-label">Nama Template</label>
        <input type="text" class="form-control" name="nama_template"
               value="{{ $template->nama_template }}">
    </div>

    <!-- Doctype -->
    <div class="mb-3">
        <label class="form-label">Doctype</label>
        <input type="text" class="form-control" name="doctype"
               value="{{ $template->doctype }}">
    </div>

    <!-- Gambar -->
    <div class="mb-3">
        <label class="form-label">Gambar</label><br>
        <img src="{{ asset('image/' . $template->gambar) }}" width="100" class="mb-2">
        <input type="file" class="form-control" name="gambar">
        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
    </div>

    <!-- Kategori -->
    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select class="form-control" name="id_kategori">
            @foreach($kategori as $k)
                <option value="{{ $k->id }}"
                    {{ $template->id_kategori == $k->id ? 'selected' : '' }}>
                    {{ $k->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Admin -->
    <div class="mb-3">
        <label class="form-label">Admin</label>
        <select class="form-control" name="id_admin">
            @foreach($admin as $a)
                <option value="{{ $a->id }}"
                    {{ $template->id_admin == $a->id ? 'selected' : '' }}>
                    {{ $a->nama_admin }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Link Canva -->
    <div class="mb-3">
        <label class="form-label">Link Canva</label>
        <input type="text" class="form-control" name="link_canva"
               value="{{ $template->link_canva }}">
    </div>

    <!-- Button -->
    <button type="submit" class="btn btn-primary">simpan</button>
    <a href="{{ route('template.index') }}" class="btn btn-secondary">Kembali</a>

</form>

</div>

@endsection