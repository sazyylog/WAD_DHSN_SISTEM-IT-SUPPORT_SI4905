@extends('layouts.app')

@section('title', 'Tambah Teknisi | IT Helpdesk')
@section('menu-teknisi', 'active')
@section('topbar-title', 'Teknisi & Support Staff')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="text-gold fw-bold">Tambah Teknisi</h2>
                <p class="text-github-muted">
                    Tambahkan data teknisi baru
                </p>
            </div>

            <a href="{{ route('teknisi.daftar') }}"
               class="btn btn-outline-warning">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card-custom p-4">

            <form action="{{ route('teknisi.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Teknisi</label>

                    <input type="text"
                           id="nama"
                           name="nama"
                           class="form-control form-control-github"
                           value="{{ old('nama') }}"
                           maxlength="100"
                           required>
                </div>

                <div class="mb-3">
                    <label for="keahlian" class="form-label">Keahlian Khusus</label>

                    <select id="keahlian"
                            name="keahlian"
                            class="form-select form-select-github"
                            required>

                        <option value="">-- Pilih Keahlian --</option>

                        <option value="Network"
                            @selected(old('keahlian') === 'Network')>
                            Network
                        </option>

                        <option value="Database"
                            @selected(old('keahlian') === 'Database')>
                            Database
                        </option>

                        <option value="Hardware"
                            @selected(old('keahlian') === 'Hardware')>
                            Hardware
                        </option>

                    </select>
                </div>

                <div class="mb-3">
                    <label for="kontak" class="form-label">Kontak Internal</label>

                    <input type="text"
                           id="kontak"
                           name="kontak"
                           class="form-control form-control-github"
                           value="{{ old('kontak') }}"
                           placeholder="Contoh: Ext. 101"
                           maxlength="100"
                           required>
                </div>

                <div class="mb-4">
                    <label for="deskripsi" class="form-label">Keterangan</label>

                    <textarea id="deskripsi"
                              name="deskripsi"
                              class="form-control form-control-github"
                              maxlength="255"
                              rows="4">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-custom-gold">
                        <i class="bi bi-save me-1"></i>
                        Simpan Data
                    </button>

                    <a href="{{ route('teknisi.daftar') }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </div>
</div>

@endsection
