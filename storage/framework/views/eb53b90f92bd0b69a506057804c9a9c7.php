

<?php $__env->startSection('title', 'Trouver une Mission | NovaCom'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #0046ad 0%, #003380 100%);
        --accent-gradient: linear-gradient(135deg, #ff6b00 0%, #ff8533 100%);
        --card-shadow: 0 10px 30px rgba(0,0,0,0.06);
        --hover-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .search-layout {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 40px;
        margin-top: 50px;
        margin-bottom: 80px;
    }

    /* Sidebar Filtres */
    .filters-sidebar {
        background: #fff;
        padding: 30px;
        border-radius: 20px;
        box-shadow: var(--card-shadow);
        height: fit-content;
        position: sticky;
        top: 100px;
        border: 1px solid rgba(0,0,0,0.02);
    }

    .filter-group { 
        margin-bottom: 30px;
    }
    
    .filter-group h4 { 
        margin-bottom: 15px; 
        font-size: 1.15rem; 
        font-weight: 700;
        color: #1a1a1a;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .filter-group h4::before {
        content: '';
        display: block;
        width: 4px;
        height: 18px;
        background: var(--accent-orange);
        border-radius: 2px;
    }

    .filter-input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #eee;
        border-radius: 12px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #fcfcfc;
    }

    .filter-input:focus {
        border-color: var(--primary-blue);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(0, 70, 173, 0.1);
        outline: none;
    }

    /* Grille de résultats */
    .results-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    .offers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
    }

    /* Carte Offre Premium */
    .offer-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--card-shadow);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
        border: 1px solid rgba(0,0,0,0.02);
        display: flex;
        flex-direction: column;
    }

    .offer-card:hover { 
        transform: translateY(-8px);
        box-shadow: var(--hover-shadow);
    }

    .card-header {
        padding: 25px;
        background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
        border-bottom: 1px solid #f0f0f0;
    }

    .offer-category {
        display: inline-block;
        background: var(--accent-gradient);
        color: white;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 12px;
    }

    .offer-title {
        font-size: 1.3rem;
        font-weight: 800;
        color: #2c3e50;
        margin: 0 0 10px;
        line-height: 1.3;
        letter-spacing: -0.5px;
    }

    .client-info {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #666;
        font-size: 0.9rem;
    }

    .client-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--primary-blue);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .card-body {
        padding: 25px;
        flex-grow: 1;
    }

    .offer-description {
        color: #555;
        line-height: 1.6;
        margin-bottom: 20px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .offer-meta {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        margin-top: 15px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #666;
        font-size: 0.9rem;
    }

    .meta-icon {
        color: var(--accent-orange);
        font-weight: bold;
    }

    .card-footer {
        padding: 20px 25px;
        background: #fff;
        border-top: 1px solid #f5f5f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .budget-badge {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--primary-blue);
        letter-spacing: -1px;
    }

    .btn-view {
        padding: 12px 24px;
        background: var(--primary-blue);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .btn-view:hover {
        background: var(--accent-orange);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3);
    }
    
    .btn-primary-gradient {
        background: var(--primary-gradient);
        color: white;
        border: none;
        padding: 14px;
        border-radius: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
        box-shadow: 0 4px 15px rgba(0, 70, 173, 0.2);
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .btn-primary-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 70, 173, 0.3);
    }

    @media (max-width: 992px) {
        .search-layout {
            grid-template-columns: 240px 1fr;
            gap: 20px;
        }
        .offers-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .search-layout { 
            grid-template-columns: 1fr;
        }
        .filters-sidebar { 
            position: static;
            margin-bottom: 40px;
        }
        .offers-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="search-layout">
        
        <!-- Sidebar Filtres -->
        <aside class="filters-sidebar">
            <form action="<?php echo e(route('offers.public_search')); ?>" method="GET">
                <input type="hidden" name="q" value="<?php echo e(request('q')); ?>">
                
                <h3 style="margin-bottom: 20px; font-weight: 700; color: var(--primary-blue);">Filtres</h3>
                
                <!-- Budget Filter -->
                <div class="filter-group">
                    <h4>Budget (XOF)</h4>
                    <div style="display: flex; gap: 15px;">
                        <input type="number" name="min_budget" class="filter-input" placeholder="Min" value="<?php echo e(request('min_budget')); ?>">
                        <input type="number" name="max_budget" class="filter-input" placeholder="Max" value="<?php echo e(request('max_budget')); ?>">
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="filter-group">
                    <h4>Catégorie</h4>
                    <select name="category" class="filter-input">
                        <option value="">Toutes les catégories</option>
                        <option value="Design Graphique" <?php echo e(request('category') == 'Design Graphique' ? 'selected' : ''); ?>>Design Graphique</option>
                        <option value="Développement Web" <?php echo e(request('category') == 'Développement Web' ? 'selected' : ''); ?>>Développement Web</option>
                        <option value="Marketing Digital" <?php echo e(request('category') == 'Marketing Digital' ? 'selected' : ''); ?>>Marketing Digital</option>
                        <option value="Rédaction" <?php echo e(request('category') == 'Rédaction' ? 'selected' : ''); ?>>Rédaction</option>
                        <option value="Vidéo & Animation" <?php echo e(request('category') == 'Vidéo & Animation' ? 'selected' : ''); ?>>Vidéo & Animation</option>
                        <option value="Autre" <?php echo e(request('category') == 'Autre' ? 'selected' : ''); ?>>Autre</option>
                    </select>
                </div>

                <div style="margin-top: 40px;">
                    <button type="submit" class="btn-primary-gradient" style="width: 100%;">Mettre à jour</button>
                    <a href="<?php echo e(route('offers.public_search')); ?>" style="display: block; text-align: center; margin-top: 20px; color: #888; font-size: 0.9rem; text-decoration: none; transition: 0.3s;">Réinitialiser</a>
                </div>
            </form>
        </aside>

        <!-- Résultats -->
        <section>
            <div class="results-header">
                <div>
                    <h2 style="font-weight: 800; margin: 0; color: #2c3e50; font-size: 1.8rem; letter-spacing: -0.5px;">Missions Disponibles</h2>
                    <p style="margin: 8px 0 0; color: #666; font-size: 1.05rem;"><?php echo e($offers->total()); ?> mission(s) correspondant à votre recherche</p>
                </div>
            </div>

            <div class="offers-grid">
                <?php $__empty_1 = true; $__currentLoopData = $offers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="offer-card">
                        <?php if($offer->offer_image): ?>
                            <div style="height: 150px; overflow: hidden;">
                                <img src="<?php echo e(asset('storage/' . $offer->offer_image)); ?>" alt="<?php echo e($offer->title); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        <?php endif; ?>
                        <div class="card-header">
                            <span class="offer-category"><?php echo e($offer->category ?? 'Non catégorisé'); ?></span>
                            <h3 class="offer-title"><?php echo e($offer->title); ?></h3>
                            <div class="client-info">
                                <?php if($offer->user->profile && $offer->user->profile->profile_image): ?>
                                    <img src="<?php echo e(asset('storage/' . $offer->user->profile->profile_image)); ?>" alt="<?php echo e($offer->user->name); ?>" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                                <?php else: ?>
                                    <div class="client-avatar"><?php echo e(substr($offer->user->name, 0, 1)); ?></div>
                                <?php endif; ?>
                                <span><?php echo e($offer->user->name); ?></span>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <p class="offer-description"><?php echo e($offer->description); ?></p>
                            
                            <div class="offer-meta">
                                <?php if($offer->location): ?>
                                        <span><?php echo e($offer->location); ?></span>
                                <?php endif; ?>
                                <?php if($offer->deadline): ?>
                                    <div class="meta-item">
                                        <span>Date limite : <?php echo e(\Carbon\Carbon::parse($offer->deadline)->format('d/m/Y')); ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="meta-item">
                                    <span>Publié <?php echo e($offer->created_at->diffForHumans()); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <div class="budget-badge"><?php echo e(number_format($offer->budget, 0, ',', ' ')); ?> XOF</div>
                            <a href="<?php echo e(route('offers.show_public', $offer->id)); ?>" class="btn-view">Voir les détails</a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 60px; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        <div style="font-size: 3rem; margin-bottom: 20px;">Vide</div>
                        <h3 style="color: #333;">Aucune mission trouvée</h3>
                        <p style="color: #666; margin-bottom: 25px;">Essayez d'élargir vos critères de recherche ou vérifiez l'orthographe.</p>
                        <a href="<?php echo e(route('offers.public_search')); ?>" class="btn-primary-gradient" style="display: inline-block; padding: 12px 30px; text-decoration: none;">Voir toutes les missions</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <div style="margin-top: 50px;">
                <?php echo e($offers->appends(request()->query())->links()); ?>

            </div>
        </section>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ADN GOLFE1\Desktop\FIL_ROUGE\resources\views/offers/public_search.blade.php ENDPATH**/ ?>