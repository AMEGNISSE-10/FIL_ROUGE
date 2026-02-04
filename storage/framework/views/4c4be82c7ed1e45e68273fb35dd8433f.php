

<?php $__env->startSection('title', 'NovaCom | La référence de la publicité créative'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.1);
        --glass-border: rgba(255, 255, 255, 0.2);
    }

    .hero-section {
        position: relative;
        padding: 160px 0 120px;
        background: linear-gradient(135deg, rgba(0, 70, 173, 0.85) 0%, rgba(0, 0, 0, 0.6) 100%), 
                    url('<?php echo e(asset("images/hero_bg.png")); ?>');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        color: white;
        text-align: center;
        overflow: hidden;
    }

    .hero-content {
        max-width: 900px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 25px;
        background: linear-gradient(to right, #fff, rgba(255,255,255,0.7));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: fadeInUp 1s ease-out;
    }

    .hero-subtitle {
        font-size: 1.4rem;
        margin-bottom: 40px;
        color: rgba(255, 255, 255, 0.9);
        font-weight: 500;
        animation: fadeInUp 1.2s ease-out;
    }

    .search-box {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        padding: 12px;
        border-radius: 60px;
        border: 1px solid var(--glass-border);
        display: flex;
        gap: 10px;
        max-width: 650px;
        margin: 0 auto;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        animation: fadeInUp 1.4s ease-out;
    }

    .search-box input {
        flex: 1;
        background: transparent;
        border: none;
        padding: 15px 30px;
        color: white;
        font-size: 1.1rem;
        outline: none;
    }

    .search-box input::placeholder {
        color: rgba(255,255,255,0.6);
    }

    .search-btn {
        background: var(--accent-orange);
        color: white;
        border: none;
        padding: 15px 40px;
        border-radius: 50px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .search-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(255, 107, 0, 0.4);
    }

    .stats-section {
        background: white;
        padding: 60px 0;
        margin-top: -50px;
        position: relative;
        z-index: 10;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.05);
        max-width: 1100px;
        margin-left: auto;
        margin-right: auto;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        text-align: center;
        gap: 20px;
    }

    .stat-item h3 {
        font-size: 3rem;
        font-weight: 800;
        color: var(--primary-blue);
        margin-bottom: 5px;
    }

    .stat-item p {
        color: #666;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.9rem;
    }

    .section-title {
        text-align: center;
        margin-bottom: 60px;
        font-size: 2.5rem;
        font-weight: 800;
        color: #1a1a1a;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
        margin-bottom: 80px;
    }

    .service-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border: 1px solid #eee;
        position: relative;
    }

    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.1);
    }

    .service-img {
        height: 200px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
    }

    .service-body {
        padding: 30px;
    }

    .service-cat {
        display: inline-block;
        padding: 5px 15px;
        background: #e3f2fd;
        color: var(--primary-blue);
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .service-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: #2c3e50;
    }

    .service-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
    }

    .service-price {
        font-weight: 800;
        font-size: 1.2rem;
        color: var(--accent-orange);
    }

    .how-it-works {
        padding: 100px 0;
        background: #fcfdfe;
    }

    .step-card {
        background: white;
        padding: 40px;
        border-radius: 25px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        transition: all 0.3s ease;
    }

    .step-card:hover {
        background: var(--primary-blue);
        color: white;
    }

    .step-card:hover p { color: rgba(255,255,255,0.8); }
    .step-card:hover .step-num { background: white; color: var(--primary-blue); }

    .step-num {
        width: 60px;
        height: 60px;
        background: #e3f2fd;
        color: var(--primary-blue);
        border-radius: 50%;
        margin: 0 auto 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 800;
        transition: all 0.3s ease;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container hero-content">
            <h1 class="hero-title">Donnez vie à vos idées publicitaires</h1>
            <p class="hero-subtitle">La plateforme qui connecte les visionnaires avec les créateurs les plus talentueux.</p>
            
            <form action="<?php echo e(route('services.public_search')); ?>" method="GET" class="search-box">
                <input type="text" name="query" placeholder="Quel service recherchez-vous ? (ex: Vidéo TikTok, Logo...)" required>
                <button type="submit" class="search-btn">Rechercher</button>
            </form>
        </div>
    </section>

    <!-- Platform Stats -->
    <div class="container">
        <section class="stats-section">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3><?php echo e($stats['users_count']); ?>+</h3>
                    <p>Membres Actifs</p>
                </div>
                <div class="stat-item">
                    <h3><?php echo e($stats['services_count']); ?>+</h3>
                    <p>Services Disponibles</p>
                </div>
                <div class="stat-item">
                    <h3><?php echo e($stats['offers_count']); ?>+</h3>
                    <p>Projets Publiés</p>
                </div>
            </div>
        </section>
    </div>

    <!-- Featured Services -->
    <section style="padding: 100px 0;">
        <div class="container">
            <h2 class="section-title">Services à la une</h2>
            <div class="services-grid">
                <?php $__currentLoopData = $featuredServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="service-card">
                        <div class="service-img" style="<?php echo e($service->service_image ? 'background-image: url(' . asset('storage/' . $service->service_image) . '); background-size: cover; background-position: center;' : ''); ?>">
                            <?php if(!$service->service_image): ?>
                                Service
                            <?php endif; ?>
                        </div>
                        <div class="service-body">
                            <span class="service-cat"><?php echo e($service->category ?? 'Créatif'); ?></span>
                            <h3 class="service-title"><?php echo e(Str::limit($service->title, 50)); ?></h3>
                            <p style="display: flex; align-items: center; gap: 8px; color: #666; font-size: 0.95rem; margin-bottom: 20px;">
                                <?php if($service->user->profile && $service->user->profile->profile_image): ?>
                                    <img src="<?php echo e(asset('storage/' . $service->user->profile->profile_image)); ?>" alt="<?php echo e($service->user->name); ?>" style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover;">
                                <?php else: ?>
                                    <span style="width: 24px; height: 24px; border-radius: 50%; background: #eee; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: bold;"><?php echo e(substr($service->user->name, 0, 1)); ?></span>
                                <?php endif; ?>
                                Par <strong><?php echo e($service->user->name); ?></strong>
                            </p>
                            <div class="service-footer">
                                <div class="service-price">À partir de <?php echo e(number_format($service->price, 0)); ?> XOF</div>
                                <a href="<?php echo e(route('services.show_public', $service->id)); ?>" style="color: var(--primary-blue); font-weight: 700; text-decoration: none;">Voir l'offre</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div style="text-align: center;">
                <a href="<?php echo e(route('services.public_search')); ?>" class="btn btn-outline" style="padding: 15px 40px;">Explorer tous les services</a>
            </div>
        </div>
    <section class="how-it-works" id="how-it-works">
        <div class="container">
            <h2 class="section-title">Comment ça marche ?</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
                <div class="step-card">
                    <div class="step-num">1</div>
                    <h3 style="margin-bottom: 15px;">Posez vos besoins</h3>
                    <p>Décrivez votre projet ou parcourez notre catalogue trié sur le volet.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">2</div>
                    <h3 style="margin-bottom: 15px;">Choisissez un expert</h3>
                    <p>Comparez les portfolios et discutez en direct avec les talents.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">3</div>
                    <h3 style="margin-bottom: 15px;">Lancez le projet</h3>
                    <p>Payez en toute sécurité via notre système Escrow de confiance.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">4</div>
                    <h3 style="margin-bottom: 15px;">Réussissez !</h3>
                    <p>Récupérez votre contenu et développez votre activité.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section style="padding: 100px 0; background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('<?php echo e(asset("images/hero_bg.png")); ?>'); background-size: cover; background-position: center; color: white; text-align: center;">
        <div class="container">
            <h2 style="font-size: 3rem; font-weight: 900; margin-bottom: 30px;">Prêt à transformer votre communication ?</h2>
            <p style="font-size: 1.2rem; margin-bottom: 40px; opacity: 0.9;">Rejoignez des milliers d'entreprises qui font confiance à NovaCom.</p>
            <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                <?php
                    $adminHome = Auth::guard('admin')->user();
                    $webUserHome = Auth::user();
                ?>

                <?php if($adminHome || $webUserHome): ?>
                    <?php
                        $roleHome = $adminHome ? 'admin' : $webUserHome->role;
                        $dashboardRouteHome = $roleHome === 'admin' ? route('admin.dashboard') : 
                                        ($roleHome === 'prestataire' ? route('prestataire.dashboard') : route('client.dashboard'));
                    ?>
                    <a href="<?php echo e($dashboardRouteHome); ?>" class="btn btn-primary" style="padding: 18px 50px; font-size: 1.1rem; border-radius: 50px;">Accéder à mon tableau de bord</a>
                <?php else: ?>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-primary" style="padding: 18px 50px; font-size: 1.1rem; border-radius: 50px;">Commencer maintenant</a>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-outline" style="padding: 18px 50px; font-size: 1.1rem; border-radius: 50px; border-color: white; color: white;">Me connecter</a>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ADN GOLFE1\Desktop\FIL_ROUGE\resources\views/index.blade.php ENDPATH**/ ?>