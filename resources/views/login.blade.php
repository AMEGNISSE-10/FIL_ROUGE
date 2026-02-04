@extends('layouts.app')

@section('title', 'Connexion | NovaCom')

@section('content')
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .login-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 100px);
            background-color: #f4f7f6;
            padding: 20px;
        }
        .login-card {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            animation: slideInDown 0.6s ease-out;
        }
        .login-card h2 {
            text-align: center;
            margin-bottom: 30px;
            color: var(--dark-bg);
        }
        .form-group {
            margin-bottom: 20px;
            animation: fadeIn 0.6s ease-out;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            outline: none;
            transition: all 0.3s ease;
        }
        .form-group input:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(0, 70, 173, 0.1);
            transform: scale(1.02);
        }
        .forgot-pass {
            display: block;
            text-align: right;
            font-size: 0.85rem;
            color: var(--primary-blue);
            text-decoration: none;
            margin-top: -10px;
            margin-bottom: 25px;
            transition: 0.3s ease;
        }
        .forgot-pass:hover {
            opacity: 0.8;
            text-decoration: underline;
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            font-size: 1rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            transform: translateY(-2px);
        }
        @media (max-width: 480px) {
            .login-card {
                padding: 25px;
            }
            .login-card h2 {
                font-size: 1.5rem;
            }
            .form-group {
                margin-bottom: 15px;
            }
            .form-group input {
                padding: 10px;
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">
            <h2>Bon retour !</h2>
            
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Adresse Email</label>
                    <input type="email" name="email" class="form-control" placeholder="nom@exemple.com" required>
                </div>
                
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <a href="#" class="forgot-pass">Mot de passe oublié ?</a>

                <button type="submit" class="btn btn-primary btn-login">Se connecter</button>
            </form>
            
            @if ($errors->any())
                <div class="alert alert-danger mt-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

    <script>
        // À la charge de la page, vérifier si l'utilisateur est déjà connecté
        window.addEventListener('load', function() {
        });
    </script>

@endsection

@section('scripts')
@endsection