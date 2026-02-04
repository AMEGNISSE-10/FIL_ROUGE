<nav class="main-navbar">
    <div class="container navbar-container">
        <div class="logo">
            <a href="<?php echo e(route('home')); ?>">Nova<span>Com</span></a>
        </div>

        <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>

        <div class="nav-content" id="navContent">
            <ul class="nav-links">
                <?php
                    $admin = Auth::guard('admin')->user();
                    $webUser = Auth::user();
                ?>

                <?php if($admin || $webUser): ?>
                    <?php 
                        $currentUser = $admin ?: $webUser;
                        $role = $admin ? 'admin' : $webUser->role;
                        $userRole = strtolower($role); 
                    ?>

                    <?php if($userRole === 'prestataire'): ?>
                        <li>
                            <a href="<?php echo e(route('offers.public_search')); ?>" class="<?php echo e(request()->routeIs('offers.public_search') ? 'active' : ''); ?>">
                                Missions disponibles
                            </a>
                        </li>
                    <?php elseif($userRole === 'admin'): ?>
                        <li>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                                Dashboard Admin
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.services.index')); ?>" class="<?php echo e(request()->routeIs('admin.services.*') ? 'active' : ''); ?>">
                                Services
                            </a>
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="<?php echo e(route('services.public_search')); ?>" class="<?php echo e(request()->routeIs('services.public_search') ? 'active' : ''); ?>">
                                Trouver un prestataire
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if($userRole !== 'admin'): ?>
                    <li>
                        <a href="<?php echo e(route($role . '.messages.index')); ?>" class="<?php echo e(request()->routeIs('*.messages.*') ? 'active' : ''); ?>">
                            Messages
                        </a>
                    </li>
                    <?php endif; ?>
                <?php else: ?>
                    <li>
                        <a href="<?php echo e(route('services.public_search')); ?>" class="<?php echo e(request()->routeIs('services.public_search') ? 'active' : ''); ?>">
                            Explorer les services
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('offers.public_search')); ?>" class="<?php echo e(request()->routeIs('offers.public_search') ? 'active' : ''); ?>">
                            Voir les missions
                        </a>
                    </li>
                    <li><a href="<?php echo e(url('/')); ?>#how-it-works">Comment ça marche</a></li>
                <?php endif; ?>
            </ul>

            <div class="nav-actions">
                <?php if($admin || $webUser): ?>
                    <div class="user-info">
                        <?php
                            $isClient = $role === 'client';
                            $dashboardRoute = $role . '.dashboard';
                            $roleLabel = $isClient ? 'Client' : ($role === 'prestataire' ? 'Prestataire' : 'Admin');
                            $badgeClass = 'badge-' . $role;
                            $logoutRoute = $admin ? route('admin.logout') : route('logout');
                        ?>
                        
                        <a href="<?php echo e(route($dashboardRoute)); ?>" class="btn btn-orange btn-sm">Mon Dashboard</a>
                        
                        <a href="<?php echo e($logoutRoute); ?>" class="btn btn-link btn-sm logout-direct" onclick="event.preventDefault(); document.getElementById('logout-form-<?php echo e($admin ? 'admin' : 'web'); ?>').submit();" style="color: #e53935; font-weight: 600; text-decoration: none; margin-left: 10px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 5px;"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            Déconnexion
                        </a>

                        <div class="user-dropdown">
                            <div class="user-trigger">
                                <span class="user-role-badge <?php echo e($badgeClass); ?>">
                                    <?php echo e($roleLabel); ?>

                                </span>
                                <?php if(!$admin && $webUser->profile && $webUser->profile->profile_image): ?>
                                    <img src="<?php echo e(Storage::url($webUser->profile->profile_image)); ?>" alt="<?php echo e($webUser->name); ?>" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                <?php else: ?>
                                    <div style="width: 32px; height: 32px; border-radius: 50%; background: #eee; display: flex; align-items: center; justify-content: center;">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    </div>
                                <?php endif; ?>
                                <svg class="dropdown-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-left: 5px;"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                            <div class="dropdown-content">
                                <div class="dropdown-header">
                                    <p class="user-name"><?php echo e($currentUser->name); ?></p>
                                    <p class="user-email"><?php echo e($currentUser->email); ?></p>
                                </div>
                                <div class="dropdown-divider"></div>
                                <?php if(!$admin): ?>
                                <a href="<?php echo e(route($role . '.profile.show')); ?>">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    Mon Profil
                                </a>
                                <div class="dropdown-divider"></div>
                                <?php endif; ?>
                                <a href="<?php echo e($logoutRoute); ?>" class="logout-link" onclick="event.preventDefault(); document.getElementById('logout-form-<?php echo e($admin ? 'admin' : 'web'); ?>').submit();">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                    Déconnexion
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <form id="logout-form-<?php echo e($admin ? 'admin' : 'web'); ?>" action="<?php echo e($logoutRoute); ?>" method="POST" style="display: none;">
                        <?php echo csrf_field(); ?>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-link">Connexion</a>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-primary">S'inscrire gratuitement</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>



