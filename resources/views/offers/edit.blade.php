@extends('layouts.app')

@section('title', 'Modifier mon offre | NovaCom')

@section('styles')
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
        margin-bottom: 30px; 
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
        height: 140px; 
        resize: vertical;
    }
    
    .upload-box {
        border: 2px dashed #ddd;
        padding: 30px;
        text-align: center;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        background-color: #fcfcfc;
    }
    
    .upload-box:hover { 
        border-color: var(--primary-blue); 
        background: #f0f7ff;
    }
    
    #preview-img { 
        max-width: 100%; 
        max-height: 250px; 
        object-fit: cover; 
        margin-top: 20px; 
        border-radius: 8px;
        display: block;
    }
    
    .btn-submit {
        background-color: var(--primary-blue);
        color: white;
        font-weight: 700;
        box-shadow: 0 4px 15px rgba(0, 70, 173, 0.3);
    }
    
    .btn-submit:hover {
        background-color: #00368a;
        transform: translateY(-2px);
    }

    .btn-cancel {
        background-color: white;
        color: #666;
        border: 2px solid #eef2f6;
        font-weight: 600;
    }

    .btn-cancel:hover {
        background-color: #f8f9fa;
        color: #333;
        border-color: #ddd;
    }

    @media (max-width: 768px) {
        .form-container { margin: 20px; padding: 25px; }
        .grid-inputs { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="container" style="padding-top: 40px; padding-bottom: 60px;">
    <div class="form-container">
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: var(--primary-blue); font-weight: 800; margin-bottom: 10px;">Modifier votre offre</h1>
            <p style="color: #666; font-size: 1.1rem;">Mettez à jour les détails de votre projet pour attirer les meilleurs prestataires.</p>
        </div>
        
        @if($errors->any())
            <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 8px; margin-bottom: 30px; border-left: 5px solid #c62828;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('client.offers.update', $offer->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-section">
                <h3>1. Informations générales</h3>
                <div class="input-group">
                    <label>Titre de l'offre</label>
                    <input type="text" name="title" value="{{ old('title', $offer->title) }}" required>
                </div>
                
                <div class="grid-inputs">
                    <div class="input-group">
                        <label>Catégorie</label>
                        <select name="category" required>
                            @foreach(['Graphisme & Design', 'Développement Web', 'Marketing Digital', 'Rédaction & Traduction', 'Vidéo & Animation', 'Business', 'Autre'] as $cat)
                                <option value="{{ $cat }}" {{ (old('category', $offer->category) == $cat) ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <label>Budget estimé (XOF)</label>
                        <input type="number" name="budget" value="{{ old('budget', $offer->price) }}" required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>2. Détails & Visuel</h3>
                <div class="input-group">
                    <label>Description détaillée</label>
                    <textarea name="description" required>{{ old('description', $offer->description) }}</textarea>
                </div>

                <div class="input-group">
                    <label>Image de référence (Optionnel)</label>
                    <div class="upload-box" onclick="document.getElementById('fileInput').click()">
                        <div style="font-size: 2rem; color: #aaa; margin-bottom: 10px;">Photo</div>
                        <p>Cliquez pour changer l'image</p>
                        <input type="file" id="fileInput" name="offer_image" hidden accept="image/*">
                        @if($offer->service_image)
                            <img id="preview-img" src="{{ asset('storage/' . $offer->service_image) }}" alt="Aperçu actuel">
                        @else
                            <img id="preview-img" src="" alt="Aperçu" style="display:none;">
                        @endif
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 20px; margin-top: 50px;">
                <button type="submit" class="btn btn-submit" style="flex: 2; padding: 16px; font-size: 1.1rem; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s ease;">Enregistrer les modifications</button>
                <a href="{{ route('client.offers.index') }}" class="btn btn-cancel" style="flex: 1; text-decoration: none; text-align: center; line-height: 50px; border-radius: 8px; transition: all 0.3s ease;">Annuler</a>
            </div>
        </form>
    </div>
</div>

<script>
    const fileInput = document.getElementById('fileInput');
    const previewImg = document.getElementById('preview-img');

    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewImg.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
