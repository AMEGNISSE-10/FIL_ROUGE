

<?php $__env->startSection('title', 'Recherche d\'Offres | NovaCom'); ?>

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

    /* Sidebar Filtres Modernisée */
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

    .prestataire-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
    }

    /* Carte Prestataire Premium */
    .profile-card {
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

    .profile-card:hover { 
        transform: translateY(-8px);
        box-shadow: var(--hover-shadow);
    }

    .card-banner { 
        height: 110px; 
        background: var(--primary-gradient);
        position: relative;
        overflow: hidden;
    }
    
    .card-banner::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wNSkiLz48L3N2Zz4=');
        opacity: 0.3;
    }

    .card-content { 
        padding: 25px; 
        text-align: center; 
        position: relative;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .profile-img {
        width: 100px; 
        height: 100px; 
        border-radius: 50%; 
        border: 5px solid #fff;
        margin-top: -75px; 
        margin-bottom: 15px;
        object-fit: cover; 
        background: #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        color: var(--primary-blue);
        font-weight: 800;
    }

    .profile-name {
        margin: 5px 0;
        font-weight: 800;
        color: #2c3e50;
        font-size: 1.3rem;
        letter-spacing: -0.5px;
    }

    .service-title { 
        color: var(--accent-orange); 
        font-weight: 600; 
        font-size: 0.95rem;
        margin-bottom: 12px;
        background: #fff3e0;
        padding: 4px 12px;
        border-radius: 12px;
        display: inline-block;
        max-width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .rating { 
        margin: 10px 0;
        font-size: 1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 5px;
        background: #f8f9fa;
        padding: 8px 16px;
        border-radius: 30px;
    }

    .rating-star { color: #f1c40f; }
    
    .price-badge { 
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--primary-blue);
        margin: 15px 0 5px;
        letter-spacing: -1px;
    }
    
    .card-footer {
        padding: 20px;
        background: #fff;
        border-top: 1px solid #f5f5f5;
    }

    .btn-view {
        width: 100%;
        display: block;
        padding: 14px;
        background: transparent;
        color: var(--primary-blue);
        border: 2px solid var(--primary-blue);
        border-radius: 12px;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .btn-view:hover {
        background: var(--primary-blue);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 70, 173, 0.2);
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
    }

    @media (max-width: 768px) {
        .search-layout { 
            grid-template-columns: 1fr;
        }
        .filters-sidebar { 
            position: static;
            margin-bottom: 40px;
        }
        .card-banner { height: 90px; }
        .profile-img { width: 80px; height: 80px; margin-top: -60px; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="search-layout">
        
        <!-- Sidebar Filtres -->
        <aside class="filters-sidebar">
            <form action="<?php echo e(route('services.public_search')); ?>" method="GET">
                <input type="hidden" name="q" value="<?php echo e(request('q')); ?>">
                
                <h3 style="margin-bottom: 20px; font-weight: 700; color: var(--primary-blue);">Filtres</h3>
                
                <!-- Prix Filter -->
                <div class="filter-group">
                    <h4>Budget (XOF)</h4>
                    <div style="display: flex; gap: 15px;">
                        <input type="number" name="min_price" class="filter-input" placeholder="Min" value="<?php echo e(request('min_price')); ?>">
                        <input type="number" name="max_price" class="filter-input" placeholder="Max" value="<?php echo e(request('max_price')); ?>">
                    </div>
                </div>

                <!-- Note Filter -->
                <div class="filter-group">
                    <h4>Note Minimum</h4>
                    <select name="min_rating" class="filter-input">
                        <option value="">Tous les avis</option>
                        <option value="4" <?php echo e(request('min_rating') == '4' ? 'selected' : ''); ?>>4/5 & plus</option>
                        <option value="3" <?php echo e(request('min_rating') == '3' ? 'selected' : ''); ?>>3/5 & plus</option>
                    </select>
                </div>

                <div style="margin-top: 40px;">
                    <button type="submit" class="btn-primary-gradient" style="width: 100%; cursor: pointer;">Mettre à jour</button>
                    <a href="<?php echo e(route('services.public_search')); ?>" style="display: block; text-align: center; margin-top: 20px; color: #888; font-size: 0.9rem; text-decoration: none; transition: 0.3s;">Réinitialiser</a>
                </div>
            </form>
        </aside>

        <!-- Résultats -->
        <section>
            <div class="results-header">
                <div>
                    <h2 style="font-weight: 800; margin: 0; color: #2c3e50; font-size: 1.8rem; letter-spacing: -0.5px;">Offres de Services</h2>
                    <p style="margin: 8px 0 0; color: #666; font-size: 1.05rem;"><?php echo e($services->total()); ?> offre(s) correspondant à votre recherche</p>
                </div>
            </div>

            <div class="prestataire-grid">
                <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="profile-card">
                        <div class="card-banner" style="<?php echo e($service->service_image ? 'background-image: url(' . asset('storage/' . $service->service_image) . '); background-size: cover; background-position: center;' : ''); ?>"></div>
                        <div class="card-content">
                            <?php if($service->user->profile && $service->user->profile->profile_image): ?>
                                <img src="<?php echo e(asset('storage/' . $service->user->profile->profile_image)); ?>" alt="<?php echo e($service->user->name); ?>" class="profile-img">
                            <?php else: ?>
                                <div class="profile-img">
                                    <?php echo e(substr($service->user->name, 0, 1)); ?>

                                </div>
                            <?php endif; ?>
                            
                            <h3 class="profile-name"><?php echo e($service->user->name); ?></h3>
                            <div class="service-title"><?php echo e($service->title); ?></div>
                            
                            <div class="rating">
                                <?php if($service->reviews_count > 0): ?>
                                    <span class="rating-star" style="color: #f1c40f;">★</span> <?php echo e(number_format($service->average_rating, 1)); ?> <span style="font-weight: 400; color: #999; margin-left: 5px;">(<?php echo e($service->reviews_count); ?> avis)</span>
                                <?php else: ?>
                                    <span style="color: #999; font-weight: normal;">Nouveau profil</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="price-badge">
                                <?php echo e($service->price ? number_format($service->price, 0, ',', ' ') . ' XOF' : 'Sur Devis'); ?>

                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="<?php echo e(route('services.show_public', $service->id)); ?>" class="btn-view">Voir le profil complet</a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 60px; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        <div style="font-size: 3rem; margin-bottom: 20px;">Recherche</div>
                        <h3 style="color: #333;">Aucun résultat trouvé</h3>
                        <p style="color: #666; margin-bottom: 25px;">Essayez d'élargir vos critères de recherche ou vérifiez l'orthographe.</p>
                        <a href="<?php echo e(route('services.public_search')); ?>" class="btn btn-primary">Voir tous les prestataires</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <div style="margin-top: 50px;">
                <?php echo e($services->appends(request()->query())->links()); ?>

            </div>
        </section>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ADN GOLFE1\Desktop\FIL_ROUGE\resources\views/recherche.blade.php ENDPATH**/ ?>