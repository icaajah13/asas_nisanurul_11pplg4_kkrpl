
@extends('layouts.app')

@section('title', 'About Jurusan PPLG')

@section('content')

<style>
    .about-page {
        min-height: 100vh;
        background: #ffdddd;
        padding: 35px 7%;
        color: #743b50;
    }

    .about-title {
        text-align: center;
        color: #bd145c;
        font-size: 30px;
        font-weight: bold;
        margin-bottom: 30px;
    }

    .about-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        display: flex;
        align-items: center;
        gap: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,.08);
        margin-bottom: 25px;
    }

    .about-card img {
        width: 40%;
        max-height: 280px;
        object-fit: cover;
        border-radius: 15px;
    }

    .about-text {
        flex: 1;
        line-height: 1.8;
        text-align: justify;
    }

    .about-text h2 {
        color: #bd145c;
        margin-bottom: 12px;
    }

    .facility {
        background: #f7b6c7;
        padding: 25px;
        border-radius: 18px;
        margin-bottom: 25px;
    }

    .facility h2 {
        color: #a20e4d;
        margin-bottom: 15px;
    }

    .facility ul {
        padding-left: 22px;
        line-height: 2;
    }

    .thanks {
        text-align: center;
        padding: 20px;
        font-weight: bold;
        color: #bd145c;
    }

    @media(max-width:700px) {
        .about-card {
            flex-direction: column;
        }

        .about-card img {
            width: 100%;
        }
    }
</style>

<div class="about-page">

    <h1 class="about-title">TENTANG JURUSAN PPLG</h1>

    <div class="about-card">
        <img src="{{ asset('images/about.jpeg') }}"
             alt="Jurusan PPLG">

        <div class="about-text">
            <h2>Apa Itu PPLG?</h2>

            <p>
                Pengembangan Perangkat Lunak dan Gim (PPLG)
                merupakan salah satu kompetensi keahlian di
                bidang teknologi informasi yang mempelajari
                proses pembuatan, pengembangan, pengujian,
                dan pemeliharaan perangkat lunak serta gim.
            </p>

            <p>
                Siswa jurusan PPLG mempelajari pemrograman,
                desain antarmuka pengguna (UI/UX), pengelolaan
                basis data, pengembangan aplikasi web dan
                mobile, serta pembuatan gim interaktif.
            </p>
        </div>
    </div>

    <div class="facility">
        <h2>FASILITAS JURUSAN</h2>

        <ul>
            <li>Laboratorium Komputer</li>
            <li>Laboratorium Pemrograman Web</li>
            <li>Laboratorium Pengembangan Gim</li>
            <li>Fasilitas Praktik Pembelajaran</li>
        </ul>
    </div>

    <div class="thanks">
        Terima kasih telah mengunjungi halaman About Jurusan PPLG.
    </div>

</div>

@endsection
