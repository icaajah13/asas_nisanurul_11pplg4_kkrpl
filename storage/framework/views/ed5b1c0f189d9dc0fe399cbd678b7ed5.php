


<?php $__env->startSection('title', 'Data Guru'); ?>

<?php $__env->startSection('content'); ?>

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

                <?php if(session('admin_logged_in')): ?>
                    <a href="<?php echo e(route('guru.create')); ?>" class="btn-tambah">
                        + Tambah Guru
                    </a>
                <?php endif; ?>
            </div>

            <?php if(session('success')): ?>
                <div class="success-message">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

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
                            <?php if(session('admin_logged_in')): ?>
                                <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $guru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($index + 1); ?></td>

                                <td>
                                    <?php if($item->foto): ?>
                                        <img
                                            src="<?php echo e(asset('storage/' . $item->foto)); ?>"
                                            alt="Foto <?php echo e($item->nama_guru); ?>"
                                            class="foto-guru"
                                        >
                                    <?php else: ?>
                                        <span class="foto-kosong">
                                            Belum ada foto
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td><?php echo e($item->nip ?? '-'); ?></td>
                                <td><?php echo e($item->nama_guru); ?></td>
                                <td><?php echo e($item->mapel->nama_mapel ?? '-'); ?></td>
                                <td><?php echo e($item->email ?? '-'); ?></td>
                                <td><?php echo e($item->no_hp ?? '-'); ?></td>

                                <?php if(session('admin_logged_in')): ?>
                                    <td>
                                        <a href="<?php echo e(route('guru.edit', $item->id_guru)); ?>"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="<?php echo e(route('guru.destroy', $item->id_guru)); ?>"
                                              method="POST"
                                              class="aksi-form"
                                              onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>

                                            <button type="submit" class="btn-hapus">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="<?php echo e(session('admin_logged_in') ? 8 : 7); ?>" class="empty-data">
                                    Belum ada data guru.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-nisa-laravel13\resources\views/guru/index.blade.php ENDPATH**/ ?>