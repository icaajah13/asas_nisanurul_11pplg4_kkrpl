
@extends('layouts.app')

@section('title', 'Data Guru')

@section('content')

<style>
    body {
        background: #ffdddd;
        font-family: Arial, sans-serif;
        color: #b41458;
    }

    .guru-page {
        min-height: 100vh;
        background: #ffdddd;
        padding: 35px 25px;
    }

    .guru-container {
        max-width: 1100px;
        margin: auto;
    }

    .guru-title {
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        font-style: italic;
        margin-bottom: 10px;
    }

    .guru-subtitle {
        text-align: center;
        font-size: 14px;
        margin-bottom: 30px;
    }

    .guru-card {
        background: #f7a6c8;
        border: 3px solid #c71960;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 4px 0 #c71960;
    }

    .guru-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .guru-header h3 {
        font-size: 18px;
        margin: 0;
    }

    .btn-tambah {
        display: inline-block;
        background: white;
        color: #bd145c;
        padding: 10px 18px;
        border-radius: 20px;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
        border: 2px solid #c71960;
    }

    .btn-tambah:hover {
        background: #c71960;
        color: white;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff0f4;
        border-radius: 12px;
        overflow: hidden;
    }

    th {
        background: #c71960;
        color: white;
        padding: 14px 10px;
        font-size: 13px;
        text-align: center;
    }

    td {
        padding: 13px 10px;
        border-bottom: 1px solid #f0a0bd;
        font-size: 12px;
        color: #72103d;
        text-align: center;
    }

    tbody tr:nth-child(even) {
        background: #fce0e9;
    }

    .foto-guru {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 10px;
        border: 2px solid #c71960;
    }

    .foto-kosong {
        font-size: 11px;
        color: #bd145c;
    }

    .empty-data {
        padding: 25px;
        font-weight: bold;
        color: #bd145c;
    }

    .success-message {
        background: #fff0f4;
        color: #bd145c;
        border: 2px solid #c71960;
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .btn-edit,
    .btn-hapus {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 15px;
        text-decoration: none;
        font-size: 11px;
        font-weight: bold;
        border: none;
        cursor: pointer;
        margin: 2px;
    }

    .btn-edit {
        background: #fff;
        color: #bd145c;
        border: 1px solid #c71960;
    }

    .btn-hapus {
        background: #c71960;
        color: white;
    }

    .aksi-form {
        display: inline;
    }

    @media (max-width: 650px) {
        .guru-page {
            padding: 25px 12px;
        }

        .guru-card {
            padding: 15px;
        }

        .guru-title {
            font-size: 23px;
        }
    }
</style>

<div class="guru-page">
    <div class="guru-container">

        <h1 class="guru-title">DATA GURU JURUSAN PPLG</h1>

        <p class="guru-subtitle">
            SMKN 4 Tasikmalaya
        </p>

        <div class="guru-card">

            <div class="guru-header">
                <h3>💗 Daftar Guru PPLG</h3>

                @if(session('admin_logged_in'))
                    <a href="{{ route('guru.create') }}" class="btn-tambah">
                        + Tambah Guru
                    </a>
                @endif
            </div>

            @if(session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>NIP</th>
                            <th>Nama Guru</th>
                            <th>Mata Pelajaran</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            @if(session('admin_logged_in'))
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($guru as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    @if($item->foto)
                                        <img
                                            src="{{ asset('storage/' . $item->foto) }}"
                                            alt="Foto {{ $item->nama_guru }}"
                                            class="foto-guru"
                                        >
                                    @else
                                        <span class="foto-kosong">
                                            Belum ada foto
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $item->nip ?? '-' }}</td>
                                <td>{{ $item->nama_guru }}</td>
                                <td>{{ $item->mapel->nama_mapel ?? '-' }}</td>
                                <td>{{ $item->email ?? '-' }}</td>
                                <td>{{ $item->no_hp ?? '-' }}</td>

                                @if(session('admin_logged_in'))
                                    <td>
                                        <a href="{{ route('guru.edit', $item->id_guru) }}"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('guru.destroy', $item->id_guru) }}"
                                              method="POST"
                                              class="aksi-form"
                                              onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-hapus">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ session('admin_logged_in') ? 8 : 7 }}" class="empty-data">
                                    Belum ada data guru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

@endsection
