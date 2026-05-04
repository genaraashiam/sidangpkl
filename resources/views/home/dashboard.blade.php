@extends('layouts.master')
@section('content')

<h3 class="mb-4">Dashboard</h3>

<div class="row g-3">

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Total Template</h6>
                <h3 class="text-primary">{{ $totalTemplate }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Total Kategori</h6>
                <h3 class="text-info">{{ $totalKategori }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Total Admin</h6>
                <h3 class="text-secondary">{{ $totalAdmin }}</h3>
            </div>
        </div>
    </div>

</div>

{{-- 🔥 TEMPLATE TERBARU --}}
<div class="card mt-4 shadow-sm border-0">
    <div class="card-body">
        <h5 class="mb-3">Template Terbaru</h5>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Template</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($templateTerbaru as $index => $t)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $t->nama_template }}</td>
                    <td>{{ $t->kategori->nama_kategori ?? '-' }}</td>
                    <td>
                        @if($t->tanggal_upload)
                            {{ \Carbon\Carbon::parse($t->tanggal_upload)->format('d-m-Y') }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 🔥 KATEGORI TERBANYAK --}}
<div class="card mt-4 shadow-sm border-0">
    <div class="card-body">
        <h5 class="mb-3">Kategori Terbanyak</h5>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Template</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoriTerbanyak as $index => $k)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $k->nama_kategori }}</td>
                    <td>{{ $k->templates_count }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection