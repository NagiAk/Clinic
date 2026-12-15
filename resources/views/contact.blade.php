@extends('layout')

@section('title', 'Contact')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Contact',
        'title' => 'Parlons de votre santé',
        'subtitle' => 'Une question, une demande de rendez-vous ? Notre secrétariat vous répond.',
    ])

    <section class="section pt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mb-4">
                    <div class="card h-100">
                        <div class="card-body p-4">
                            <h2 class="h5 mb-3">Coordonnées</h2>
                            <ul class="info-list">
                                <li>
                                    <span class="icon-bubble"><i class="fa-solid fa-location-dot"></i></span>
                                    <div><div class="k">Adresse</div><div class="v">{{ config('clinic.address') }}</div></div>
                                </li>
                                <li>
                                    <span class="icon-bubble"><i class="fa-solid fa-phone"></i></span>
                                    <div><div class="k">Téléphone</div><a class="v" href="tel:{{ preg_replace('/[^0-9+]/', '', config('clinic.phone')) }}">{{ config('clinic.phone') }}</a></div>
                                </li>
                                <li>
                                    <span class="icon-bubble"><i class="fa-regular fa-envelope"></i></span>
                                    <div><div class="k">E-mail</div><a class="v" href="mailto:{{ config('clinic.email') }}">{{ config('clinic.email') }}</a></div>
                                </li>
                                <li>
                                    <span class="icon-bubble sand"><i class="fa-regular fa-clock"></i></span>
                                    <div><div class="k">Horaires</div><div class="v">Lun – Sam · 8h30 – 18h30</div><div class="text-muted small">Urgences 24h/24</div></div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 mb-4">
                    <div class="booking-aside d-flex flex-column justify-content-between">
                        <div>
                            <span class="icon-bubble lg" style="background:rgba(255,255,255,.14);color:#fff"><i class="fa-regular fa-calendar-check"></i></span>
                            <h2 class="mt-4">Le plus simple : la demande en ligne</h2>
                            <p class="mb-0">Remplissez le formulaire en deux minutes. Le secrétariat vérifie les disponibilités et vous confirme le rendez-vous par e-mail.</p>
                            <div class="mini-step"><span class="n">1</span><div><strong>Vos coordonnées</strong><span>Nom, CIN, téléphone et e-mail</span></div></div>
                            <div class="mini-step"><span class="n">2</span><div><strong>La spécialité</strong><span>Et la date qui vous arrange</span></div></div>
                            <div class="mini-step"><span class="n">3</span><div><strong>La confirmation</strong><span>Envoyée par e-mail</span></div></div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('form') }}" class="btn btn-light btn-lg">Faire ma demande<i class="fa-solid fa-arrow-right ml-2 mr-0"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
