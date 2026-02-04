@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create New Service</h2>
    
    <form action="{{ route('prestataire.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
        </div>
        
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
        </div>
        
        <div class="form-group">
            <label for="requirements">Requirements</label>
            <textarea name="requirements" id="requirements" class="form-control" rows="3">{{ old('requirements') }}</textarea>
        </div>
        
        <div class="form-group">
            <label for="price">Price</label>
            <input type="number" name="price" id="price" class="form-control" step="0.01" value="{{ old('price') }}">
        </div>
        
        <div class="form-group">
            <label for="estimated_duration">Estimated Duration (days)</label>
            <input type="number" name="estimated_duration" id="estimated_duration" class="form-control" value="{{ old('estimated_duration') }}">
        </div>
        
        <div class="form-group">
            <label for="tags">Tags (comma separated)</label>
            <input type="text" name="tags" id="tags" class="form-control" placeholder="design, development, marketing" value="{{ old('tags') }}">
        </div>
        
        <div class="form-group">
            <label for="service_image">Service Image</label>
            <input type="file" name="service_image" id="service_image" class="form-control">
        </div>
        
        <button type="submit" class="btn btn-primary">Publish Service</button>
        <a href="{{ route('prestataire.services.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection