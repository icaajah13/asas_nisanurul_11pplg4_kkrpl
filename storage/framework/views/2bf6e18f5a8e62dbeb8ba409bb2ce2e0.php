


<?php $__env->startSection('title', 'Ubah Profil Pembuat'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .edit-page {
        min-height: 100vh;
        background: #ffdddd;
        padding: 45px 20px;
        font-family: Arial, sans-serif;
    }

    .edit-card {
        max-width: 750px;
        margin: auto;
        background: white;
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .edit-title {
        text-align: center;
        color: #bd145c;
        margin-bottom: 30px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        color: #bd145c;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #f0b4c7;
        border-radius: 10px;
        font-size: 14px;
        outline: none;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #bd145c;
    }

    .foto-preview {
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: 15px;
        margin-bottom: 12px;
        background: #f8d1dc;
    }

    .btn-simpan {
        background: #bd145c;
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 20px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-batal {
        background: #f8d1dc;
        color: #bd145c;
        padding: 12px 25px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: bold;
        display: inline-block;
    }

    .error {
        color: red;
        font-size: 13px;
        margin-top: 5px;
    }
</style>

<div class="edit-page">
    <div class="edit-card">

        <h1 class="edit-title">UBAH PROFIL PEMBUAT</h1>

        <?php if($errors->any()): ?>
            <div class="error">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('profile.update')); ?>"
              method="POST"
              enctype="multipart/form-data">

            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="form-group">
                <label>Foto Profil</label><br>

                <?php if($profil->foto): ?>
                    <img
                        src="<?php echo e(asset('storage/' . $profil->foto)); ?>"
                        class="foto-preview"
                        alt="Foto Profil">
                <?php endif; ?>

                <input type="file" name="foto" accept="image/*">
            </div>

            <div class="form-group">
                <label>Nama Pembuat</label>
                <input type="text" name="nama"
                       value="<?php echo e(old('nama', $profil->nama)); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas"
                       value="<?php echo e(old('kelas', $profil->kelas)); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       value="<?php echo e(old('email', $profil->email)); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Tentang Saya</label>
                <textarea name="tentang" rows="5"><?php echo e(old('tentang', $profil->tentang)); ?></textarea>
            </div>

            <button type="submit" class="btn-simpan">
                SIMPAN PERUBAHAN
            </button>

            <a href="<?php echo e(route('about')); ?>" class="btn-batal">
                BATAL
            </a>

        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-nisa-laravel13\resources\views/profile-edit.blade.php ENDPATH**/ ?>