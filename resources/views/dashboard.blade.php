@extends('layouts.app')

@section('content')
<div class="container" style="padding: 100px 0; text-align: center;">
    <h2>Redirection...</h2>
    <script>
        @php
            $adminDash = Auth::guard('admin')->user();
            $webUserDash = Auth::user();
            $roleDash = $adminDash ? 'admin' : ($webUserDash ? $webUserDash->role : '');
            $targetUrl = $roleDash === 'admin' ? route('admin.dashboard') : 
                        ($roleDash === 'prestataire' ? route('prestataire.dashboard') : 
                        ($roleDash === 'client' ? route('client.dashboard') : route('home')));
        @endphp
        window.location.href = "{{ $targetUrl }}";
    </script>
</div>
@endsection
