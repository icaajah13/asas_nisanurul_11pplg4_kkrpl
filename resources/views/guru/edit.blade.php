
@extends('layouts.app')

@section('title', 'Edit Data Guru')

@section('content')

<style>
    .edit-page {
        min-height: 100vh;
        background: #ffdddd;
        padding: 35px 20px;
        font-family: Arial, sans-serif;
        color: #b41458;
    }

    .edit-container {
        max-width: 650px;
        margin: auto;
    }

    .edit-title {
        text-align: center;
        font-size: 27px;
        font-weight: bold;
        font-style: italic;
        margin-bottom: 10px;
    }

    .edit-subtitle {
        text-align: center;
        margin-bottom: 30px;
        font-size: 14px;
    }

    .edit-card {
        background: #f7a6c8;
        border: 3px solid #c71960;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 4px 0 #c71960;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px;
        border: 2px solid #e78aaa;
        border-radius: 10px;
        outline: none;
        background: #fff0f4;
        color: #72103d;
        font-size: 13px;
    }

    .error {
        color: #a00036;
        font-size: 12px;
        margin-top: 5px;
    }

    .foto-guru {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 12px;
        border: 3px solid #c71960;
        margin-bottom: 10px;
    }

    .form-buttons {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 25px;
    }

    .btn-simpan,
    .btn-kembali {
        padding: 11px 22px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
        text-decoration: none;
        cursor: pointer;
        text-align: center;
    }

    .btn-simpan {
        background: #c71960;
        color: white;
        border: 2px solid #c71960;
    }

    .btn-kembali {
        background: white;
        color: #bd145c;
        border: 2px solid #c71960;
    }

    @media (max-width: 500px) {
        .form-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="edit-page">
    <div class="edit-container">

        <h1 class="edit-title">EDIT DATA GURU</h1>

        <p class="edit-subtitle">
            SMKN 4 Tasikmalaya - Jurusan PPLG
        </p>

        <div class="edit-card">

            <form action="{{ route('guru.update', $guru->id_guru) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nip">NIP</label>
                    <input type="text" id="nip" name="nip"
                        value="{{ old('nip', $guru->nip) }}">
                    @error('nip')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nama_guru">Nama Guru</label>
                    <input type="text" id="nama_guru" name="nama_guru"
                        value="{{ old('nama_guru', $guru->nama_guru) }}" required>
                    @error('nama_guru')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="id_mapel">Mata Pelajaran</label>
                    <select id="id_mapel" name="id_mapel" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>

                        @foreach($mapel as $item)
                            <option value="{{ $item->id_mapel }}"
                                {{ old('id_mapel', $guru->id_mapel) == $item->id_mapel ? 'selected' : '' }}>
                                {{ $item->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_mapel')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                        value="{{ old('email', $guru->email) }}">
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="no_hp">Nomor HP</label>
                    <input type="text" id="no_hp" name="no_hp"
                        value="{{ old('no_hp', $guru->no_hp) }}">
                    @error('no_hp')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Foto Guru Saat Ini</label>

                    @if($guru->foto)
                        <br>
                        <img
                            src="{{ asset('storage/' . $guru->foto) }}"
                            alt="Foto {{ $guru->nama_guru }}"
                            class="foto-guru"
                        >
                    @else
                        <p>Belum ada foto guru.</p>
                    @endif
                </div>

                <div class="form-group">
                    <label for="foto">Ganti Foto Guru</label>
                    <input
                        type="file"
                        id="foto"
                        name="foto"
                        accept="image/png,image/jpeg"
                    >
                    <small>Biarkan kosong jika tidak ingin mengganti foto.</small>
                    @error('foto')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-buttons">
                    <a href="{{ route('guru.index') }}" class="btn-kembali">
                        Kembali
                    </a>

                    <button type="submit" class="btn-simpan">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
