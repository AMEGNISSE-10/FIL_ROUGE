

<?php $__env->startSection('title', 'Gestion des Services'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .admin-container {
        padding: 40px 0;
        background: #f8fafc;
        min-height: 100vh;
    }
    .page-header {
        margin-bottom: 30px;
    }
    .page-header h1 {
        font-size: 2rem;
        font-weight: 800;
        color: #1e293b;
        margin: 0;
    }
    .card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }
    .table-container {
        width: 100%;
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th {
        background: #f8fafc;
        padding: 15px 20px;
        text-align: left;
        font-size: 0.85rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        border-bottom: 1px solid #f1f5f9;
    }
    td {
        padding: 15px 20px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .service-title {
        font-weight: 600;
        color: #1e293b;
        text-decoration: none;
    }
    .service-title:hover { color: var(--primary-blue); }
    
    .actions {
        display: flex;
        gap: 10px;
    }
    .btn-icon {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        color: #64748b;
        transition: all 0.2s;
        background: white;
    }
    .btn-delete:hover {
        border-color: #ef4444;
        color: #ef4444;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-container">
    <div class="container" style="max-width: 1200px;">
        <div class="page-header">
            <h1>Services proposés</h1>
            <p style="color: #64748b; margin-top: 5px;">Gérer et modérer les services des prestataires</p>
        </div>

        <?php if(session('success')): ?>
            <div style="background: #f0fdf4; color: #16a34a; padding: 15px; border-radius: 12px; margin-bottom: 25px; border: 1px solid #bbf7d0;">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="card">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Prestataire</th>
                            <th>Prix</th>
                            <th>Publié le</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <a href="<?php echo e(route('services.show_public', $service->id)); ?>" target="_blank" class="service-title">
                                    <?php echo e($service->title); ?>

                                </a>
                                <div style="font-size: 0.8rem; color: #64748b;"><?php echo e($service->category); ?></div>
                            </td>
                            <td>
                                <div style="font-weight: 500;"><?php echo e($service->user->name); ?></div>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--accent-orange);">
                                    <?php echo e(number_format($service->price, 0, ',', ' ')); ?> XOF
                                </div>
                            </td>
                            <td style="color: #64748b; font-size: 0.9rem;">
                                <?php echo e($service->created_at->format('d/m/Y')); ?>

                            </td>
                            <td>
                                <div class="actions">
                                    <a href="<?php echo e(route('admin.services.edit', $service)); ?>" class="btn-icon" title="Modifier">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <form action="<?php echo e(route('admin.services.delete', $service)); ?>" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce service ?')" style="display:inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn-icon btn-delete" title="Supprimer">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2-2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div style="padding: 20px;">
                <?php echo e($services->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ADN GOLFE1\Desktop\FIL_ROUGE\resources\views/admin/services/index.blade.php ENDPATH**/ ?>