

<?php $__env->startSection('title', 'Tableau de bord Administrateur'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .admin-dashboard {
        padding: 40px 0;
        background: #f8fafc;
        min-height: 100vh;
    }

    .dashboard-header {
        margin-bottom: 40px;
    }

    .dashboard-header h1 {
        font-size: 2.2rem;
        font-weight: 800;
        color: #1e293b;
        margin: 0;
    }

    .dashboard-header p {
        color: #64748b;
        margin-top: 5px;
        font-size: 1.1rem;
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        border: 1px solid #f1f5f9;
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--primary-blue);
        margin: 10px 0;
        display: block;
    }

    .stat-details {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #f1f5f9;
    }

    .detail-item {
        font-size: 0.9rem;
        color: #64748b;
        display: flex;
        justify-content: space-between;
    }

    .detail-value {
        font-weight: 700;
        color: #1e293b;
    }

    /* Main Grid */
    .dashboard-main-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }

    @media (max-width: 1024px) {
        .dashboard-main-grid {
            grid-template-columns: 1fr;
        }
    }

    .dashboard-section {
        background: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        border: 1px solid #f1f5f9;
        margin-bottom: 30px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .section-header h2 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .view-all-btn {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--primary-blue);
        text-decoration: none;
    }

    .view-all-btn:hover {
        text-decoration: underline;
    }

    /* Data Tables/Lists */
    .data-item {
        display: flex;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .data-item:last-child {
        border-bottom: none;
    }

    .item-avatar {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-weight: 700;
        color: #64748b;
    }

    .item-info {
        flex: 1;
    }

    .item-name {
        font-weight: 600;
        color: #1e293b;
        margin: 0;
        font-size: 0.95rem;
    }

    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .badge-client { background: #e0f2fe; color: #0369a1; }
    .badge-prestataire { background: #fef3c7; color: #92400e; }

    /* Quick Links */
    .quick-links-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .quick-link-card {
        padding: 20px;
        background: #f8fafc;
        border-radius: 12px;
        text-decoration: none;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 15px;
        transition: all 0.2s;
        border: 1px solid #e2e8f0;
    }

    .quick-link-card:hover {
        background: white;
        border-color: var(--primary-blue);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transform: translateX(5px);
    }

    .quick-link-icon {
        width: 40px;
        height: 40px;
        background: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-blue);
        font-size: 1.2rem;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-dashboard">
    <div class="container" style="max-width: 1200px;">
        <div class="dashboard-header">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <h1>Tableau de bord</h1>
                    <p>Bienvenue sur l'espace d'administration NovaCom</p>
                </div>
                <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" style="background: none; border: 1px solid #e2e8f0; padding: 8px 16px; border-radius: 10px; color: #64748b; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 600;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-label">Utilisateurs</span>
                <span class="stat-number"><?php echo e($stats['total_users']); ?></span>
                <div class="stat-details">
                    <div class="detail-item">
                        <span>Clients (Annonceurs)</span>
                        <span class="detail-value"><?php echo e($stats['total_clients']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span>Prestataires</span>
                        <span class="detail-value"><?php echo e($stats['total_prestataires']); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <span class="stat-label">Offres de Missions</span>
                <span class="stat-number"><?php echo e($stats['total_offers']); ?></span>
                <div class="stat-details">
                    <div class="detail-item">
                        <span>Publiées par les clients</span>
                        <span class="detail-value"><?php echo e($stats['total_offers']); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <span class="stat-label">Services</span>
                <span class="stat-number"><?php echo e($stats['total_services']); ?></span>
                <div class="stat-details">
                    <div class="detail-item">
                        <span>Proposés par les prestataires</span>
                        <span class="detail-value"><?php echo e($stats['total_services']); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-main-grid">
            <div class="main-column">
                <!-- Derniers Inscrits -->
                <div class="dashboard-section">
                    <div class="section-header">
                        <h2>Derniers utilisateurs</h2>
                        <a href="<?php echo e(route('admin.users.index')); ?>" class="view-all-btn">Gérer tout</a>
                    </div>
                    <div class="data-list">
                        <?php $__currentLoopData = $recentUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="data-item">
                                <div class="item-avatar">
                                    <?php echo e(substr($user->name, 0, 1)); ?>

                                </div>
                                <div class="item-info">
                                    <p class="item-name"><?php echo e($user->name); ?></p>
                                    <p style="margin:0; font-size:0.85rem; color:#64748b;"><?php echo e($user->email); ?></p>
                                </div>
                                <span class="badge badge-<?php echo e($user->role); ?>"><?php echo e($user->role); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <!-- Dernières Offres -->
                <div class="dashboard-section">
                    <div class="section-header">
                        <h2>Dernières offres publiées</h2>
                        <a href="<?php echo e(route('admin.offers.index')); ?>" class="view-all-btn">Gérer tout</a>
                    </div>
                    <div class="data-list">
                        <?php $__currentLoopData = $recentOffers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="data-item">
                                <div class="item-info">
                                    <p class="item-name"><?php echo e($offer->title); ?></p>
                                    <p style="margin:0; font-size:0.85rem; color:#64748b;">Par <?php echo e($offer->user->name); ?> • <?php echo e(number_format($offer->budget, 0)); ?> XOF</p>
                                </div>
                                <span style="font-size: 0.8rem; color: #64748b;"><?php echo e($offer->created_at->diffForHumans()); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

            <div class="sidebar-column">
                <div class="dashboard-section">
                    <div class="section-header">
                        <h2>Actions rapides</h2>
                    </div>
                    <div class="quick-links-grid">
                        <a href="<?php echo e(route('admin.users.index')); ?>" class="quick-link-card">
                            <div class="quick-link-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </div>
                            <div class="quick-link-info">
                                <p style="margin:0; font-weight:600;">Utilisateurs</p>
                                <p style="margin:0; font-size:0.8rem; color:#64748b;">Gérer les comptes</p>
                            </div>
                        </a>
                        <a href="<?php echo e(route('admin.services.index')); ?>" class="quick-link-card">
                            <div class="quick-link-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                            </div>
                            <div class="quick-link-info">
                                <p style="margin:0; font-weight:600;">Services</p>
                                <p style="margin:0; font-size:0.8rem; color:#64748b;">Gérer les prestations</p>
                            </div>
                        </a>
                        <a href="<?php echo e(route('admin.offers.index')); ?>" class="quick-link-card">
                            <div class="quick-link-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                            </div>
                            <div class="quick-link-info">
                                <p style="margin:0; font-weight:600;">Offres</p>
                                <p style="margin:0; font-size:0.8rem; color:#64748b;">Modérer les missions</p>
                            </div>
                        </a>
                        <a href="<?php echo e(route('home')); ?>" class="quick-link-card" target="_blank">
                            <div class="quick-link-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                            </div>
                            <div class="quick-link-info">
                                <p style="margin:0; font-weight:600;">Voir le site</p>
                                <p style="margin:0; font-size:0.8rem; color:#64748b;">Aller sur la home</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ADN GOLFE1\Desktop\FIL_ROUGE\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>