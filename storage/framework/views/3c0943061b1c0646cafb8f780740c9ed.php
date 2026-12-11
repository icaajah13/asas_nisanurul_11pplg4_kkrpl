
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Jurusan PPLG'); ?></title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #ffdddd;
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
            background: white;
            border-radius: 50%;
            padding: 2px;
        }

        .nav-links {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            background: #f8d1dc;
            color: #bd145c;
            padding: 8px 15px;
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
            background: #bd145c;
            color: white;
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
                <a href="<?php echo e(route('profile.edit')); ?>">✎ Edit Profil</a>

                <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="login-admin"
                        style="padding: 8px 15px; border-radius: 20px; cursor: pointer; font-size: 12px; font-weight: bold;">
                        LOGOUT
                    </button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login.admin')); ?>" class="login-admin">
                    LOGIN ADMIN
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <?php echo $__env->yieldContent('content'); ?>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-nisa-laravel13\resources\views/layouts/app.blade.php ENDPATH**/ ?>