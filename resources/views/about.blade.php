@extends('layout')

@section('title', 'À propos')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'À propos',
        'title' => 'Une clinique au service de Fès',
        'subtitle' => 'Offrir des soins de qualité, dans un cadre accueillant, avec une équipe qui prend le temps de vous écouter.',
    ])

    <section class="section pt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mb-5 mb-lg-0">
                    <div class="prose">
                        <p>Bienvenue à {{ config('clinic.name') }}. Nous nous engageons à offrir les meilleurs soins à notre communauté. Notre équipe de professionnels expérimentés veille à ce que vous receviez une prise en charge de grande qualité, dans un environnement confortable et accueillant.</p>

                        <h2>Notre mission</h2>
                        <p>Améliorer la santé et le bien-être de nos patients grâce à des soins complets et bienveillants. Nous répondons aux besoins propres à chaque personne et contribuons à une communauté en meilleure santé.</p>

                        <h2>Notre équipe</h2>
                        <p>Médecins, infirmiers et personnel administratif travaillent ensemble pour vous offrir un service et un accompagnement exceptionnels. Chacun partage la même passion : votre santé.</p>
                        <p><a href="{{ route('doctors.index') }}" class="font-weight-bold">Découvrir nos médecins <i class="fa-solid fa-arrow-right ml-1"></i></a></p>

                        <h2>Nos services</h2>
                        <ul>
                            <li>Bilans de santé et examens de routine</li>
                            <li>Consultations spécialisées dans plusieurs disciplines</li>
                            <li>Dépistages préventifs</li>
                            <li>Suivi des maladies chroniques</li>
                            <li>Vaccinations</li>
                        </ul>
                        <p>Merci de votre confiance. Nous sommes heureux de vous accompagner vers vos objectifs de santé.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card side-card">
                        <div class="card-body p-4">
                            <h2 class="h5 mb-3">Nous contacter</h2>
                            <ul class="info-list">
                                <li><span class="icon-bubble"><i class="fa-solid fa-location-dot"></i></span><div><div class="k">Adresse</div><div class="v">{{ config('clinic.address') }}</div></div></li>
                                <li><span class="icon-bubble"><i class="fa-solid fa-phone"></i></span><div><div class="k">Téléphone</div><div class="v">{{ config('clinic.phone') }}</div></div></li>
                                <li><span class="icon-bubble"><i class="fa-regular fa-envelope"></i></span><div><div class="k">E-mail</div><div class="v">{{ config('clinic.email') }}</div></div></li>
                            </ul>
                            <a href="{{ route('form') }}" class="btn btn-primary btn-block mt-3">Prendre rendez-vous</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
