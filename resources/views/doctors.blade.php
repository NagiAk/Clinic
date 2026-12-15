@extends('layout')

@section('title', 'Nos médecins')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Notre équipe',
        'title' => 'Nos médecins',
        'subtitle' => 'Des spécialistes expérimentés et bienveillants, disponibles pour vous recevoir.',
    ])

    <section class="section pt-4">
        <div class="container">
            @if ($doctors->isEmpty())
                <div class="card text-center p-5">
                    <span class="icon-bubble lg mx-auto"><i class="fa-solid fa-user-doctor"></i></span>
                    <h3 class="h5 mt-3">L'équipe sera bientôt présentée ici</h3>
                    <p class="text-muted mb-0">En attendant, envoyez votre demande de rendez-vous et nous vous orienterons vers le bon spécialiste.</p>
                </div>
            @else
                <div class="row">
                    @foreach ($doctors as $i => $doctor)
                        @php
                            $name = $doctor->user->name ?? 'Médecin';
                            $initials = collect(explode(' ', $name))->filter()->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('');
                        @endphp
                        <div class="col-sm-6 col-lg-4 col-xl-3 mb-4">
                            <div class="card doctor-card h-100 reveal" style="transition-delay: {{ ($i % 4) * 70 }}ms">
                                <div class="avatar">
                                    @if (!empty($doctor->user->image))
                                        <img src="{{ asset('storage/' . $doctor->user->image) }}" alt="{{ $name }}" loading="lazy">
                                    @else
                                        {{ mb_strtoupper($initials) }}
                                    @endif
                                </div>
                                <h3>Dr {{ $name }}</h3>
                                @if ($doctor->specialite)
                                    <span class="chip">{{ $doctor->specialite->nom }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @include('partials.cta', ['title' => 'Consulter un de nos médecins', 'text' => 'Choisissez la spécialité dans le formulaire, nous vous attribuons le bon praticien.'])
@endsection
