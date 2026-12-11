<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Jurusan PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #ffdddd;
            color: #b41458;
        }

        .navbar {
            background: #f7b6c7;
            padding: 13px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 15px;
            font-weight: bold;
            font-style: italic;
        }

        .brand img {
            width: 55px;
            height: 55px;
            object-fit: contain;
            object-position: center;
            background: white;
            border-radius: 50%;
            padding: 2px;
            display: block;
            flex-shrink: 0;
        }

        .nav-links {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            background: #f8d1dc;
            color: #bd145c;
            padding: 7px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .nav-links a:hover {
            background: #c71960;
            color: white;
        }

        .nav-links .login-admin {
            background: white;
            color: #bd145c;
            border: 2px solid #bd145c;
        }

        .nav-links .login-admin:hover {
            background: #c71960;
            color: white;
        }

        .nav-links form {
            margin: 0;
        }

        .nav-links button {
            background: white;
            color: #bd145c;
            border: 2px solid #bd145c;
            padding: 7px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 35px 25px;
        }

        .welcome {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 35px;
        }

        .illustration {
            width: 220px;
            min-width: 220px;
            height: 170px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fff0f4;
            border: 3px solid #c71960;
            border-radius: 18px;
            box-shadow: 0 4px 0 #c71960;
            padding: 10px;
            overflow: hidden;
        }

        .illustration img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            border: none;
            border-radius: 10px;
        }

        .welcome h1 {
            font-size: 28px;
            font-style: italic;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .welcome p {
            font-size: 14px;
            font-weight: bold;
            font-style: italic;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            align-items: stretch;
        }

        .info-card {
            background: #f7a6c8;
            border: 3px solid #c71960;
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 4px 0 #c71960;
            position: relative;
            min-height: 260px;
            height: 100%;
        }

        .info-card h3 {
            font-size: 16px;
            margin-bottom: 15px;
        }

        .info-card p {
            font-size: 12px;
            line-height: 1.8;
            color: #72103d;
        }

        .facility-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .facility-item {
            background: #f7a6c8;
            border: 3px solid #c71960;
            border-radius: 15px;
            padding: 13px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 12px;
            font-weight: bold;
        }

        .facility-icon {
            font-size: 23px;
        }

        .closing {
            text-align: center;
            margin-top: 35px;
            font-size: 17px;
            font-weight: bold;
            font-style: italic;
        }

        @media (max-width: 650px) {
            .navbar {
                justify-content: center;
            }

            .welcome {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .illustration {
                width: 200px;
                min-width: 200px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="brand">
            <img src="<?php echo e(asset('images/logo-smk.png')); ?>"
                 alt="Logo SMKN 4 Tasikmalaya">
            SMKN 4 Tasikmalaya Jurusan PPLG
        </div>

        <div class="nav-links">
            <a href="<?php echo e(route('dashboard')); ?>">⌂ Dashboard</a>
            <a href="<?php echo e(route('guru.index')); ?>">▦ Data Guru</a>
            <a href="<?php echo e(route('about')); ?>">● About</a>

            <?php if(session('admin_logged_in')): ?>
                <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit">LOGOUT</button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login.admin')); ?>" class="login-admin">
                    LOGIN ADMIN
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="container">

        <section class="welcome">
            <div class="illustration">
                <img src="<?php echo e(asset('images/foto-pplg.jpg')); ?>"
                     alt="Foto Jurusan PPLG">
            </div>

            <div>
                <h1>
                    Selamat datang di jurusan PPLG
                    SMKN 4 Tasikmalaya
                </h1>

                <p>
                    Programming today<br>
                    innovative tomorrow
                </p>
            </div>
        </section>

        <section class="content-grid" id="tentang">

            <div class="info-card">
                <h3>💗 Tentang jurusan PPLG</h3>

                <p>
                    PPLG adalah singkata dari pengembangan
                    perangkat lunak dan gim , di jurusan ini
                    kita belajar tentang pengembangan aplikasi
                    seperti website , game , dan ngoding
                    serta dapat memperluas pengetahuan lebih
                    banyak di zaman teknologi terkini dan
                    canggih ini , cepat join sekarang!
                </p>
            </div>

            <div class="info-card">
                <h3>💗 Fasilitas jurusan</h3>

                <div class="facility-list">
                    <div class="facility-item">
                        <span class="facility-icon">💻</span>
                        Lab komputer lengkap
                    </div>

                    <div class="facility-item">
                        <span class="facility-icon">🌐</span>
                        Akses internet cepat
                    </div>

                    <div class="facility-item">
                        <span class="facility-icon">🖥️</span>
                        Software pengembangan
                    </div>
                </div>
            </div>

        </section>

        <div class="closing">
            Raih masa depan mu bersama teknologi!
        </div>

    </main>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-nisa-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>