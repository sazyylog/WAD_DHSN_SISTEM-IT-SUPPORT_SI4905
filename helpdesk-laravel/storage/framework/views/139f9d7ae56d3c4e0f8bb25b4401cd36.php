

<?php $__env->startSection('title', 'Status Layanan Eksternal - IT Helpdesk System'); ?>
<?php $__env->startSection('topbar-title', 'Modul Gangguan IT'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Status Layanan Infrastruktur Eksternal (<?php echo e($namaLayanan); ?>)</h2>
        <p class="text-muted mb-0">
            Status Global Saat Ini:
            <span class="badge <?php echo e($statusUmum === 'All Systems Operational' ? 'bg-success' : 'bg-warning text-dark'); ?> ms-1">
                <?php echo e($statusUmum); ?>

            </span>
        </p>
    </div>
    <a href="<?php echo e(route('gangguan.daftar')); ?>" class="btn btn-outline-secondary">
        Kembali ke Daftar Gangguan
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Komponen / Layanan Jaringan</th>
                        <th style="width: 220px;">Status Operasional</th>
                        <th style="width: 220px;">Terakhir Diperbarui</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $daftarKomponen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td class="fw-semibold"><?php echo e($item['name']); ?></td>
                            <td>
                                <?php if($item['status'] === 'operational'): ?>
                                    <span class="badge bg-success">Operational</span>
                                <?php elseif($item['status'] === 'under_maintenance'): ?>
                                    <span class="badge bg-warning text-dark">Maintenance</span>
                                <?php else: ?>
                                    <span class="badge bg-danger"><?php echo e(ucwords(str_replace('_', ' ', $item['status']))); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small">
                                <?php echo e(\Carbon\Carbon::parse($item['updated_at'])->format('d M Y, H:i')); ?> UTC
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Gagal memuat data status layanan dari API.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\circle9\helpdesk-laravel\resources\views/gangguan/status-layanan.blade.php ENDPATH**/ ?>