@extends('layouts.app')

@section('title', 'Daftar Teknisi | IT Helpdesk')
@section('menu-teknisi', 'active')
@section('topbar-title', 'Teknisi & Support Staff')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="text-gold fw-bold">Daftar Teknisi</h2>
        <p class="text-github-muted">
            Kelola data teknisi IT Support, keahlian khusus, dan kontak internal untuk mendukung layanan IT Helpdesk.
        </p>
    </div>

    @can('manage-teknisi')
        <a href="{{ route('teknisi.tambah') }}"
           class="btn btn-custom-gold">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Teknisi
        </a>
    @endcan
</div>

<div class="card-custom">
    <div class="table-responsive">
        <table class="table table-github align-middle mb-0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Keahlian</th>
                    <th>Kontak</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($teknisi as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->nama }}</td>

                        <td>
                            <span class="badge bg-dark border border-secondary text-gold">
                                {{ $item->keahlian }}
                            </span>
                        </td>

                        <td>{{ $item->kontak }}</td>
                        <td>{{ $item->deskripsi ?? '-' }}</td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">

                                @can('update', $item)
                                    <a href="{{ route('teknisi.edit', $item) }}"
                                       class="btn btn-outline-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>
                                @endcan

                                @can('delete', $item)
                                    <form action="{{ route('teknisi.destroy', $item) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus teknisi ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                @endcan

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"
                            class="text-center text-github-muted py-4">
                            Belum ada data teknisi yang terdaftar dalam sistem.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@endsection
