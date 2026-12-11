


<?php $__env->startSection('title', 'Tambah Guru'); ?>

<?php $__env->startSection('content'); ?>

<style>
    body {
        background: #ffdddd;
        font-family: Arial, sans-serif;
        color: #b41458;
    }

    .form-page {
        min-height: 100vh;
        background: #ffdddd;
        padding: 35px 20px;
    }

    .form-container {
        max-width: 650px;
        margin: auto;
    }

    .form-title {
        text-align: center;
        font-size: 27px;
        font-weight: bold;
        font-style: italic;
        margin-bottom: 10px;
    }

    .form-subtitle {
        text-align: center;
        margin-bottom: 30px;
        font-size: 14px;
    }

    .form-card {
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

    .form-group input:focus,
    .form-group select:focus {
        border-color: #c71960;
    }

    .error {
        color: #a00036;
        font-size: 12px;
        margin-top: 5px;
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

    .btn-simpan:hover {
        background: #a91450;
    }

    .btn-kembali:hover {
        background: #f8d1dc;
    }

    @media (max-width: 500px) {
        .form-card {
            padding: 18px;
        }

        .form-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="form-page">
    <div class="form-container">

        <h1 class="form-title">TAMBAH DATA GURU</h1>

        <p class="form-subtitle">
            SMKN 4 Tasikmalaya - Jurusan PPLG
        </p>

        <div class="form-card">

            <form action="<?php echo e(route('guru.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="nip">NIP</label>
                    <input
                        type="text"
                        id="nip"
                        name="nip"
                        value="<?php echo e(old('nip')); ?>"
                        placeholder="Masukkan NIP guru"
                    >
                    <?php $__errorArgs = ['nip'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label for="nama_guru">Nama Guru</label>
                    <input
                        type="text"
                        id="nama_guru"
                        name="nama_guru"
                        value="<?php echo e(old('nama_guru')); ?>"
                        placeholder="Masukkan nama guru"
                        required
                    >
                    <?php $__errorArgs = ['nama_guru'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label for="id_mapel">Mata Pelajaran</label>
                    <select id="id_mapel" name="id_mapel" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>

                        <?php $__currentLoopData = $mapel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option
                                value="<?php echo e($item->id_mapel); ?>"
                                <?php echo e(old('id_mapel') == $item->id_mapel ? 'selected' : ''); ?>

                            >
                                <?php echo e($item->nama_mapel); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['id_mapel'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?php echo e(old('email')); ?>"
                        placeholder="Masukkan email guru"
                    >
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label for="no_hp">Nomor HP</label>
                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        value="<?php echo e(old('no_hp')); ?>"
                        placeholder="Masukkan nomor HP"
                    >
                    <?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label for="foto">Foto Guru</label>
                    <input
                        type="file"
                        id="foto"
                        name="foto"
                        accept="image/png,image/jpeg"
                    >
                    <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-buttons">
                    <a href="<?php echo e(route('guru.index')); ?>" class="btn-kembali">
                        Kembali
                    </a>

                    <button type="submit" class="btn-simpan">
                        Simpan Data
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-nisa-laravel13\resources\views/guru/create.blade.php ENDPATH**/ ?>