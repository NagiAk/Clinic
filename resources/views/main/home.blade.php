@extends('layout')

@section('content')
    {{-- Hero --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <span class="eyebrow">Clinique à Fès · depuis 2024</span>
                    <h1>Des soins attentifs, <span class="accent">près de chez vous.</span></h1>
                    <p class="lead">Consultations, spécialistes et urgences au cœur de Fès. Demandez votre rendez-vous en ligne en deux minutes, nous vous confirmons le créneau par e-mail.</p>
                    <div class="d-flex flex-wrap" style="gap:.75rem">
                        <a href="{{ route('form') }}" class="btn btn-primary btn-lg"><i class="fa-regular fa-calendar-check"></i>Prendre rendez-vous</a>
                        <a href="{{ route('doctors.index') }}" class="btn btn-outline-primary btn-lg">Voir nos médecins</a>
                    </div>
                    <div class="trust">
                        <div><div class="num">{{ max($doctorsCount, 1) }}+</div><div class="lbl">Médecins spécialistes</div></div>
                        <div><div class="num">{{ max($specialites->count(), 1) }}</div><div class="lbl">Spécialités</div></div>
                        <div><div class="num">24/7</div><div class="lbl">Accueil des urgences</div></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-media pl-lg-4">
                        <div class="photo"><img src="{{ asset('home.jpg') }}" alt="Façade de la clinique à Fès"></div>
                        <div class="float-card two">
                            <span class="icon-bubble"><i class="fa-solid fa-shield-heart"></i></span>
                            <div><strong>Données protégées</strong><span>Dossiers confidentiels</span></div>
                        </div>
                        <div class="float-card one">
                            <span class="icon-bubble sand"><i class="fa-regular fa-clock"></i></span>
                            <div><strong>Réponse rapide</strong><span>Confirmation par e-mail</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Why us --}}
    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow">Pourquoi nous choisir</span>
                <h2>Une prise en charge pensée pour vous</h2>
                <p>Une équipe expérimentée, un environnement accueillant et des réponses claires dès la première visite.</p>
            </div>
            <div class="row">
                @foreach ([
                    ['fa-solid fa-heart-pulse', 'Traitements efficaces', 'Notre expérience auprès de milliers de patients nous prépare à prendre soin de la personne qui compte le plus : vous.'],
                    ['fa-solid fa-user-doctor', 'Des spécialistes reconnus', 'Nous travaillons avec des médecins qualifiés dans chaque discipline, disponibles et à l\'écoute.'],
                    ['fa-solid fa-house-medical', 'Un cadre accueillant', 'Des locaux modernes et confortables, pensés pour que chaque visite se passe sereinement.'],
                    ['fa-solid fa-stethoscope', 'Le bon diagnostic', 'Nos experts posent un diagnostic précis et vous proposent le plan de soins adapté, dès le départ.'],
                ] as $i => [$icon, $title, $text])
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="feature reveal" style="transition-delay: {{ $i * 80 }}ms">
                            <span class="icon-bubble lg"><i class="{{ $icon }}"></i></span>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How it works --}}
    <section class="section bg-canvas">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4 mb-5 mb-lg-0 reveal">
                    <span class="eyebrow">Rendez-vous en ligne</span>
                    <h2 class="mt-2 mb-3" style="font-size:clamp(1.8rem,3vw,2.4rem)">Trois étapes, sans attente au téléphone</h2>
                    <p class="text-muted mb-4">Remplissez le formulaire, notre secrétariat vérifie les disponibilités et vous confirme le créneau par e-mail.</p>
                    <a href="{{ route('form') }}" class="btn btn-primary">Commencer ma demande</a>
                </div>
                <div class="col-lg-8">
                    <div class="row steps">
                        @foreach ([
                            ['Envoyez votre demande', 'Indiquez vos coordonnées, la spécialité souhaitée et la date qui vous convient.'],
                            ['Nous vérifions', 'Le secrétariat attribue un créneau disponible avec le bon médecin.'],
                            ['Vous êtes confirmé', 'Vous recevez la confirmation par e-mail avec la date et l\'heure.'],
                        ] as $i => [$title, $text])
                            <div class="col-md-4 mb-4 mb-md-0">
                                <div class="step reveal" style="transition-delay: {{ $i * 100 }}ms">
                                    <span class="n">{{ $i + 1 }}</span>
                                    <h3>{{ $title }}</h3>
                                    <p>{{ $text }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Explore --}}
    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow">Découvrir la clinique</span>
                <h2>Tout ce dont vous avez besoin</h2>
            </div>
            <div class="row">
                @foreach ([
                    [route('services.index'), 'fa-solid fa-notes-medical', '', 'Nos services', 'Consultations générales, pédiatrie, cardiologie et bien plus encore.'],
                    [route('doctors.index'), 'fa-solid fa-user-doctor', 'sand', 'Nos médecins', 'Une équipe expérimentée et bienveillante, prête à vous accompagner.'],
                    [route('contact.index'), 'fa-solid fa-headset', 'ink', 'Nous contacter', 'Une question ? Écrivez-nous ou appelez le secrétariat.'],
                ] as $i => [$href, $icon, $tone, $title, $text])
                    <div class="col-md-4 mb-4">
                        <a href="{{ $href }}" class="tile reveal" style="transition-delay: {{ $i * 80 }}ms">
                            <div class="media icon-media {{ $tone }}"><i class="{{ $icon }}"></i></div>
                            <div class="body">
                                <h3>{{ $title }}</h3>
                                <p>{{ $text }}</p>
                                <span class="more">En savoir plus<i class="fa-solid fa-arrow-right"></i></span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            @if ($specialites->isNotEmpty())
                <div class="text-center mt-3 reveal">
                    <p class="text-muted mb-3" style="font-weight:700">Spécialités disponibles</p>
                    <div class="d-flex flex-wrap justify-content-center" style="gap:.5rem">
                        @foreach ($specialites as $sp)
                            <span class="chip"><i class="fa-solid fa-circle-check"></i>{{ $sp->nom }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- CTA --}}
    <section class="pb-5 mb-4">
        <div class="container">
            <div class="cta-band reveal">
                <div class="row align-items-center position-relative" style="z-index:1">
                    <div class="col-lg-8 mb-4 mb-lg-0">
                        <h2>Besoin d'un rendez-vous ?</h2>
                        <p>Envoyez votre demande en ligne, nous revenons vers vous rapidement.</p>
                    </div>
                    <div class="col-lg-4 text-lg-right">
                        <a href="{{ route('form') }}" class="btn btn-light btn-lg"><i class="fa-regular fa-calendar-check"></i>Prendre rendez-vous</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
