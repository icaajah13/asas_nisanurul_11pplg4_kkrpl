
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #ffdddd;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #bd145c;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
            font-size: 13px;
        }

        label {
            display: block;
            color: #bd145c;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e6a5ba;
            border-radius: 10px;
            margin-bottom: 18px;
            outline: none;
        }

        input:focus {
            border-color: #bd145c;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 20px;
            background: #bd145c;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #a5104f;
        }

        .error {
            background: #ffe3e3;
            color: #b00020;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #bd145c;
            text-decoration: none;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <h1>LOGIN ADMIN</h1>
        <p class="subtitle">SMKN 4 Tasikmalaya Jurusan PPLG</p>

        <?php if(session('error')): ?>
            <div class="error"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="error">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('login.admin.proses')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <label>Email Admin</label>
            <input type="email" name="email"
                   value="<?php echo e(old('email')); ?>"
                   placeholder="Masukkan email admin" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Masukkan password" required>

            <button type="submit">MASUK</button>
        </form>

        <a href="<?php echo e(route('dashboard')); ?>" class="back">
            ← Kembali ke Dashboard
        </a>

    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-nisa-laravel13\resources\views/login-admin.blade.php ENDPATH**/ ?>