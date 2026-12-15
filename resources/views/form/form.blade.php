@extends('layout')

@section('title', 'Demande de rendez-vous')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Rendez-vous en ligne',
        'title' => 'Demander un rendez-vous',
        'subtitle' => 'Deux minutes suffisent. Nous vous confirmons le créneau par e-mail.',
    ])

    <section class="section pt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mb-4">
                    @if (session('success'))
                        <div class="alert alert-success d-flex align-items-center mb-4">
                            <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    <div class="card form-card">
                        <div class="card-body">
                            <form action="{{ route('sendForm') }}" method="POST" novalidate>
                                @csrf

                                <p class="form-section-title">Vos informations</p>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="name">Nom et prénom</label>
                                        <div class="input-icon">
                                            <i class="fa-regular fa-user"></i>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Ex. Amina Benali" autocomplete="name" required>
                                        </div>
                                        @error('name')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="cin">CIN</label>
                                        <div class="input-icon">
                                            <i class="fa-regular fa-id-card"></i>
                                            <input type="text" class="form-control @error('cin') is-invalid @enderror" id="cin" name="cin" value="{{ old('cin') }}" placeholder="Ex. AB123456" required>
                                        </div>
                                        @error('cin')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="email">Adresse e-mail</label>
                                        <div class="input-icon">
                                            <i class="fa-regular fa-envelope"></i>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="vous@exemple.com" autocomplete="email" required>
                                        </div>
                                        @error('email')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="phone">Téléphone</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-phone"></i>
                                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="06 12 34 56 78" autocomplete="tel" inputmode="numeric" required>
                                        </div>
                                        @error('phone')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <p class="form-section-title mt-2">Votre rendez-vous</p>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="specialite">Spécialité</label>
                                        <select class="form-control @error('specialite') is-invalid @enderror" id="specialite" name="specialite" required>
                                            <option value="">Choisir une spécialité</option>
                                            @foreach ($specialites as $sp)
                                                <option value="{{ $sp->id }}" {{ old('specialite') == $sp->id ? 'selected' : '' }}>{{ $sp->nom }}</option>
                                            @endforeach
                                        </select>
                                        @error('specialite')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="availability">Date souhaitée</label>
                                        <input type="date" class="form-control @error('availability') is-invalid @enderror" id="availability" name="availability" value="{{ old('availability') }}" min="{{ now()->addDay()->toDateString() }}" required>
                                        @error('availability')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mt-3" style="gap:1rem">
                                    <p class="text-muted small mb-0"><i class="fa-solid fa-lock mr-1"></i>Vos données restent confidentielles. <a href="{{ route('health.index') }}">En savoir plus</a></p>
                                    <button type="submit" class="btn btn-primary btn-lg">Envoyer la demande<i class="fa-solid fa-arrow-right ml-2 mr-0"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="booking-aside">
                        <h2>Comment ça marche</h2>
                        <p class="mb-0">Votre demande est transmise au secrétariat de la clinique.</p>
                        <div class="mini-step"><span class="n">1</span><div><strong>Envoyez le formulaire</strong><span>Avec la spécialité et la date souhaitée</span></div></div>
                        <div class="mini-step"><span class="n">2</span><div><strong>Nous vérifions</strong><span>Un créneau vous est attribué</span></div></div>
                        <div class="mini-step"><span class="n">3</span><div><strong>Confirmation par e-mail</strong><span>Avec la date et l'heure</span></div></div>
                        <hr style="border-color:rgba(255,255,255,.15)" class="my-4">
                        <p class="small mb-1" style="color:rgba(255,255,255,.7)">Une urgence ou une question ?</p>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('clinic.phone')) }}" class="text-white font-weight-bold"><i class="fa-solid fa-phone mr-2"></i>{{ config('clinic.phone') }}</a>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