<style>
    .main-navbar {
        background: white;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        position: sticky;
        top: 0;
        z-index: 1000;
        transition: all 0.3s ease;
    }

    .navbar-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        height: 80px;
    }

    .logo {
        font-size: 1.8rem;
        font-weight: 800;
    }

    .logo a {
        text-decoration: none;
        color: var(--primary-blue);
    }

    .logo span {
        color: var(--accent-orange);
    }

    .nav-content {
        display: flex;
        align-items: center;
        gap: 40px;
        flex: 1;
        justify-content: flex-end;
    }

    .nav-links {
        display: flex;
        list-style: none;
        gap: 30px;
        margin: 0;
        padding: 0;
    }

    .nav-links a {
        text-decoration: none;
        color: #555;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        position: relative;
    }

    .nav-links a:hover, .nav-links a.active {
        color: var(--primary-blue);
    }

    .nav-links a.active::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 100%;
        height: 2px;
        background: var(--primary-blue);
        border-radius: 2px;
    }

    .nav-actions {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .user-role-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: default;
    }

    .badge-client { background: #e3f2fd; color: #1976d2; }
    .badge-prestataire { background: #fff3e0; color: #f57c00; }
    .badge-admin { background: #f3e5f5; color: #7b1fa2; }

    .user-dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        right: 0;
        background-color: white;
        min-width: 160px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        border-radius: 8px;
        overflow: hidden;
        z-index: 1;
        margin-top: 5px;
    }

    .dropdown-content a {
        color: #333;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .dropdown-content a:hover {
        background-color: #f8f9fa;
        color: var(--primary-blue);
    }

    .user-dropdown:hover .dropdown-content {
        display: block;
    }

    .user-trigger {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        padding: 4px 8px;
        border-radius: 8px;
        transition: background 0.2s;
    }

    .user-trigger:hover {
        background: #f5f5f5;
    }

    .dropdown-icon {
        color: #666;
        transition: transform 0.2s;
    }

    .user-dropdown:hover .dropdown-icon {
        transform: rotate(180deg);
    }

    .dropdown-header {
        padding: 12px 16px;
        background: #fcfcfc;
    }

    .user-name {
        font-weight: 700;
        font-size: 0.9rem;
        color: #333;
        margin: 0;
    }

    .user-email {
        font-size: 0.75rem;
        color: #777;
        margin: 0;
    }

    .dropdown-divider {
        height: 1px;
        background: #eee;
        margin: 4px 0;
    }

    .dropdown-content a {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .logout-link {
        color: #e53935 !important;
    }

    .logout-link:hover {
        background-color: #fff5f5 !important;
    }

    .mobile-menu-toggle {
        display: none;
        flex-direction: column;
        gap: 5px;
        background: none;
        border: none;
        cursor: pointer;
        padding: 10px;
    }

    .mobile-menu-toggle .bar {
        width: 25px;
        height: 3px;
        background-color: var(--primary-blue);
        border-radius: 2px;
        transition: 0.3s;
    }

    @media (max-width: 992px) {
        .nav-content {
            display: none;
            position: absolute;
            top: 80px;
            left: 0;
            width: 100%;
            background: white;
            flex-direction: column;
            padding: 30px;
            gap: 25px;
            box-shadow: 0 10px 15px rgba(0,0,0,0.05);
            align-items: flex-start;
        }

        .nav-content.active {
            display: flex;
        }

        .nav-links {
            flex-direction: column;
            width: 100%;
        }

        .nav-actions {
            width: 100%;
            flex-direction: column;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .mobile-menu-toggle {
            display: flex;
        }

        .nav-links a.active::after {
            display: none;
        }
        
        .user-info {
            width: 100%;
            flex-direction: column;
            align-items: flex-start;
        }
        
        .user-dropdown {
            width: 100%;
        }
        
        .dropdown-content {
            position: static;
            box-shadow: none;
            display: block;
            min-width: 100%;
            background: #f8f9fa;
            border-radius: 4px;
            margin-top: 10px;
        }
    }
</style>

<script>
    document.getElementById('mobileMenuToggle').addEventListener('click', function() {
        document.getElementById('navContent').classList.toggle('active');
        this.classList.toggle('open');
    });
</script>
<?php /**PATH C:\Users\ADN GOLFE1\Desktop\FIL_ROUGE\resources\views/layouts/navigation.blade.php ENDPATH**/ ?>