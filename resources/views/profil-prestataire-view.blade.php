@extends('layouts.app')

@section('title', 'Profil Prestataire | NovaCom')

@section('styles')
<style>
    .profile-header-bg {
        height: 200px;
        background: linear-gradient(45deg, var(--primary-blue), #0046ad);
        margin-bottom: -100px;
    }
    .profile-layout {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 30px;
        padding-bottom: 50px;
    }

    .sidebar-profile {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        text-align: center;
        height: fit-content;
        position: relative;
        z-index: 10;
    }
    
    .profile-avatar {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 5px solid white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        object-fit: cover;
    }
    
    .stat-badge {
        display: inline-block;
        background: #eef2f7;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        margin: 5px;
        color: var(--primary-blue);
    }

    .main-content-profile {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    
    .tabs {
        display: flex;
        border-bottom: 2px solid #eee;
        margin-bottom: 30px;
        overflow-x: auto;
    }
    
    .tab {
        padding: 10px 25px;
        cursor: pointer;
        font-weight: 600;
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    
    .tab.active {
        border-bottom-color: var(--primary-blue);
        color: var(--primary-blue);
    }

    .portfolio-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .portfolio-item {
        height: 150px;
        background: #f8f9fa;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #eee;
    }
    
    .portfolio-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .review {
        padding: 20px 0;
        border-bottom: 1px solid #eee;
    }
    
    .stars { color: #f1c40f; }

    @media (max-width: 992px) {
        .profile-layout { grid-template-columns: 1fr; }
        .sidebar-profile { margin-top: 50px; }
    }
</style>
@endsection

@section('content')
    <div class="profile-header-bg"></div>

    <main class="container">
        <div class="profile-layout">
            <aside class="sidebar-profile">
                <img src="{{ asset('images/default-avatar.png') }}" alt="Profil" class="profile-avatar">
                <h2>Profil Prestataire</h2>
                <p style="color: var(--primary-blue); font-weight: 600;">Expert NovaCom</p>
                
                <div style="margin: 20px 0;">
                    <span class="stat-badge">4.9/5 (24 avis)</span>
                    <span class="stat-badge">Local</span>
                </div>

                <div style="text-align: left; margin-top: 30px;">
                    <p><strong>Tarif :</strong> À partir de 150.000 XOF</p>
                    <p><strong>Réponse :</strong> &lt; 2 heures</p>
                </div>

                @auth
                    @if(Auth::user()->role === 'prestataire')
                        <a href="{{ route('prestataire.profile.edit') }}" class="btn btn-primary" style="width: 100%; margin-top: 30px; display: block; text-align: center;">Modifier mon profil</a>
                    @else
                        <button class="btn btn-primary" style="width: 100%; margin-top: 30px;">Contacter l'expert</button>
                    @endif
                @endauth
            </aside>

            <section class="main-content-profile">
                <div class="tabs">
                    <div class="tab active" data-target="about">À propos</div>
                    <div class="tab" data-target="portfolio">Portfolio</div>
                    <div class="tab" data-target="reviews">Avis (24)</div>
                </div>

                <div id="about-section" class="tab-content">
                    <h3>Bio professionnelle</h3>
                    <p style="margin: 15px 0; color: #666; line-height: 1.6;">
                        Spécialiste en création de contenus vidéo publicitaires depuis plus de 5 ans. J'accompagne les startups et PME dans la définition de leur identité visuelle animée.
                    </p>
                    
                    <h3>Compétences</h3>
                    <div style="margin-top: 10px;">
                        <span class="stat-badge">Motion Design</span>
                        <span class="stat-badge">Montage Vidéo</span>
                        <span class="stat-badge">Storyboarding</span>
                    </div>
                </div>

                <div id="portfolio-section" class="tab-content" style="display: none;">
                    <h3>Portfolio</h3>
                    <div class="portfolio-grid" style="margin-top: 20px;">
                        <div class="portfolio-item"><div style="padding: 50px; text-align: center; color: #aaa;">Projet 1</div></div>
                        <div class="portfolio-item"><div style="padding: 50px; text-align: center; color: #aaa;">Projet 2</div></div>
                        <div class="portfolio-item"><div style="padding: 50px; text-align: center; color: #aaa;">Projet 3</div></div>
                    </div>
                </div>

                <div id="reviews-section" class="tab-content" style="display: none;">
                    <h3>Derniers Avis</h3>
                    <div class="review">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <strong>Agence DigitalX</strong>
                            <span class="stars">★★★★★</span>
                        </div>
                        <p style="font-size: 0.9rem; color: #555;">Excellent travail sur notre campagne. Rapide et créatif !</p>
                    </div>
                </div>
            </section>
        </div>
    </main>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('.tab');
        const contents = document.querySelectorAll('.tab-content');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = tab.getAttribute('data-target');

                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                contents.forEach(c => c.style.display = 'none');
                document.getElementById(target + '-section').style.display = 'block';
            });
        });
    });
</script>
@endsection
