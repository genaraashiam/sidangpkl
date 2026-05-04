@extends('layouts.master')

@section('content')

<h3 class="mb-4">Preview Template</h3>

<div class="card shadow-sm p-4">

    <!-- Judul -->
    <h4>{{ $template->nama_template }}</h4>

    <!-- Gambar Full -->
    <div class="text-center my-4">
        <img src="{{ asset('image/' . $template->gambar) }}"
             class="img-fluid rounded"
             style="max-height:500px;">
    </div>

    <!-- Deskripsi -->
    <p class="text-muted">
        {{ $template->deskripsi }}
    </p>

    <!-- Tombol -->
    <div class="mt-3">
        <a href="https://www.canva.com/id_id/contoh/EAHDIrBduTk-cokelat-kuning-ilustrasi-hari-kartini-twibbon/"
        target="_blank"
        class="btn btn-success">
        🚀 Gunakan di Canva
        </a>

        <a href="{{ route('template.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

</div>

@endsection
