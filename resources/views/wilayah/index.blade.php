@extends('layouts.app')

@section('title', 'Data Wilayah - Knowledge Base & FAQ')
@section('topbar-title', 'Modul Knowledge Base & FAQ')
@section('menu-faq', 'active')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Daftar Provinsi Indonesia</h2>
        <p class="text-github-muted mb-0">Data diambil langsung dari API publik Wilayah Indonesia.
            Total: {{ count($provinsi) }} provinsi.</p>
    </div>
    <a href="{{ route('faq.daftar') }}" class="btn btn-outline-warning">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke FAQ
    </a>
</div>

<div class="card card-custom shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-github align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="ps-4">No</th>
                        <th scope="col">Kode</th>
                        <th scope="col">Nama Provinsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($provinsi as $item)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $loop->iteration }}</td>
                        <td class="text-github-muted">{{ $item['id'] }}</td>
                        <td class="fw-bold text-gold">{{ $item['name'] }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-github-muted">
                            Data provinsi tidak tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection