@extends('layouts.app')

@section('title', 'Inscription | NovaCom')

@section('styles')
    <style>
        .register-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            animation: slideInDown 0.6s ease-out;
        }
        .role-selection {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        .role-option {
            flex: 1;
            min-width: 120px;
            border: 2px solid #eef2f6;
            padding: 18px;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: fadeIn 0.6s ease-out;
        }
        .role-option:hover {
            transform: translateY(-4px);
            border-color: var(--primary-blue);
            box-shadow: 0 8px 20px rgba(0, 70, 173, 0.1);
        }
        .role-option.active {
            border-color: var(--primary-blue);
            background: linear-gradient(135deg, rgba(0, 70, 173, 0.05) 0%, rgba(0, 70, 173, 0.1) 100%);
            color: var(--primary-blue);
            animation: scaleIn 0.3s ease-out;
        }
        .form-group {
            margin-bottom: 18px;
            animation: fadeIn 0.6s ease-out;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
            font-size: 0.9rem;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 14px;
            border: 2px solid #eef2f6;
            border-radius: 10px;
            outline: none;
            transition: all 0.3s ease;
            font-family: inherit;
            background: #f8fafc;
        }
        .form-group input:focus, .form-group select:focus {
            border-color: var(--primary-blue);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(0, 70, 173, 0.05);
        }
        .submit-btn {
            width: 100%;
            border: none;
            padding: 16px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 15px;
            transition: all 0.3s ease;
            border-radius: 10px;
            color: white !important;
            font-weight: 700;
            background: var(--primary-blue);
            box-shadow: 0 4px 15px rgba(0, 70, 173, 0.25);
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            background: #00368a;
            box-shadow: 0 6px 20px rgba(0, 70, 173, 0.35);
        }

        /* Privacy Checkbox Box Styling */
        .privacy-box {
            background: #fdfdfd;
            border: 1px solid #eee;
            padding: 15px;
            border-radius: 10px;
            margin-top: 25px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            transition: all 0.3s ease;
        }
        .privacy-box:hover {
            border-color: #ddd;
            background: #fff;
        }
        .privacy-box input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 2px;
            cursor: pointer;
        }

        /* Modal Styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.6);
            backdrop-filter: blur(5px);
            animation: fadeIn 0.3s ease;
        }
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 0;
            border: none;
            width: 90%;
            max-width: 800px;
            border-radius: 15px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            max-height: 80vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            animation: slideInDown 0.4s ease;
        }
        .modal-header {
            padding: 20px 30px;
            background: #f8fafc;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-body {
            padding: 30px;
            overflow-y: auto;
            color: #444;
            line-height: 1.6;
        }
        .close-modal {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .close-modal:hover { color: #333; }

        @media (max-width: 480px) {
            .register-container { margin: 20px auto; padding: 20px; }
            .role-selection { flex-direction: column; }
        }
    </style>
@endsection

@section('content')
<div class="register-container">
    <h2 style="text-align: center; margin-bottom: 25px; color: var(--primary-blue); font-weight: 800;">Créez votre compte</h2>
    
    <p style="margin-bottom: 12px; font-weight: 600; color: #666; font-size: 0.95rem;">Je souhaite m'inscrire en tant que :</p>
    <div class="role-selection">
        <div class="role-option active" onclick="selectRole('prestataire', this)">
            <strong style="display: block; font-size: 1.1rem; margin-bottom: 5px;">Prestataire</strong>
            <small style="color: #888;">Je propose mes talents</small>
        </div>
        <div class="role-option" onclick="selectRole('client', this)">
            <strong style="display: block; font-size: 1.1rem; margin-bottom: 5px;">Client</strong>
            <small style="color: #888;">Je cherche des services</small>
        </div>
    </div>

    @if ($errors->any())
        <div style="background: #fff5f5; border-left: 4px solid #f56565; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px; color: #c53030; font-size: 0.9rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulaire Prestataire -->
    <form id="registerFormPrestataire" class="register-form active" action="{{ route('register') }}" method="POST">
        @csrf
        <input type="hidden" id="userRole" name="role" value="prestataire">
        
        <div class="form-group">
            <label>Nom complet</label>
            <input type="text" name="name" placeholder="Ex: Jean Dupont" required value="{{ old('name') }}">
        </div>
        <div class="form-group">
            <label>Email professionnel</label>
            <input type="email" name="email" placeholder="contact@exemple.com" required value="{{ old('email') }}">
        </div>
        <div class="form-group">
            <label>Votre spécialité principale</label>
            <select name="specialty" required>
                <option value="">-- Sélectionnez --</option>
                <option value="voix-off" {{ old('specialty') == 'voix-off' ? 'selected' : '' }}>Voix-off</option>
                <option value="graphiste" {{ old('specialty') == 'graphiste' ? 'selected' : '' }}>Graphisme</option>
                <option value="photographe" {{ old('specialty') == 'photographe' ? 'selected' : '' }}>Photographie</option>
                <option value="monteur-video" {{ old('specialty') == 'monteur-video' ? 'selected' : '' }}>Montage Vidéo</option>
            </select>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="8 caractères minimum" required>
        </div>
        <div class="form-group">
            <label>Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" placeholder="********" required>
        </div>

        <div class="privacy-box">
            <input type="checkbox" name="privacy_policy" id="pp_prestataire" required>
            <label for="pp_prestataire" style="font-size: 0.85rem; color: #666; line-height: 1.5; cursor: pointer;">
                J'accepte la <a href="javascript:void(0)" onclick="openPrivacyModal()" style="color: var(--primary-blue); text-decoration: underline; font-weight: 700;">politique de confidentialité</a> de NovaCom concernant la gestion de mes données.
            </label>
        </div>

        <button type="submit" class="submit-btn" style="background-color: var(--accent-orange); box-shadow: 0 4px 15px rgba(255,107,0,0.3);">S'inscrire comme Prestataire</button>
    </form>

    <!-- Formulaire Client -->
    <form id="registerFormClient" class="register-form" style="display: none;" action="{{ route('register') }}" method="POST">
        @csrf
        <input type="hidden" id="userRoleClient" name="role" value="client">
        
        <div class="form-group">
            <label>Nom complet ou Entreprise</label>
            <input type="text" name="name" placeholder="Ex: Nova Agency" required value="{{ old('name') }}">
        </div>
        <div class="form-group">
            <label>Email de contact</label>
            <input type="email" name="email" placeholder="email@entreprise.com" required value="{{ old('email') }}">
        </div>
        <div class="form-group">
            <label>Secteur d'activité</label>
            <input type="text" name="business_domain" placeholder="Ex: E-commerce, Marketing..." required value="{{ old('business_domain') }}">
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="********" required>
        </div>
        <div class="form-group">
            <label>Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" placeholder="********" required>
        </div>

        <div class="privacy-box">
            <input type="checkbox" name="privacy_policy" id="pp_client" required>
            <label for="pp_client" style="font-size: 0.85rem; color: #666; line-height: 1.5; cursor: pointer;">
                J'accepte la <a href="javascript:void(0)" onclick="openPrivacyModal()" style="color: var(--primary-blue); text-decoration: underline; font-weight: 700;">politique de confidentialité</a> de NovaCom.
            </label>
        </div>

        <button type="submit" class="submit-btn">S'inscrire comme Client</button>
    </form>

    <p style="text-align: center; margin-top: 25px; font-size: 0.9rem; color: #666;">
        Déjà inscrit ? <a href="{{ route('login') }}" style="color: var(--primary-blue); font-weight: 700; text-decoration: none;">Connectez-vous</a>
    </p>
</div>

<!-- Modal Privacy Policy -->
<div id="privacyModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 style="margin: 0; color: var(--primary-blue);">Politique de Confidentialité</h2>
            <span class="close-modal" onclick="closePrivacyModal()">&times;</span>
        </div>
        <div class="modal-body">
            @include('privacy-policy-content')
        </div>
        <div style="padding: 15px 30px; background: #f8fafc; border-top: 1px solid #eee; text-align: right;">
            <button class="btn btn-primary" onclick="closePrivacyModal()">J'ai compris</button>
        </div>
    </div>
</div>

<script>
    function selectRole(role, element) {
        document.querySelectorAll('.role-option').forEach(opt => opt.classList.remove('active'));
        element.classList.add('active');
        
        document.getElementById('userRole').value = role;
        document.getElementById('userRoleClient').value = role;
        
        const formPrestataire = document.getElementById('registerFormPrestataire');
        const formClient = document.getElementById('registerFormClient');
        
        if (role === 'prestataire') {
            formPrestataire.style.display = 'block';
            formClient.style.display = 'none';
        } else {
            formPrestataire.style.display = 'none';
            formClient.style.display = 'block';
        }
    }

    // Modal Logic
    const modal = document.getElementById('privacyModal');

    function openPrivacyModal() {
        modal.style.display = "block";
        document.body.style.overflow = "hidden"; // Prevent scroll
    }

    function closePrivacyModal() {
        modal.style.display = "none";
        document.body.style.overflow = "auto";
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            closePrivacyModal();
        }
    }

    @if(old('role'))
        selectRole('{{ old('role') }}', document.querySelector('.role-option:nth-child({{ old('role') == 'prestataire' ? 1 : 2 }})'));
    @endif
</script>
@endsection