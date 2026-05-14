@extends('layouts.app')

@section('content')
<style>
     @keyframes gradientAnimation {
        0% { background-position: 20% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 20% 50%; }
    }
    /* 1. O Fundo da TELA com o seu degradê Roxo e Rosa */
   body {
          background: var(--bg-gradient) !important;
        background-size: 400% 400% !important;
        animation: gradientAnimation 10s ease infinite !important;
        border: none !important;
        color: white !important;
        font-weight: bold !important;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
     .custom-card-form {
        border: none !important;
        border-radius: 20px !important;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        color: white !important;
        backdrop-filter: blur(5px);
    }
    /* 2. Centraliza o card na tela */
    .login-container {
        min-height: calc(100vh - 100px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 15px;
    }

    /* 3. O Card Branco por cima do fundo colorido */
    .login-card {
        background-color: #ffffff;
        border: none;
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3); /* Sombra um pouco maior para destacar do fundo */
        padding: 2.5rem;
        width: 100%;
        max-width: 450px;
    }

    /* 4. Título e Subtítulo (Igual anteriormente) */
    .login-card h2 {
        color: #333333;
        font-weight: 800;
        margin-bottom: 0.5rem;
        text-align: center;
        font-size: 1.8rem;
    }

    .login-card .subtitle {
        text-align: center;
        color: #6c757d;
        font-size: 0.95rem;
        margin-bottom: 2rem;
    }

    /* 5. Estilo das Labels */
    .form-label {
        font-weight: 600;
        color: #4a4a5e;
        font-size: 0.9rem;
    }

    /* 6. Estilo dos Inputs */
    .form-control {
        border-radius: 12px;
        padding: 0.8rem 1rem;
        border: 1px solid #e4e4e7;
        background-color: #fafafa;
        color: #333;
        transition: all 0.3s ease;
    }

    .form-control::placeholder {
        color: #adb5bd;
    }

    /* Quando clica no input (Focus) */
    .form-control:focus {
        border-color: var(--bg-gradient) !important;
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(216, 27, 96, 0.15);
        outline: none;
    }

    /* 7. O Botão (Escuro para dar contraste com o card branco e combinar com o fundo) */
    .btn-submit {
        background-color:var(--text-primary)!important;
        border: none;
        padding: 14px;
        font-weight: 700;
        letter-spacing: 0.5px;
        border-radius: 12px;
        color: #ffffff9a;
        transition: all 0.3s ease;
        text-transform: uppercase;
        font-size: 1rem;
        width: 100%;
        margin-top: 10px;
    }

    .btn-submit:hover {
        background-color: var(--bg-gradient);
        background-size: 400% 400% !important;
        animation: gradientAnimation 10s ease infinite !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(58, 2, 86, 0.4);
        color: #ffffff8f;
    }

    /* Link "Esqueceu a senha" */
    .forgot-link {
        color: #d81b60;
        text-decoration: none;
        font-weight: 700;
    }
    
    .forgot-link:hover {
        text-decoration: underline;
    }
</style>

<div class="login-container">
    <div class="login-card">
        <h2>Tela de Login</h2>
        <p>Faça login para acessar a lista de carros</p>
        <form method="POST" action="{{ route('login.authenticate') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="email" class="form-control" name="email" required>
                <label class="form-label mt-3">Senha</label>
                <input type="password" class="form-control" name="password" required>
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid">
                <button type="submit" class="btn-submit">Entrar</button>
            </div>
        </form>
    </div>
</div>
@endsection