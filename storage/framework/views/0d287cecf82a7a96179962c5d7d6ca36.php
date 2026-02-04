<footer style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-orange) 100%); color: white; padding: 50px 0 20px; text-align: center; margin-top: 60px;">
    <div class="container" style="margin-bottom: 30px; max-width: 1200px; margin-left: auto; margin-right: auto; padding: 0 20px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; text-align: left; margin-bottom: 30px;">
            <div>
                <h4 style="margin-bottom: 15px;">À propos</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 8px;"><a href="<?php echo e(url('/')); ?>" style="color: rgba(255,255,255,0.8); text-decoration: none;">Qui sommes-nous ?</a></li>
                    <li style="margin-bottom: 8px;"><a href="<?php echo e(url('/')); ?>" style="color: rgba(255,255,255,0.8); text-decoration: none;">Notre mission</a></li>
                    <li style="margin-bottom: 8px;"><a href="mailto:contact@novacom.com" style="color: rgba(255,255,255,0.8); text-decoration: none;">Contactez-nous</a></li>
                    <li style="margin-bottom: 8px;"><a href="<?php echo e(route('privacy.policy')); ?>" style="color: rgba(255,255,255,0.8); text-decoration: none;">Politique de confidentialité</a></li>
                </ul>
            </div>
            <div>
                <h4 style="margin-bottom: 15px;">Plateforme</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 8px;"><a href="<?php echo e(url('/')); ?>#how-it-works" style="color: rgba(255,255,255,0.8); text-decoration: none;">Comment ça marche</a></li>
                    <li style="margin-bottom: 8px;"><a href="<?php echo e(route('services.public_search')); ?>" style="color: rgba(255,255,255,0.8); text-decoration: none;">Explorer les services</a></li>
                    <li style="margin-bottom: 8px;"><a href="<?php echo e(route('offers.public_search')); ?>" style="color: rgba(255,255,255,0.8); text-decoration: none;">Trouver des missions</a></li>
                </ul>
            </div>
            <div>
                <h4 style="margin-bottom: 15px;">Compte</h4>
                <ul style="list-style: none; padding: 0;">
                    <?php
                        $adminFooter = Auth::guard('admin')->user();
                        $webUserFooter = Auth::user();
                    ?>
                    
                    <?php if($adminFooter || $webUserFooter): ?>
                        <?php
                            $roleFooter = $adminFooter ? 'admin' : $webUserFooter->role;
                            $dashboardRoute = $roleFooter === 'admin' ? route('admin.dashboard') : 
                                            ($roleFooter === 'prestataire' ? route('prestataire.dashboard') : route('client.dashboard'));
                        ?>
                        <li style="margin-bottom: 8px;"><a href="<?php echo e($dashboardRoute); ?>" style="color: rgba(255,255,255,0.8); text-decoration: none;">Tableau de bord</a></li>
                        <li style="margin-bottom: 8px;"><a href="<?php echo e($roleFooter === 'prestataire' ? route('prestataire.profile.show') : ($roleFooter === 'admin' ? route('admin.dashboard') : route('client.profile.show'))); ?>" style="color: rgba(255,255,255,0.8); text-decoration: none;">Mon Profil</a></li>
                    <?php else: ?>
                        <li style="margin-bottom: 8px;"><a href="<?php echo e(route('login')); ?>" style="color: rgba(255,255,255,0.8); text-decoration: none;">Connexion</a></li>
                        <li style="margin-bottom: 8px;"><a href="<?php echo e(route('register')); ?>" style="color: rgba(255,255,255,0.8); text-decoration: none;">Inscription</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <hr style="border: none; border-top: 1px solid rgba(255,255,255,0.2); margin: 30px 0;">
        <p style="opacity: 0.9;">&copy; <?php echo e(date('Y')); ?> NovaCom - Tous droits réservés.</p>
        <p style="font-size: 0.9rem; opacity: 0.8; margin-top: 10px;">Plateforme sécurisée de mise en relation entre créatifs et entreprises</p>
    </div>
</footer>
<?php /**PATH C:\Users\ADN GOLFE1\Desktop\FIL_ROUGE\resources\views/layouts/footer.blade.php ENDPATH**/ ?>