@extends('layouts::app')

@section('title', 'Connexion')

@section('body')
<main class="main">
    <div class="container py-5">
        <div class="mx-auto" style="max-width: 36rem;">
            <p class="text-uppercase text-muted small font-weight-bold mb-1">Mon compte</p>
            <h1 class="h3 mb-4">Se connecter</h1>

            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->has('login'))
                <div class="alert alert-danger" role="alert">{{ $errors->first('login') }}</div>
            @endif

            <form action="{{ route('customer.login') }}" method="POST" class="card border-0 shadow-sm">
                @csrf
                <input type="hidden" name="redirect" value="account.index">

                <div class="card-body p-4">
                    <div class="form-group">
                        <label for="login-email">Adresse e-mail</label>
                        <input id="login-email" name="email" type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" autocomplete="email" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="login-password">Mot de passe</label>
                        <input id="login-password" name="password" type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            autocomplete="current-password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-dark">Se connecter</button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
