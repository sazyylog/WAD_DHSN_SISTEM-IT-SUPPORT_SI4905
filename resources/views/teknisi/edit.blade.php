<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Teknisi | IT Helpdesk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body>

<nav class="navbar navbar-github py-3">
    <div class="container">
        <a class="navbar-brand fw-bold"
           href="{{ route('teknisi.daftar') }}">
            IT Support / Helpdesk
        </a>

        <a href="{{ route('teknisi.daftar') }}"
           class="btn btn-outline-gold">
            Kembali
        </a>
    </div>
</nav>

<main class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <h2 class="text-gold fw-bold">
                Edit Teknisi
            </h2>
            <p class="text-github-muted">
                Perbarui data teknisi
            </p>

            <div class="card-custom p-4">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('teknisi.update', $teknisi) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Teknisi</label>
                        <input type="text"
                               name="nama"
                               class="form-control form-control-github"
                               value="{{ old('nama', $teknisi->nama) }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keahlian Khusus</label>
                        <select name="keahlian"
                                class="form-select form-select-github"
                                required>
                            <option value="Network"
                                @selected(old('keahlian', $teknisi->keahlian) === 'Network')>
                                Network
                            </option>
                            <option value="Database"
                                @selected(old('keahlian', $teknisi->keahlian) === 'Database')>
                                Database
                            </option>
                            <option value="Hardware"
                                @selected(old('keahlian', $teknisi->keahlian) === 'Hardware')>
                                Hardware
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kontak Internal</label>
                        <input type="text"
                               name="kontak"
                               class="form-control form-control-github"
                               value="{{ old('kontak', $teknisi->kontak) }}"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Keterangan</label>
                        <textarea name="deskripsi"
                                  class="form-control form-control-github"
                                  rows="4">{{ old('deskripsi', $teknisi->deskripsi) }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit"
                                class="btn btn-custom-gold">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('teknisi.daftar') }}"
                           class="btn btn-outline-gold">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

</main>
</body>
</html>
