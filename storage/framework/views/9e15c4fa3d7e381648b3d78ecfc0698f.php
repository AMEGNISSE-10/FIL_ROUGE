

<?php $__env->startSection('title', $service->title . ' | NovaCom'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .service-header {
        background: white;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .service-badge {
        display: inline-block;
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .badge-category {
        background: #e3f2fd;
        color: var(--primary-blue);
    }
    
    .service-title {
        color: #333;
        font-weight: 800;
        font-size: 2.2rem;
        margin-bottom: 15px;
        line-height: 1.3;
    }

    .service-meta {
        display: flex;
        gap: 20px;
        color: #666;
        font-size: 0.95rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }

    @media (max-width: 992px) {
        .info-grid { grid-template-columns: 1fr; }
        .sidebar { order: 2; }
        .main-content { order: 1; }
    }

    @media (max-width: 768px) {
        .service-title { font-size: 1.8rem; }
        .service-header, .main-content, .sidebar-card { padding: 25px; }
        .service-meta { flex-direction: column; align-items: flex-start; gap: 10px; }
    }

    .main-content {
        background: white;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .sidebar-card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-bottom: 30px;
        text-align: center;
    }

    .price-tag {
        font-size: 2.5rem;
        color: var(--primary-blue);
        font-weight: 800;
        margin: 10px 0;
    }

    .btn-action {
        display: block;
        width: 100%;
        padding: 15px;
        margin-top: 15px;
        border-radius: 8px;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        transition: transform 0.2s;
        border: none;
    }

    .btn-contact { background: var(--accent-orange); color: white; }
    .btn-back { background: #f8f9fa; color: #666; }

    .btn-action:hover { transform: translateY(-2px); }

    .service-image {
        width: 100%;
        height: auto;
        max-height: 400px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 30px;
    }

    h3 {
        color: var(--primary-blue);
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 10px;
        margin-bottom: 20px;
        margin-top: 30px;
    }
    
    h3:first-of-type {
        margin-top: 0;
    }
    
    .stat-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #eee;
        color: #555;
    }
    
    .stat-row:last-child { border-bottom: none; }

    .review-card {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .stars {
        color: #ffc107;
        font-size: 1.2rem;
    }

    .review-form {
        background: #f8f9fa;
        padding: 30px;
        border-radius: 8px;
        margin-top: 30px;
    }

    .rating-selector {
        display: flex;
        gap: 5px;
        margin-bottom: 20px;
    }

    .rating-star {
        font-size: 2rem;
        cursor: pointer;
        color: #ddd;
        transition: color 0.2s;
        background: none;
        border: none;
        padding: 0;
    }

    .rating-star:hover,
    .rating-star.active {
        color: #ffc107;
    }

    @media (max-width: 768px) {
        .info-grid { grid-template-columns: 1fr; }
        .service-title { font-size: 1.8rem; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container" style="padding-top: 40px; padding-bottom: 60px;">
    
    <div class="service-header">
        <?php if($service->category): ?>
            <span class="service-badge badge-category"><?php echo e($service->category); ?></span>
        <?php endif; ?>
        <h1 class="service-title"><?php echo e($service->title); ?></h1>
        <div class="service-meta" style="display: flex; align-items: center; gap: 15px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <?php if($service->user->profile && $service->user->profile->profile_image): ?>
                    <img src="<?php echo e(asset('storage/' . $service->user->profile->profile_image)); ?>" alt="<?php echo e($service->user->name); ?>" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <?php else: ?>
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #eef2f7; display: flex; align-items: center; justify-content: center; font-weight: bold; color: var(--primary-blue); border: 2px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);"><?php echo e(substr($service->user->name, 0, 1)); ?></div>
                <?php endif; ?>
                <span style="font-weight: 700; color: #333;"><?php echo e($service->user->name); ?></span>
            </div>
            <?php if($service->created_at): ?>
                <span style="color: #666;">• Publié le <?php echo e($service->created_at->format('d/m/Y')); ?></span>
            <?php endif; ?>
            <?php if($service->reviews->count() > 0): ?>
                <span style="background: #fff9c4; color: #f57f17; padding: 4px 12px; border-radius: 20px; font-weight: 700; font-size: 0.85rem;">★ <?php echo e(number_format($service->reviews->avg('rating'), 1)); ?> (<?php echo e($service->reviews->count()); ?> avis)</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="info-grid">
        <div class="main-content">
            <?php if($service->service_image): ?>
                <img src="<?php echo e(asset('storage/' . $service->service_image)); ?>" alt="<?php echo e($service->title); ?>" class="service-image">
            <?php endif; ?>

            <h3>Description du service</h3>
            <div style="line-height: 1.8; color: #444; font-size: 1.05rem; white-space: pre-line;">
                <?php echo e($service->description); ?>

            </div>

            <?php if($service->requirements): ?>
                <h3>Prérequis</h3>
                <div style="line-height: 1.8; color: #444; font-size: 1.05rem; white-space: pre-line;">
                    <?php echo e($service->requirements); ?>

                </div>
            <?php endif; ?>

            <!-- Reviews Section -->
            <h3>Avis clients</h3>
            
            <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="review-card">
                    <div class="review-header">
                        <strong><?php echo e($review->user->name); ?></strong>
                        <div class="stars">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <?php if($i <= $review->rating): ?>
                                    ★
                                <?php else: ?>
                                    ☆
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <p style="margin: 10px 0; color: #555;"><?php echo e($review->comment); ?></p>
                    <small style="color: #888;"><?php echo e($review->created_at->format('d/m/Y')); ?></small>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p style="color: #888; text-align: center; padding: 20px;">Aucun avis pour le moment.</p>
            <?php endif; ?>

            <!-- Review Form -->
            <?php if(auth()->guard()->check()): ?>
                <div class="review-form">
                    <h4 style="margin-top: 0; color: #333;">Laisser un avis</h4>
                    <form action="<?php echo e(route('client.reviews.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="service_id" value="<?php echo e($service->id); ?>">
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 10px; font-weight: 600; color: #333;">Note</label>
                            <div class="rating-selector">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <button type="button" class="rating-star" data-rating="<?php echo e($i); ?>">☆</button>
                                <?php endfor; ?>
                            </div>
                            <input type="hidden" name="rating" id="rating" value="0" required>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <label for="comment" style="display: block; margin-bottom: 10px; font-weight: 600; color: #333;">Commentaire</label>
                            <textarea name="comment" id="comment" class="form-control" rows="4" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem;"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="padding: 12px 30px; border-radius: 8px; font-weight: 700;">Publier l'avis</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <div>
            <div class="sidebar-card">
                <div style="color: #888; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; font-weight: 600;">Prix de départ</div>
                <div class="price-tag"><?php echo e(number_format($service->price, 0, ',', ' ')); ?> XOF</div>
                
                <?php if($service->estimated_duration): ?>
                    <div style="color: #666; margin-top: 10px;">
                        Durée estimée: <?php echo e($service->estimated_duration); ?> jour(s)
                    </div>
                <?php endif; ?>
                
                <?php if(Auth::check() && Auth::id() !== $service->user_id): ?>
                    <a href="<?php echo e(route(Auth::user()->role . '.messages.show', $service->user_id)); ?>" class="btn-action btn-contact">Contacter le prestataire</a>
                <?php elseif(!Auth::check()): ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn-action btn-contact">Connectez-vous pour contacter</a>
                <?php endif; ?>
                <a href="<?php echo e(route('services.public_search')); ?>" class="btn-action btn-back">Retour à la recherche</a>
            </div>

            <div class="sidebar-card" style="text-align: left;">
                <h4 style="margin-top: 0; color: #333;">À propos du prestataire</h4>
                <div class="stat-row">
                    <span>Nom</span>
                    <strong><?php echo e($service->user->name); ?></strong>
                </div>
                
                <?php if($service->user->profile && $service->user->profile->specialty): ?>
                    <div class="stat-row">
                        <span>Spécialité</span>
                        <strong><?php echo e($service->user->profile->specialty); ?></strong>
                    </div>
                <?php endif; ?>
                
                <div class="stat-row">
                    <span>Services publiés</span>
                    <strong><?php echo e($service->user->services->count()); ?></strong>
                </div>
                
                <?php if($service->user->profile && $service->user->profile->bio): ?>
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                        <p style="color: #666; font-size: 0.95rem; line-height: 1.6;"><?php echo e($service->user->profile->bio); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.rating-star');
    const ratingInput = document.getElementById('rating');
    
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.getAttribute('data-rating');
            ratingInput.value = rating;
            
            // Update star display
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.innerHTML = '★';
                    s.classList.add('active');
                } else {
                    s.innerHTML = '☆';
                    s.classList.remove('active');
                }
            });
        });
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ADN GOLFE1\Desktop\FIL_ROUGE\resources\views/services/show.blade.php ENDPATH**/ ?>