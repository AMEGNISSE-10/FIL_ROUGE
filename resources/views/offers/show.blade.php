@extends('layouts.app')

@section('title', $offer->title . ' | NovaCom')

@section('styles')
<style>
    .offer-header {
        background: white;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .offer-badge {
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
    
    .offer-title {
        color: #333;
        font-weight: 800;
        font-size: 2.2rem;
        margin-bottom: 15px;
        line-height: 1.3;
    }

    .offer-meta {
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
        .offer-title { font-size: 1.8rem; }
        .offer-header, .main-content, .sidebar-card { padding: 25px; }
        .offer-meta { flex-direction: column; align-items: flex-start; gap: 10px; }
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

    .btn-edit { background: var(--accent-orange); color: white; }
    .btn-back { background: #f8f9fa; color: #666; }

    .btn-action:hover { transform: translateY(-2px); }

    .offer-image {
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

    @media (max-width: 768px) {
        .info-grid { grid-template-columns: 1fr; }
        .offer-title { font-size: 1.8rem; }
    }
</style>
@endsection

@section('content')
<div class="container" style="padding-top: 40px; padding-bottom: 60px;">
    
    <div class="offer-header">
        @if($offer->category)
            <span class="offer-badge badge-category">{{ $offer->category }}</span>
        @endif
        <h1 class="offer-title">{{ $offer->title }}</h1>
        <div class="offer-meta" style="display: flex; align-items: center; gap: 15px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                @if($offer->user->profile && $offer->user->profile->profile_image)
                    <img src="{{ asset('storage/' . $offer->user->profile->profile_image) }}" alt="{{ $offer->user->name }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                @else
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #eef2f7; display: flex; align-items: center; justify-content: center; font-weight: bold; color: var(--primary-blue); border: 2px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">{{ substr($offer->user->name, 0, 1) }}</div>
                @endif
                <span style="font-weight: 700; color: #333;">{{ $offer->user->name }}</span>
            </div>
            <span style="color: #666;">• Publiée le {{ $offer->created_at->format('d/m/Y') }}</span>
            <span style="color: #666;">• {{ $offer->location ?? 'À distance' }}</span>
        </div>
    </div>

    <div class="info-grid">
        <div class="main-content">
            @if($offer->service_image)
                <img src="{{ asset('storage/' . $offer->service_image) }}" alt="{{ $offer->title }}" class="offer-image">
            @endif

            <h3>Description du projet</h3>
            <div style="line-height: 1.8; color: #444; font-size: 1.05rem; white-space: pre-line;">
                {{ $offer->description }}
            </div>
        </div>

        <div>
            <div class="sidebar-card">
                <div style="color: #888; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; font-weight: 600;">Budget Estimé</div>
                <div class="price-tag">{{ number_format($offer->price, 0, ',', ' ') }} XOF</div>
                
                @if(Auth::check() && Auth::id() === $offer->user_id)
                    <a href="{{ route('client.offers.edit', $offer->id) }}" class="btn-action btn-edit">Modifier l'offre</a>
                @elseif(Auth::check() && Auth::user()->role === 'prestataire')
                    <a href="{{ route('prestataire.messages.show', $offer->user_id) }}" class="btn-action btn-edit" style="background: var(--primary-blue);">Contacter le client</a>
                @elseif(!Auth::check())
                    <a href="{{ route('login') }}" class="btn-action btn-edit">Connectez-vous pour postuler</a>
                @endif
                
                <a href="{{ route('offers.public_search') }}" class="btn-action btn-back">Retour aux offres</a>
            </div>

            <div class="sidebar-card" style="text-align: left;">
                <h4 style="margin-top: 0; color: #333;">Statistiques</h4>
                <div class="stat-row">
                    <span>Vues</span>
                    <strong>{{ $offer->views_count ?? 0 }}</strong>
                </div>
                <div class="stat-row">
                    <span>Candidatures</span>
                    <strong>{{ $offer->orders_count ?? 0 }}</strong> <!-- Assuming orders relate to applications/bids -->
                </div>
                <div class="stat-row">
                    <span>État</span>
                    <strong style="color: #28a745;">Publiée</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
