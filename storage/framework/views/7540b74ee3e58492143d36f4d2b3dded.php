

<?php $__env->startSection('title', 'Modifier mon Profil | NovaCom'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .form-container {
        max-width: 800px;
        margin: 40px auto;
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        animation: slideInDown 0.6s ease-out;
    }
    
    .form-section { 
        margin-bottom: 35px;
        animation: fadeIn 0.6s ease-out;
    }
    
    .form-section h3 { 
        margin-bottom: 25px; 
        color: var(--primary-blue);
        border-bottom: 2px solid #eee;
        padding-bottom: 12px;
        font-weight: 700;
    }
    
    .grid-inputs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }
    
    .input-group { 
        margin-bottom: 20px;
    }
    
    .input-group label { 
        display: block; 
        margin-bottom: 10px; 
        font-weight: 600;
        color: #333;
        font-size: 0.95rem;
    }
    
    .input-group input, 
    .input-group select, 
    .input-group textarea {
        width: 100%;
        padding: 14px;
        border: 2px solid #eef2f6; 
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background-color: #f8f9fa;
    }
    
    .input-group input:focus, 
    .input-group select:focus, 
    .input-group textarea:focus {
        border-color: var(--primary-blue);
        background-color: #fff;
        box-shadow: 0 4px 12px rgba(0, 70, 173, 0.08);
        outline: none;
    }
    
    .input-group textarea { 
        height: 120px; 
        resize: vertical;
    }

    .avatar-preview-container {
        display: flex;
        align-items: center;
        gap: 25px;
        margin-bottom: 30px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 12px;
        border: 1px solid #eee;
    }

    .current-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .upload-btn-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
    }

    .btn-upload {
        border: 2px solid var(--primary-blue);
        color: var(--primary-blue);
        background-color: white;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-upload:hover {
        background-color: var(--primary-blue);
        color: white;
    }

    .upload-btn-wrapper input[type=file] {
        font-size: 100px;
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        cursor: pointer;
    }

    .skills-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }

    .skill-tag {
        background: #e3f2fd;
        color: #1976d2;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .skill-tag .remove {
        cursor: pointer;
        font-weight: bold;
        color: #d32f2f;
    }

    .btn-save {
        background-color: var(--primary-blue);
        color: white;
        padding: 16px;
        font-size: 1.1rem;
        border-radius: 8px;
        border: none;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 4px 15px rgba(0, 70, 173, 0.2);
    }

    .btn-save:hover {
        background-color: #003a8c;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 70, 173, 0.3);
    }

    .btn-cancel {
        display: block;
        text-align: center;
        padding: 16px;
        color: #666;
        text-decoration: none;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .grid-inputs { grid-template-columns: 1fr; }
        .form-container { padding: 25px; margin: 20px; }
        .avatar-preview-container { flex-direction: column; text-align: center; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container" style="padding-top: 40px; padding-bottom: 60px;">
    <div class="form-container">
        <div style="margin-bottom: 35px;">
            <h1 style="font-weight: 800; color: #333;">Modifier mon Profil</h1>
            <p style="color: #666;">Mettez à jour vos informations pour rester attractif auprès de la communauté.</p>
        </div>

        <?php if(session('success')): ?>
            <div style="background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 8px; margin-bottom: 30px; border-left: 5px solid #2e7d32;">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 8px; margin-bottom: 30px; border-left: 5px solid #c62828;">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route(Auth::user()->role . '.profile.update')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <!-- Section Image -->
            <div class="form-section">
                <h3>Photo de profil</h3>
                <div class="avatar-preview-container">
                    <?php if($profile->profile_image): ?>
                        <img src="<?php echo e(asset('storage/' . $profile->profile_image)); ?>" alt="Avatar" class="current-avatar" id="avatar-preview">
                    <?php else: ?>
                        <img src="<?php echo e(asset('images/default-avatar.png')); ?>" alt="Avatar par défaut" class="current-avatar" id="avatar-preview">
                    <?php endif; ?>
                    <div>
                        <div class="upload-btn-wrapper">
                            <button class="btn-upload" type="button">Choisir une nouvelle photo</button>
                            <input type="file" name="profile_image" id="profile_image_input" accept="image/*" />
                        </div>
                        <p style="font-size: 0.8rem; color: #888; margin-top: 10px;">Format JPG, PNG ou GIF. Max 2Mo.</p>
                    </div>
                </div>
            </div>

            <!-- Informations Personnelles -->
            <div class="form-section">
                <h3>Informations Personnelles</h3>
                <div class="grid-inputs">
                    <div class="input-group">
                        <label>Prénom</label>
                        <input type="text" name="first_name" value="<?php echo e(old('first_name', $profile->first_name)); ?>" placeholder="Votre prénom">
                        <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #d32f2f; font-size: 0.8rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="input-group">
                        <label>Nom</label>
                        <input type="text" name="last_name" value="<?php echo e(old('last_name', $profile->last_name)); ?>" placeholder="Votre nom">
                        <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #d32f2f; font-size: 0.8rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="input-group">
                    <label>Biographie</label>
                    <textarea name="bio" placeholder="Parlez-nous de vous..."><?php echo e(old('bio', $profile->bio)); ?></textarea>
                    <?php $__errorArgs = ['bio'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #d32f2f; font-size: 0.8rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="grid-inputs">
                    <div class="input-group">
                        <label>Téléphone</label>
                        <input type="text" name="phone" value="<?php echo e(old('phone', $profile->phone)); ?>" placeholder="Ex: +221 ...">
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #d32f2f; font-size: 0.8rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="input-group">
                        <label>Ville</label>
                        <input type="text" name="city" value="<?php echo e(old('city', $profile->city)); ?>" placeholder="Ex: Dakar, Abidjan...">
                        <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #d32f2f; font-size: 0.8rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>

            <?php if(Auth::user()->role === 'prestataire'): ?>
            <!-- Informations Professionnelles (Prestataire Uniquement) -->
            <div class="form-section">
                <h3>Informations Professionnelles</h3>
                <div class="grid-inputs">
                    <div class="input-group">
                        <label>Spécialité</label>
                        <input type="text" name="specialty" value="<?php echo e(old('specialty', $profile->specialty)); ?>" placeholder="Ex: Designer UI/UX">
                        <?php $__errorArgs = ['specialty'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #d32f2f; font-size: 0.8rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="input-group">
                        <label>Tarif Horaire (XOF)</label>
                        <input type="number" name="hourly_rate" value="<?php echo e(old('hourly_rate', $profile->hourly_rate)); ?>" placeholder="Ex: 5000">
                        <?php $__errorArgs = ['hourly_rate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #d32f2f; font-size: 0.8rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="input-group">
                    <label>Compétences (séparées par des virgules)</label>
                    <input type="text" name="skills_input" id="skills_input" placeholder="Ex: Photoshop, Laravel, SEO...">
                    <input type="hidden" name="skills" id="skills_hidden" value="<?php echo e(is_array($profile->skills) ? implode(',', $profile->skills) : ''); ?>">
                    <div class="skills-container" id="skills_container">
                        <?php if(is_array($profile->skills)): ?>
                            <?php $__currentLoopData = $profile->skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="skill-tag" data-skill="<?php echo e($skill); ?>">
                                    <?php echo e($skill); ?> <span class="remove" onclick="removeSkill('<?php echo e($skill); ?>')">&times;</span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </div>
                    <p style="font-size: 0.8rem; color: #888; margin-top: 10px;">Appuyez sur Entrée ou ajoutez une virgule pour valider une compétence.</p>
                </div>
            </div>
            <?php endif; ?>

            <div style="margin-top: 40px; display: grid; grid-template-columns: 1fr; gap: 15px;">
                <button type="submit" class="btn-save">Enregistrer les modifications</button>
                <a href="<?php echo e(route(Auth::user()->role . '.profile.show')); ?>" class="btn-cancel">Annuler et revenir au profil</a>
            </div>
        </form>
    </div>
</div>

<script>
    // Preview image localement
    document.getElementById('profile_image_input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('avatar-preview').src = event.target.result;
            }
            reader.readAsDataURL(file);
        }
    });

    // Gestion des compétences
    <?php if(Auth::user()->role === 'prestataire'): ?>
    const skillsInput = document.getElementById('skills_input');
    const skillsContainer = document.getElementById('skills_container');
    const skillsHidden = document.getElementById('skills_hidden');
    let skills = skillsHidden.value ? skillsHidden.value.split(',') : [];

    function updateSkillsDisplay() {
        skillsContainer.innerHTML = '';
        skills.forEach(skill => {
            if (skill.trim()) {
                const tag = document.createElement('div');
                tag.className = 'skill-tag';
                tag.innerHTML = `${skill} <span class="remove" onclick="removeSkill('${skill}')">&times;</span>`;
                skillsContainer.appendChild(tag);
            }
        });
        skillsHidden.value = skills.join(',');
    }

    function removeSkill(skillToRemove) {
        skills = skills.filter(s => s !== skillToRemove);
        updateSkillsDisplay();
    }

    skillsInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            const val = skillsInput.value.trim().replace(',', '');
            if (val && !skills.includes(val)) {
                skills.push(val);
                updateSkillsDisplay();
            }
            skillsInput.value = '';
        }
    });
    <?php endif; ?>
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ADN GOLFE1\Desktop\FIL_ROUGE\resources\views/profile-edit.blade.php ENDPATH**/ ?>