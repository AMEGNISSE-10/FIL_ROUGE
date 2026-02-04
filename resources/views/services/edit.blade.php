@extends('layouts.app')

@section('title', 'Modifier mon service | NovaCom')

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
        height: 140px; 
        resize: vertical;
        line-height: 1.5;
    }
    
    .upload-box {
        border: 2px dashed #ddd;
        padding: 40px;
        text-align: center;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        background-color: #fcfcfc;
    }
    
    .upload-box:hover { 
        border-color: var(--accent-orange); 
        background: #fff8f2;
        transform: translateY(-2px);
    }
    
    .upload-box p {
        color: #666;
        margin: 10px 0 0;
        font-weight: 500;
    }

    .upload-icon {
        font-size: 2rem;
        color: #aaa;
        transition: color 0.3s;
    }

    .upload-box:hover .upload-icon {
        color: var(--accent-orange);
    }
    
    #preview-img { 
        max-width: 100%; 
        max-height: 250px; 
        object-fit: cover; 
        margin-top: 20px; 
        display: none; 
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        animation: scaleIn 0.5s ease-out;
    }
    
    .price-input {
        position: relative;
    }
    
    .price-input::after {
        content: "XOF";
        position: absolute;
        right: 15px;
        top: 45px;
        font-weight: bold;
        color: #888;
    }

    .btn-submit {
        background-color: var(--accent-orange);
        color: white;
        font-weight: 700;
        box-shadow: 0 4px 15px rgba(255, 107, 0, 0.3);
    }
    
    .btn-submit:hover {
        background-color: #e65c00;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 107, 0, 0.4);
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

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .form-container {
            margin: 20px auto;
            padding: 25px;
        }
        
        .grid-inputs {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="container" style="padding-top: 40px; padding-bottom: 60px;">
    <div class="form-container">
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: var(--primary-blue); font-weight: 800; margin-bottom: 10px;">Modifier votre service</h1>
            <p style="color: #666; font-size: 1.1rem; max-width: 600px; margin: 0 auto;">Mettez à jour les détails de votre service pour attirer plus de clients.</p>
        </div>
        
        @if(session('success'))
            <div style="background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 8px; margin-bottom: 30px; border-left: 5px solid #2e7d32; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                <strong>Succès !</strong> {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 8px; margin-bottom: 30px; border-left: 5px solid #c62828; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                <strong>Erreur :</strong> {{ session('error') }}
            </div>
        @endif
        
        @if($errors->any())
            <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 8px; margin-bottom: 30px; border-left: 5px solid #c62828;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form id="serviceForm" action="{{ route('prestataire.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-section">
                <h3>1. Détails du service</h3>
                <div class="input-group">
                    <label>Titre de votre service</label>
                    <input type="text" name="title" placeholder="Ex: Je vais créer votre logo professionnel en 24h" required value="{{ old('title', $service->title) }}">
                    @error('title')
                        <span style="color: #dc3545; font-size: 0.85rem; margin-top: 5px; display: block;">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="grid-inputs">
                    <div class="input-group">
                        <label>Catégorie</label>
                        <select name="category" required>
                            <option value="">Choisir...</option>
                            <option value="Graphisme & Design" {{ old('category', $service->category ?? '') == 'Graphisme & Design' ? 'selected' : '' }}>Graphisme & Design</option>
                            <option value="Vidéo & Animation" {{ old('category', $service->category ?? '') == 'Vidéo & Animation' ? 'selected' : '' }}>Vidéo & Animation</option>
                            <option value="Voix-off & Audio" {{ old('category', $service->category ?? '') == 'Voix-off & Audio' ? 'selected' : '' }}>Voix-off & Audio</option>
                            <option value="Marketing Digital" {{ old('category', $service->category ?? '') == 'Marketing Digital' ? 'selected' : '' }}>Marketing Digital</option>
                            <option value="Développement Web" {{ old('category', $service->category ?? '') == 'Développement Web' ? 'selected' : '' }}>Développement Web</option>
                        </select>
                        @error('category')
                            <span style="color: #dc3545; font-size: 0.85rem; margin-top: 5px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="input-group price-input">
                        <label>Prix de départ (XOF)</label>
                        <input type="number" name="price" placeholder="50" required value="{{ old('price', $service->price) }}">
                        @error('price')
                            <span style="color: #dc3545; font-size: 0.85rem; margin-top: 5px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>2. Description & Visuel</h3>
                <div class="input-group">
                    <label>Description de votre offre</label>
                    <textarea name="description" placeholder="Expliquez ce que vous proposez, vos outils, vos délais..." required>{{ old('description', $service->description) }}</textarea>
                    @error('description')
                        <span style="color: #dc3545; font-size: 0.85rem; margin-top: 5px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label>Image de couverture (Portfolio)</label>
                    <div class="upload-box" onclick="document.getElementById('fileInput').click()">
                        <div class="upload-icon">Photo</div>
                        <p>Cliquez pour changer l'image ou glissez-déposez</p>
                        <input type="file" id="fileInput" name="service_image" hidden accept="image/*">
                        @if($service->service_image)
                            <img id="preview-img" src="{{ asset('storage/' . $service->service_image) }}" alt="Aperçu" style="display: block;">
                        @else
                            <img id="preview-img" src="" alt="Aperçu">
                        @endif
                    </div>
                    @error('service_image')
                        <span style="color: #dc3545; font-size: 0.85rem; margin-top: 5px; display: block;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div style="display: flex; gap: 20px; margin-top: 50px;">
                <button type="submit" class="btn btn-submit" style="flex: 2; padding: 16px; font-size: 1.1rem; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s ease;">Enregistrer les modifications</button>
                <a href="{{ route('prestataire.services.index') }}" class="btn btn-cancel" style="flex: 1; text-decoration: none; text-align: center; line-height: 50px; border-radius: 8px; transition: all 0.3s ease;">Annuler</a>
            </div>
        </form>
    </div>
</div>

<script>
    // Aperçu de l'image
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