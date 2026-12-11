


<?php $__env->startSection('title', 'Edit Data Guru'); ?>

<?php $__env->startSection('content'); ?>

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

            <form action="<?php echo e(route('guru.update', $guru->id_guru)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="form-group">
                    <label for="nip">NIP</label>
                    <input type="text" id="nip" name="nip"
                        value="<?php echo e(old('nip', $guru->nip)); ?>">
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
                    <input type="text" id="nama_guru" name="nama_guru"
                        value="<?php echo e(old('nama_guru', $guru->nama_guru)); ?>" required>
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
                            <option value="<?php echo e($item->id_mapel); ?>"
                                <?php echo e(old('id_mapel', $guru->id_mapel) == $item->id_mapel ? 'selected' : ''); ?>>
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
                    <input type="email" id="email" name="email"
                        value="<?php echo e(old('email', $guru->email)); ?>">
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
                    <input type="text" id="no_hp" name="no_hp"
                        value="<?php echo e(old('no_hp', $guru->no_hp)); ?>">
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
                    <label>Foto Guru Saat Ini</label>

                    <?php if($guru->foto): ?>
                        <br>
                        <img
                            src="<?php echo e(asset('storage/' . $guru->foto)); ?>"
                            alt="Foto <?php echo e($guru->nama_guru); ?>"
                            class="foto-guru"
                        >
                    <?php else: ?>
                        <p>Belum ada foto guru.</p>
                    <?php endif; ?>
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
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-nisa-laravel13\resources\views/guru/edit.blade.php ENDPATH**/ ?>