

<?php $__env->startSection('styles'); ?>
<style>
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        border-left: 5px solid var(--primary-blue);
        animation: slideInLeft 0.6s ease-out;
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }
    .stat-card.orange {
        border-left-color: var(--accent-orange);
        animation: slideInRight 0.6s ease-out;
    }
    .stat-card.blue {
        border-left-color: var(--primary-blue);
    }
    .stat-card h3 {
        font-size: 2.5rem;
        color: var(--primary-blue);
        margin: 10px 0;
        transition: 0.3s ease;
    }
    .stat-card.orange h3 {
        color: var(--accent-orange);
    }
    .stat-card.blue h3 {
        color: var(--primary-blue);
    }
    .stat-label {
        font-size: 0.9rem;
        color: #666;
    }

    /* Horizontal Layout for Projects */
    .dashboard-sections {
        display: flex;
        flex-direction: column;
        gap: 40px;
    }

    .projects-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .project-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border-top: 4px solid var(--primary-blue);
        animation: fadeIn 0.5s ease-out;
    }

    .project-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .project-card h4 {
        margin-bottom: 10px;
        color: var(--primary-blue);
        font-size: 1.1rem;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .status-published { background: #e3f2fd; color: #1976d2; }
    .status-active { background: #e8f5e9; color: #388e3c; }
    .status-completed { background: #f3e5f5; color: #7b1fa2; }
    .status-pending { background: #fff3e0; color: #f57c00; }

    .quick-actions-bar {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 20px;
        padding: 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        align-items: center;
        justify-content: space-between;
    }

    @media (max-width: 768px) {
        .dashboard-grid { grid-template-columns: 1fr; }
        .dashboard-sections { flex-direction: column; }
        .dashboard-sections aside { width: 100% !important; order: 2; }
        .dashboard-sections section { width: 100% !important; order: 1; }
        .quick-actions-bar { flex-direction: column; align-items: stretch; text-align: center; }
        .quick-actions-bar div { justify-content: center; margin-top: 10px; }
        h1 { font-size: 1.5rem !important; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container" style="padding-top: 40px; padding-bottom: 60px;">
    <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 40px;">
        <?php if(Auth::user()->profile && Auth::user()->profile->profile_image): ?>
            <img src="<?php echo e(asset('storage/' . Auth::user()->profile->profile_image)); ?>" alt="<?php echo e(Auth::user()->name); ?>" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 4px solid white; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        <?php else: ?>
            <div style="width: 80px; height: 80px; border-radius: 50%; background: #eef2f7; display: flex; align-items: center; justify-content: center; border: 4px solid white; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--primary-blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
        <?php endif; ?>
        <div>
            <h1 style="font-weight: 700; margin: 0;">Bienvenue sur votre tableau de bord, <?php echo e(Auth::user()->name); ?> !</h1>
            <p style="color: #666; font-weight: 500; margin: 5px 0 0;">Gérez vos projets et vos offres</p>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="dashboard-grid">
        <div class="stat-card blue">
            <div class="stat-label">Offres Publiées</div>
            <h3><?php echo e($stats['offers_count'] ?? 0); ?></h3>
        </div>

        <div class="stat-card orange">
            <div class="stat-label">Prestataires Favoris</div>
            <h3><?php echo e($stats['favorites_count'] ?? 0); ?></h3>
        </div>

        <div class="stat-card blue">
            <div class="stat-label">Projets Terminés</div>
            <h3><?php echo e($stats['completed_projects_count'] ?? 0); ?></h3>
        </div>

        <div class="stat-card orange">
            <div class="stat-label">Budget Restant</div>
            <h3><?php echo e($stats['remaining_budget'] ?? 0); ?> XOF</h3>
        </div>
    </div>

    <div class="dashboard-sections">
        <!-- Mes Offres (Horizontal Grid) -->
        <section>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-weight: 700; color: #333;">Mes Offres & Projets</h3>
                <a href="<?php echo e(route('client.offers.create')); ?>" class="btn btn-primary">+ Nouvelle Offre</a>
            </div>

            <div class="projects-grid">
                <?php $__empty_1 = true; $__currentLoopData = Auth::user()->offers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="project-card">
                        <?php if($offer->offer_image): ?>
                            <div style="height: 100px; margin: -20px -20px 15px -20px; border-radius: 12px 12px 0 0; overflow: hidden;">
                                <img src="<?php echo e(asset('storage/' . $offer->offer_image)); ?>" alt="<?php echo e($offer->title); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        <?php else: ?>
                            <div style="height: 10px; margin: -20px -20px 15px -20px; background: var(--primary-blue); border-radius: 12px 12px 0 0;"></div>
                        <?php endif; ?>
                        <h4><?php echo e($offer->title); ?></h4>
                        <p style="color: #666; font-size: 0.9rem; margin-bottom: 15px;">
                            <?php echo e(Str::limit($offer->description, 80)); ?>

                        </p>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                            <span class="status-badge status-<?php echo e(strtolower($offer->status)); ?>">
                                <?php if(in_array(strtolower($offer->status), ['active', 'published'])): ?>
                                    Publiée
                                <?php elseif(strtolower($offer->status) === 'pending'): ?>
                                    En attente
                                <?php elseif(strtolower($offer->status) === 'completed'): ?>
                                    Terminée
                                <?php else: ?>
                                    <?php echo e(ucfirst($offer->status)); ?>

                                <?php endif; ?>
                            </span>
                            <span style="font-size: 0.85rem; color: #888;">
                                <?php echo e($offer->created_at->format('d/m/Y')); ?>

                            </span>
                        </div>
                        <div style="padding-top: 15px; border-top: 1px solid #eee;">
                            <a href="#" style="text-decoration: none; color: var(--primary-blue); font-weight: 600; font-size: 0.9rem;">Gérer ></a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="project-card" style="grid-column: 1 / -1; text-align: center; padding: 40px; border-top: none; border: 2px dashed #ddd;">
                        <p style="color: #888; margin-bottom: 15px;">Vous n'avez aucune offre active pour le moment.</p>
                        <a href="<?php echo e(route('client.offers.create')); ?>" class="btn btn-orange">Publier ma première offre</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <div style="text-align: center; margin-top: 25px;">
                <a href="<?php echo e(route('client.offers.index')); ?>" class="btn btn-outline">Voir l'historique complet</a>
            </div>
        </section>

        <!-- Actions Rapides Bar -->
        <section class="quick-actions-bar">
            <h4 style="margin: 0; font-weight: 600;">Accès Rapide :</h4>
                <a href="<?php echo e(route('services.public_search')); ?>" class="btn btn-outline">
                    Trouver un prestataire
                </a>
                <a href="<?php echo e(route('client.messages.index')); ?>" class="btn btn-outline">
                    Messages
                </a>
                <a href="<?php echo e(route('client.profile.show')); ?>" class="btn btn-outline">
                    Mon Profil
                </a>
        </section>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ADN GOLFE1\Desktop\FIL_ROUGE\resources\views/dashboard-client.blade.php ENDPATH**/ ?>