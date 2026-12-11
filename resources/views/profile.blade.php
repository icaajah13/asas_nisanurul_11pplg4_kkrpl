
@extends('layouts.app')

@section('title', 'Profil Pembuat')

@section('content')

<style>
    .profil-page {
        min-height: 100vh;
        background: #ffdddd;
        padding: 45px 20px;
        font-family: Arial, sans-serif;
    }

    .profil-card {
        max-width: 850px;
        margin: auto;
        background: white;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .profil-title {
        text-align: center;
        color: #bd145c;
        margin-bottom: 30px;
        font-size: 28px;
    }

    .profil-content {
        display: flex;
        align-items: center;
        gap: 30px;
        flex-wrap: wrap;
    }

    .profil-photo {
        width: 180px;
        height: 180px;
        border-radius: 15px;
        background: #f8d1dc;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #bd145c;
        font-weight: bold;
        object-fit: cover;
    }

    .profil-info {
        flex: 1;
        min-width: 220px;
        color: #444;
        line-height: 1.8;
    }

    .profil-info h2 {
        color: #bd145c;
        margin-bottom: 12px;
    }

    .profil-info p {
        margin: 8px 0;
    }

    .tentang {
        margin-top: 30px;
        padding: 20px;
        background: #fff0f4;
        border-radius: 12px;
        color: #444;
        line-height: 1.8;
    }

    .tentang h3 {
        color: #bd145c;
        margin-bottom: 10px;
    }

    .btn-edit {
        display: inline-block;
        margin-top: 25px;
        background: #bd145c;
        color: white;
        padding: 12px 25px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: bold;
    }

    .btn-edit:hover {
        background: #a5104f;
        color: white;
    }

    .success-message {
        background: #e1f5e5;
        color: #246b36;
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
</style>

<div class="profil-page">
    <div class="profil-card">

        <h1 class="profil-title">PROFIL PEMBUAT</h1>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="profil-content">

            @if($profil->foto)
                <img
                    src="{{ asset('storage/' . $profil->foto) }}"
                    class="profil-photo"
                    alt="Foto Pembuat">
            @else
                <div class="profil-photo">
                    Foto Pembuat
                </div>
            @endif

            <div class="profil-info">
                <h2>{{ $profil->nama }}</h2>
                <p><strong>Nama:</strong> {{ $profil->nama }}</p>
                <p><strong>Kelas:</strong> {{ $profil->kelas }}</p>
                <p><strong>Email:</strong> {{ $profil->email }}</p>
            </div>

        </div>

        <div class="tentang">
            <h3>TENTANG SAYA</h3>
            <p>{{ $profil->tentang }}</p>
        </div>

        <a href="{{ route('profile.edit') }}" class="btn-edit">
            ✎ EDIT PROFIL
        </a>

    </div>
</div>

@endsection
