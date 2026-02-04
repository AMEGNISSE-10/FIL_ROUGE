@extends('layouts.app')

@section('title', 'Mon Profil | NovaCom')

@section('styles')
<style>
    .profile-header-bg {
        height: 200px;
        background: linear-gradient(45deg, var(--primary-blue), #0046ad);
        margin-bottom: -100px;
        animation: slideInDown 0.6s ease-out;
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
        animation: slideInLeft 0.6s ease-out;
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
        animation: slideInRight 0.6s ease-out;
    }

    .tabs {
        display: flex;
        border-bottom: 2px solid #eee;
        margin-bottom: 30px;
    }
    .tab {
        padding: 10px 25px;
        cursor: pointer;
        font-weight: 600;
        border-bottom: 3px solid transparent;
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
    }

    .review {
        padding: 20px 0;
        border-bottom: 1px solid #eee;
    }
    .review-header { 
        display: flex; 
        justify-content: space-between; 
        margin-bottom: 10px; 
    }
    .stars { color: #f1c40f; }

    @media (max-width: 900px) {
        .profile-layout { grid-template-columns: 1fr; }
        .profile-header-bg { height: 150px; margin-bottom: -75px; }
        .profile-avatar { width: 120px; height: 120px; }
        .main-content-profile { padding: 25px; }
        .tabs { overflow-x: auto; white-space: nowrap; }
        .tab { padding: 10px 15px; font-size: 0.9rem; }
    }
</style>
@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('.tab');
        const sections = {
            'À propos': document.getElementById('about-section'),
            'Mon Portfolio': document.getElementById('portfolio-section'),
            'Avis': document.getElementById('reviews-section')
        };

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs
                tabs.forEach(t => t.classList.remove('active'));
                // Add active class to clicked tab
                tab.classList.add('active');

                // Hide all sections
                Object.values(sections).forEach(section => {
                    if (section) section.style.display = 'none';
                });

                // Show target section
                const tabText = tab.innerText.split(' (')[0];
                if (sections[tabText]) {
                    sections[tabText].style.display = 'block';
                }
            });
        });
    });
</script>
@endsection

