



<?php $__env->startSection('title', 'Mes Offres | NovaCom'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .page-header {
        margin-bottom: 40px;
        text-align: center;
        padding-bottom: 30px;
        border-bottom: 1px solid #eee;
    }
    
    .page-title {
        color: var(--primary-blue);
        font-weight: 800;
        margin-bottom: 10px;
        font-size: 2.2rem;
    }
    
    .stats-summary {
        display: inline-block;
        background: white;
        padding: 10px 25px;
        border-radius: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-top: 15px;
        font-weight: 600;
        color: #555;
    }
    
    .stats-count {
        color: var(--accent-orange);
        font-size: 1.2rem;
        font-weight: 800;
    }

    .offers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 25px;
    }

    .offer-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border: none;
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
        top: 0;
    }

    .offer-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.1);
    }
    
    .card-top-border {
        height: 5px;
        background: linear-gradient(90deg, var(--primary-blue), var(--accent-orange));
    }

    .offer-image {
        height: 180px;
        width: 100%;
        object-fit: cover;
        background-color: #f8f9fa;
    }
    
    .no-image-placeholder {
        height: 180px;
        width: 100%;
        background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #bcccdc;
        font-size: 3rem;
    }

    .offer-body {
        padding: 25px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .offer-status {
        position: absolute;
        top: 20px;
        right: 20px;
        background: rgba(255, 255, 255, 0.95);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        z-index: 2;
        color: var(--primary-blue);
    }

    .offer-title {
        font-size: 1.25rem;
        color: #333;
        font-weight: 700;
        margin-bottom: 15px;
        line-height: 1.4;
    }

    .offer-excerpt {
        color: #666;
        font-size: 0.95rem;
        margin-bottom: 20px;
        line-height: 1.6;
    }
    
    .offer-meta {
        margin-top: auto;
        padding-top: 15px;
        border-top: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.85rem;
        color: #888;
    }
    
    .btn-create-floating {
        position: fixed;
        bottom: 40px;
        right: 40px;
        background: var(--accent-orange);
        color: white;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        box-shadow: 0 4px 15px rgba(255, 107, 0, 0.4);
        transition: all 0.3s ease;
        z-index: 100;
        text-decoration: none;
    }
    
    .btn-create-floating:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(255, 107, 0, 0.5);
        color: white;
    }

    .actions-bar {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 30px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.03);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    @media(max-width: 768px) {
        .actions-bar {
            flex-direction: column;
            gap: 15px;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<main class="container" style="padding-top: 40px; padding-bottom: 60px;">
    
    <div class="page-header">
        <h1 class="page-title">Mes Offres & Projets</h1>
        <div class="stats-summary">
            Vous avez publié <span class="stats-count"><?php echo e($offers->total()); ?></span> offre(s) au total
        </div>
    </div>
    
    <div class="actions-bar">
        <form action="<?php echo e(route('client.offers.index')); ?>" method="GET" style="flex-grow: 1; max-width: 400px; display: flex; gap: 10px;">
            <input type="text" name="search" placeholder="Rechercher dans mes offres..." class="form-control" style="border-radius: 8px; border: 1px solid #ddd; padding: 10px;">
            <button type="submit" class="btn btn-outline" style="border: 1px solid #ddd;">Rechercher</button>
        </form>
        
        <a href="<?php echo e(route('client.offers.create')); ?>" class="btn btn-primary" style="padding: 10px 25px; border-radius: 8px; font-weight: 600;">
            + Nouvelle Offre
        </a>
    </div>

    <?php if(session('success')): ?>
        <div style="background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 8px; margin-bottom: 30px; border-left: 5px solid #2e7d32; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="offers-grid">
        <?php $__empty_1 = true; $__currentLoopData = $offers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="offer-card">
                <div class="card-top-border"></div>
                <!-- Traduction 'active' -> 'Publiée', sinon affiche le statut tel quel -->
                <div class="offer-status">
                    <?php if(in_array(strtolower($offer->status), ['active', 'published'])): ?>
                        Publiée
                    <?php elseif(strtolower($offer->status) === 'pending'): ?>
                        En attente
                    <?php elseif(strtolower($offer->status) === 'completed'): ?>
                        Terminée
                    <?php else: ?>
                        <?php echo e(ucfirst($offer->status)); ?>

                    <?php endif; ?>
                </div>
                
                <?php if($offer->offer_image): ?>
                    <img src="<?php echo e(asset('storage/' . $offer->offer_image)); ?>" class="offer-image" alt="<?php echo e($offer->title); ?>">
                <?php else: ?>
                    <div class="no-image-placeholder">
                        Offre
                    </div>
                <?php endif; ?>
                
                <div class="offer-body">
                    <h5 class="offer-title"><?php echo e($offer->title); ?></h5>
                    <p class="offer-excerpt"><?php echo e(Str::limit($offer->description, 90)); ?></p>
                    
                    <div class="offer-meta">
                        <span><?php echo e($offer->created_at->format('d/m/Y')); ?></span>
                        <span><?php echo e($offer->reviews_count); ?> avis</span>
                    </div>
                    
                    <div style="margin-top: 20px; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;">
                        <a href="<?php echo e(route('client.offers.show', $offer->id)); ?>" class="btn" style="background: #f0f4f8; color: var(--primary-blue); text-align: center; border-radius: 6px; padding: 8px; font-weight: 600; text-decoration: none;">Voir</a>
                        <a href="<?php echo e(route('client.offers.edit', $offer->id)); ?>" class="btn" style="background: #fff3e0; color: var(--accent-orange); text-align: center; border-radius: 6px; padding: 8px; font-weight: 600; text-decoration: none;">Modifier</a>
                        <form action="<?php echo e(route('client.offers.destroy', $offer->id)); ?>" method="POST" style="margin: 0;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn" style="width: 100%; background: #ffebee; color: #e74c3c; border: none; border-radius: 6px; padding: 8px; font-weight: 600; cursor: pointer;" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette offre ?');">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 80px 20px; background: white; border-radius: 15px; display: flex; flex-direction: column; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <div style="font-size: 4rem; margin-bottom: 20px;">Vide</div>
                <h3 style="margin-bottom: 10px; color: #333;">Aucune offre publiée</h3>
                <p style="color: #666; max-width: 500px; margin-bottom: 30px;">C'est le moment de lancer votre premier projet ! Décrivez votre besoin et trouvez le prestataire idéal.</p>
                <a href="<?php echo e(route('client.offers.create')); ?>" class="btn btn-primary" style="padding: 12px 30px; font-size: 1.1rem;">Publier ma première offre</a>
            </div>
        <?php endif; ?>
    </div>

    <?php if($offers->hasPages()): ?>
        <div style="margin-top: 50px; display: flex; justify-content: center;">
            <?php echo e($offers->links()); ?>

        </div>
    <?php endif; ?>
    
    <!-- Mobile Floating Action Button -->
    <a href="<?php echo e(route('client.offers.create')); ?>" class="btn-create-floating d-md-none">
        +
    </a>
    
</main>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ADN GOLFE1\Desktop\FIL_ROUGE\resources\views/offers/index.blade.php ENDPATH**/ ?>