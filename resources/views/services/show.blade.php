@extends('layouts.app')

@section('title', $service->title . ' | NovaCom')

@section('styles')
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
@endsection

@section('content')
<div class="container" style="padding-top: 40px; padding-bottom: 60px;">
    
    <div class="service-header">
        @if($service->category)
            <span class="service-badge badge-category">{{ $service->category }}</span>
        @endif
        <h1 class="service-title">{{ $service->title }}</h1>
        <div class="service-meta" style="display: flex; align-items: center; gap: 15px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                @if($service->user->profile && $service->user->profile->profile_image)
                    <img src="{{ asset('storage/' . $service->user->profile->profile_image) }}" alt="{{ $service->user->name }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                @else
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #eef2f7; display: flex; align-items: center; justify-content: center; font-weight: bold; color: var(--primary-blue); border: 2px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">{{ substr($service->user->name, 0, 1) }}</div>
                @endif
                <span style="font-weight: 700; color: #333;">{{ $service->user->name }}</span>
            </div>
            @if($service->created_at)
                <span style="color: #666;">• Publié le {{ $service->created_at->format('d/m/Y') }}</span>
            @endif
            @if($service->reviews->count() > 0)
                <span style="background: #fff9c4; color: #f57f17; padding: 4px 12px; border-radius: 20px; font-weight: 700; font-size: 0.85rem;">★ {{ number_format($service->reviews->avg('rating'), 1) }} ({{ $service->reviews->count() }} avis)</span>
            @endif
        </div>
    </div>

    <div class="info-grid">
        <div class="main-content">
            @if($service->service_image)
                <img src="{{ asset('storage/' . $service->service_image) }}" alt="{{ $service->title }}" class="service-image">
            @endif

            <h3>Description du service</h3>
            <div style="line-height: 1.8; color: #444; font-size: 1.05rem; white-space: pre-line;">
                {{ $service->description }}
            </div>

            @if($service->requirements)
                <h3>Prérequis</h3>
                <div style="line-height: 1.8; color: #444; font-size: 1.05rem; white-space: pre-line;">
                    {{ $service->requirements }}
                </div>
            @endif

            <!-- Reviews Section -->
            <h3>Avis clients</h3>
            
            @forelse($reviews as $review)
                <div class="review-card">
                    <div class="review-header">
                        <strong>{{ $review->user->name }}</strong>
                        <div class="stars">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    ★
                                @else
                                    ☆
                                @endif
                            @endfor
                        </div>
                    </div>
                    <p style="margin: 10px 0; color: #555;">{{ $review->comment }}</p>
                    <small style="color: #888;">{{ $review->created_at->format('d/m/Y') }}</small>
                </div>
            @empty
                <p style="color: #888; text-align: center; padding: 20px;">Aucun avis pour le moment.</p>
            @endforelse

            <!-- Review Form -->
            @auth
                <div class="review-form">
                    <h4 style="margin-top: 0; color: #333;">Laisser un avis</h4>
                    <form action="{{ route('client.reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $service->id }}">
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 10px; font-weight: 600; color: #333;">Note</label>
                            <div class="rating-selector">
                                @for($i = 1; $i <= 5; $i++)
                                    <button type="button" class="rating-star" data-rating="{{ $i }}">☆</button>
                                @endfor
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
            @endauth
        </div>

        <div>
            <div class="sidebar-card">
                <div style="color: #888; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; font-weight: 600;">Prix de départ</div>
                <div class="price-tag">{{ number_format($service->price, 0, ',', ' ') }} XOF</div>
                
                @if($service->estimated_duration)
                    <div style="color: #666; margin-top: 10px;">
                        Durée estimée: {{ $service->estimated_duration }} jour(s)
                    </div>
                @endif
                
                @if(Auth::check() && Auth::id() !== $service->user_id)
                    <a href="{{ route(Auth::user()->role . '.messages.show', $service->user_id) }}" class="btn-action btn-contact">Contacter le prestataire</a>
                @elseif(!Auth::check())
                    <a href="{{ route('login') }}" class="btn-action btn-contact">Connectez-vous pour contacter</a>
                @endif
                <a href="{{ route('services.public_search') }}" class="btn-action btn-back">Retour à la recherche</a>
            </div>

            <div class="sidebar-card" style="text-align: left;">
                <h4 style="margin-top: 0; color: #333;">À propos du prestataire</h4>
                <div class="stat-row">
                    <span>Nom</span>
                    <strong>{{ $service->user->name }}</strong>
                </div>
                
                @if($service->user->profile && $service->user->profile->specialty)
                    <div class="stat-row">
                        <span>Spécialité</span>
                        <strong>{{ $service->user->profile->specialty }}</strong>
                    </div>
                @endif
                
                <div class="stat-row">
                    <span>Services publiés</span>
                    <strong>{{ $service->user->services->count() }}</strong>
                </div>
                
                @if($service->user->profile && $service->user->profile->bio)
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                        <p style="color: #666; font-size: 0.95rem; line-height: 1.6;">{{ $service->user->profile->bio }}</p>
                    </div>
                @endif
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
@endsection