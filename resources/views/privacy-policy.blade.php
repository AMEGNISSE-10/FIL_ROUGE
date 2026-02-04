@extends('layouts.app')

@section('title', 'Politique de Confidentialité | NovaCom')

@section('content')
<div class="container" style="padding-top: 60px; padding-bottom: 80px; max-width: 900px;">
    <div style="background: white; padding: 50px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); animation: fadeIn 0.8s ease-out;">
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: var(--primary-blue); font-weight: 800; border-bottom: 3px solid var(--accent-orange); padding-bottom: 15px; display: inline-block;">Politique de Confidentialité</h1>
        </div>
        
        @include('privacy-policy-content')

        <div style="margin-top: 50px; padding-top: 30px; border-top: 1px solid #eee; text-align: center;">
            <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 12px 30px; font-weight: 700; text-decoration: none; box-shadow: 0 4px 15px rgba(0, 70, 173, 0.2);">Retour à l'inscription</a>
        </div>
    </div>
</div>
@endsection
