<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Teknisi | IT Helpdesk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body>

<nav class="navbar navbar-github py-3">
    <div class="container">
        <a class="navbar-brand fw-bold"
           href="{{ route('teknisi.daftar') }}">
            IT Support / Helpdesk
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-gold">
                {{ strtoupper(auth()->user()->role) }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-gold">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<main class="container py-5">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-gold fw-bold">
                Daftar Teknisi
            </h2>
            <p class="text-github-muted">
                Kelola data teknisi IT Support, keahlian khusus, dan kontak internal untuk mendukung layanan IT Helpdesk.
            </p>
        </div>

        @can('manage-teknisi')
            <a href="{{ route('teknisi.tambah') }}"
               class="btn btn-custom-gold">
                + Tambah Teknisi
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
                                <span class="badge badge-gold">
                                    {{ $item->keahlian }}
                                </span>
                            </td>

                            <td>{{ $item->kontak }}</td>
                            <td>{{ $item->deskripsi }}</td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    @can('update', $item)
                                        <a href="{{ route('teknisi.edit', $item) }}"
                                           class="btn btn-outline-gold btn-sm">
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
                                                    class="btn btn-danger btn-sm">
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

</main>

</body>
</html>