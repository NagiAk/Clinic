@extends('layout')

@section('title', 'Connexion')

@section('content')
    <section class="auth-wrap">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10">
                    <div class="card auth-card">
                        <div class="row no-gutters">
                            <div class="col-md-6 d-none d-md-block">
                                <div class="visual h-100">
                                    <img src="{{ asset('home.jpg') }}" alt="">
                                    <div class="overlay-text">
                                        <span class="chip mb-3" style="background:rgba(255,255,255,.16);color:#fff">Espace professionnel</span>
                                        <h2>Bon retour parmi nous</h2>
                                        <p>Gérez les rendez-vous, les patients et les plannings de la clinique.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-side">
                                    <h1 class="h3 mb-1">Se connecter</h1>
                                    <p class="text-muted mb-4">Accès réservé au personnel et aux médecins.</p>

                                    <form action="{{ route('toLogin') }}" method="post">
                                        @csrf
                                        <div class="form-group">
                                            <label for="email">Adresse e-mail</label>
                                            <div class="input-icon">
                                                <i class="fa-regular fa-envelope"></i>
                                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" autocomplete="username" autofocus required>
                                            </div>
                                            @error('email')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="password">Mot de passe</label>
                                            <div class="input-icon">
                                                <i class="fa-solid fa-lock"></i>
                                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="current-password" required>
                                            </div>
                                            @error('password')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-lg btn-block mt-4">Se connecter</button>
                                    </form>

                                    <p class="text-muted small mt-4 mb-0">Patient ? <a href="{{ route('form') }}" class="font-weight-bold">Demandez un rendez-vous en ligne</a>.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