@section('content')
    <div class="profile-header-bg"></div>

    <main class="container">
        <div class="profile-layout">
            <aside class="sidebar-profile">
                @if($profile->profile_image)
                    <img src="{{ asset('storage/' . $profile->profile_image) }}" alt="{{ $user->name }}" class="profile-avatar">
                @else
                    <img src="{{ asset('images/default-avatar.png') }}" alt="Avatar par défaut" class="profile-avatar">
                @endif
                
                <h2>{{ $profile->first_name && $profile->last_name ? $profile->first_name . ' ' . $profile->last_name : $user->name }}</h2>
                <p style="color: var(--primary-blue); font-weight: 600;">
                    {{ $profile->specialty ?? ($user->role === 'prestataire' ? 'Prestataire Créatif' : 'Client') }}
                </p>
                
                <div style="margin: 20px 0;">
                    @php 
                        $reviewCount = $user->receivedReviews->count();
                        $avgRating = $user->receivedReviews->avg('rating') ?: 0;
                    @endphp
                    <span class="stat-badge">{{ number_format($avgRating, 1) }}/5 ({{ $reviewCount }} avis)</span>
                    @if($profile->city)
                        <span class="stat-badge">{{ $profile->city }}</span>
                    @endif
                </div>

                <div style="text-align: left; margin-top: 30px;">
                    @if($profile->hourly_rate)
                        <p><strong>Tarif :</strong> À partir de {{ number_format($profile->hourly_rate, 0) }} XOF</p>
                    @endif
                    <p><strong>Membre depuis :</strong> {{ $user->created_at->format('M Y') }}</p>
                </div>

                @if(Auth::check() && Auth::id() === $user->id)
                    <a href="{{ route(Auth::user()->role === 'prestataire' ? 'prestataire.profile.edit' : 'client.profile.edit') }}" class="btn btn-primary" style="width: 100%; margin-top: 30px; text-decoration: none; display: block;">Modifier mon profil</a>
                    
                    @if($user->role === 'prestataire')
                        <a href="{{ route('prestataire.services.create') }}" class="btn btn-orange" style="width: 100%; margin-top: 10px; display: block; text-align: center; text-decoration: none;">Publier un service</a>
                    @else
                        <a href="{{ route('client.offers.create') }}" class="btn btn-orange" style="width: 100%; margin-top: 10px; display: block; text-align: center; text-decoration: none;">Publier une offre</a>
                    @endif
                @elseif(Auth::check() && Auth::user()->role === 'admin')
                    <div style="margin-top: 30px; padding: 15px; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
                        <p style="margin: 0; font-size: 0.85rem; color: #64748b; font-weight: 600;">ADMINISTRATION</p>
                        <form action="{{ route('admin.users.delete', $user) }}" method="POST" onsubmit="return confirm('Supprimer cet utilisateur ?')" style="margin-top: 10px;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="width: 100%; padding: 8px; font-size: 0.85rem;">Supprimer le compte</button>
                        </form>
                    </div>
                @endif
            </aside>

            <section class="main-content-profile">
                @if(session('success'))
                    <div style="background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="tabs">
                    <div class="tab active">À propos</div>
                    <div class="tab">{{ $user->role === 'prestataire' ? 'Le Portfolio' : 'Les Projets' }}</div>
                    <div class="tab">Avis ({{ $reviewCount }})</div>
                </div>

                <div id="about-section">
                    <h3>Bio professionnelle</h3>
                    <p style="margin: 15px 0; color: #666; line-height: 1.6;">
                        {{ $profile->bio ?? "Aucune bio renseignée pour le moment. Présentez-vous aux autres membres de la communauté !" }}
                    </p>
                    
                    @if($profile->skills && count($profile->skills) > 0)
                        <h3 style="margin-top: 30px;">Compétences</h3>
                        <div style="margin-top: 10px;">
                            @foreach($profile->skills as $skill)
                                <span class="stat-badge">{{ $skill }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div id="portfolio-section" style="display: none;">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                        <h3 style="margin: 0;">{{ $user->role === 'prestataire' ? 'Ses Services (Portfolio)' : 'Ses Offres & Projets' }}</h3>
                        @if(Auth::check() && Auth::id() === $user->id)
                        <div style="display: flex; gap: 10px;">
                            <a href="{{ Auth::user()->role === 'prestataire' ? route('prestataire.services.index') : route('client.offers.index') }}" class="btn btn-outline" style="padding: 8px 15px; font-size: 0.85rem;">Gérer</a>
                            <a href="{{ Auth::user()->role === 'prestataire' ? route('prestataire.services.create') : route('client.offers.create') }}" class="btn btn-primary" style="padding: 8px 15px; font-size: 0.85rem;">+ Nouveau</a>
                        </div>
                        @endif
                    </div>
                    <div class="portfolio-grid mt-20" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
                        @if($user->role === 'prestataire')
                            @forelse($user->services as $service)
                                <div class="portfolio-item" style="background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #eee;">
                                    @if($service->service_image)
                                        <img src="{{ asset('storage/' . $service->service_image) }}" alt="{{ $service->title }}" style="width: 100%; height: 120px; object-fit: cover;">
                                    @else
                                        <div style="height: 120px; background: #f0f4f8; display: flex; align-items: center; justify-content: center; color: #bcccdc;">Service</div>
                                    @endif
                                    <div style="padding: 12px;">
                                        <h5 style="margin: 0; font-size: 0.95rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $service->title }}</h5>
                                        <a href="{{ route('services.show_public', $service->id) }}" style="display: block; margin-top: 8px; font-size: 0.8rem; color: var(--primary-blue); text-decoration: none; font-weight: 600;">Voir les détails</a>
                                    </div>
                                </div>
                            @empty
                                <div class="portfolio-item" style="grid-column: 1 / -1; min-height: 150px; display: flex; align-items: center; justify-content: center; color: #888; border: 2px dashed #eee; border-radius: 12px;">
                                    Aucun service publié
                                </div>
                            @endforelse
                        @else
                            @forelse($user->offers as $offer)
                                <div class="portfolio-item" style="background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #eee;">
                                    @if($offer->offer_image)
                                        <img src="{{ asset('storage/' . $offer->offer_image) }}" alt="{{ $offer->title }}" style="width: 100%; height: 120px; object-fit: cover;">
                                    @else
                                        <div style="height: 120px; background: #f0f4f8; display: flex; align-items: center; justify-content: center; color: #bcccdc;">Offre</div>
                                    @endif
                                    <div style="padding: 12px;">
                                        <h5 style="margin: 0; font-size: 0.95rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $offer->title }}</h5>
                                        <a href="{{ route('client.offers.show', $offer->id) }}" style="display: block; margin-top: 8px; font-size: 0.8rem; color: var(--primary-blue); text-decoration: none; font-weight: 600;">Voir les détails</a>
                                    </div>
                                </div>
                            @empty
                                <div class="portfolio-item" style="grid-column: 1 / -1; min-height: 150px; display: flex; align-items: center; justify-content: center; color: #888; border: 2px dashed #eee; border-radius: 12px;">
                                    Aucune offre publiée
                                </div>
                            @endforelse
                        @endif
                    </div>
                </div>

                <div id="reviews-section" style="display: none;">
                    <h3>{{ Auth::user()->role === 'prestataire' ? 'Mes Derniers Avis' : 'Avis Reçus' }}</h3>
                    <div style="margin-top: 20px;">
                    @forelse(Auth::user()->receivedReviews->take(5) as $review)
                        <div class="review" style="padding: 15px; border-bottom: 1px solid #eee; margin-bottom: 15px;">
                            <div class="review-header" style="display: flex; justify-content: space-between; align-items: center;">
                                <strong>{{ $review->user->name }}</strong>
                                <span class="stars" style="color: #f1c40f; font-size: 0.9rem;">
                                    @for($i = 1; $i <= 5; $i++)
                                        {{ $i <= $review->rating ? '★' : '☆' }}
                                    @endfor
                                </span>
                            </div>
                            <p style="font-size: 0.9rem; color: #555; margin: 10px 0;">{{ $review->comment }}</p>
                            <small style="color: #999;">{{ $review->created_at->diffForHumans() }}</small>
                        </div>
                    @empty
                        <p style="color: #888; font-style: italic; text-align: center; padding: 30px;">Aucun avis pour l'instant.</p>
                    @endforelse
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script>
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                // Add active class to clicked tab
                tab.classList.add('active');
                
                // Hide all sections
                document.getElementById('about-section').style.display = 'none';
                document.getElementById('portfolio-section').style.display = 'none';
                document.getElementById('reviews-section').style.display = 'none';
                
                // Show corresponding section
                const tabText = tab.textContent.trim();
                if (tabText === 'À propos') {
                    document.getElementById('about-section').style.display = 'block';
                } else if (tabText === 'Mon Portfolio' || tabText === 'Mes Projets') {
                    document.getElementById('portfolio-section').style.display = 'block';
                } else if (tabText.startsWith('Avis')) {
                    document.getElementById('reviews-section').style.display = 'block';
                }
            });
        });
    </script>
@endsection