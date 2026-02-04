@extends('layouts.app')

@section('title', 'Modifier le Service')

@section('styles')
<style>
    .admin-container {
        padding: 40px 0;
        background: #f8fafc;
        min-height: 100vh;
    }
    .card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        border: 1px solid #f1f5f9;
        max-width: 600px;
        margin: 0 auto;
        padding: 30px;
    }
    .form-group { margin-bottom: 20px; }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #1e293b;
    }
    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }
    .btn-submit {
        background: var(--primary-blue);
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        border: none;
        font-weight: 700;
        cursor: pointer;
        width: 100%;
    }
</style>
@endsection

@section('content')
<div class="admin-container">
    <div class="container">
        <div style="max-width: 600px; margin: 0 auto 30px;">
            <a href="{{ route('admin.services.index') }}" style="text-decoration: none; color: #64748b; display: flex; align-items: center; gap: 5px;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Retour à la liste
            </a>
            <h1 style="margin-top: 15px; font-weight: 800; color: #1e293b;">Modifier le service</h1>
        </div>

        <div class="card">
            <form action="{{ route('admin.services.update', $service) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="title">Titre du service</label>
                    <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $service->title) }}" required>
                    @error('title') <p style="color:red; font-size:0.8rem;">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="category">Catégorie</label>
                    <input type="text" id="category" name="category" class="form-control" value="{{ old('category', $service->category) }}">
                    @error('category') <p style="color:red; font-size:0.8rem;">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="5" required>{{ old('description', $service->description) }}</textarea>
                    @error('description') <p style="color:red; font-size:0.8rem;">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="price">Prix (XOF)</label>
                    <input type="number" id="price" name="price" class="form-control" value="{{ old('price', $service->price) }}" required>
                    @error('price') <p style="color:red; font-size:0.8rem;">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-submit">Mettre à jour le service</button>
            </form>
        </div>
    </div>
</div>
@endsection
