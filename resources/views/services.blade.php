@extends('layout')

@section('title', 'Nos services')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Nos services',
        'title' => 'Des soins complets, au même endroit',
        'subtitle' => 'De la consultation de routine au suivi spécialisé, notre équipe vous accompagne à chaque étape.',
    ])

    <section class="section pt-4">
        <div class="container">
            <div class="row">
                @foreach ([
                    ['fa-solid fa-stethoscope', 'Consultation générale', 'Bilan de santé, examens de routine, renouvellement d\'ordonnances et orientation vers le bon spécialiste.'],
                    ['fa-solid fa-baby', 'Pédiatrie', 'Suivi de la croissance, vaccinations et soins adaptés aux enfants, du nourrisson à l\'adolescent.'],
                    ['fa-solid fa-heart-pulse', 'Cardiologie', 'Dépistage, électrocardiogramme et suivi des maladies cardiovasculaires.'],
                    ['fa-solid fa-bone', 'Orthopédie', 'Prise en charge des douleurs articulaires, fractures et troubles musculo-squelettiques.'],
                    ['fa-solid fa-person-pregnant', 'Gynécologie', 'Suivi gynécologique, grossesse et santé de la femme à tous les âges.'],
                    ['fa-solid fa-truck-medical', 'Urgences', 'Un accueil des urgences pour les situations qui ne peuvent pas attendre.'],
                ] as $i => [$icon, $title, $text])
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="feature reveal" style="transition-delay: {{ ($i % 3) * 80 }}ms">
                            <span class="icon-bubble lg"><i class="{{ $icon }}"></i></span>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.cta')
@endsection
