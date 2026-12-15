@extends('layout')

@section('title', "Conditions d'utilisation")

@section('content')
    @include('partials.page-hero', ['eyebrow' => 'Informations légales', 'title' => "Conditions d'utilisation"])

    <section class="section pt-4">
        <div class="container">
            <div class="prose">
                <p>En accédant à nos services et en les utilisant, vous acceptez de respecter les conditions suivantes.</p>

                <h2>Utilisation des services</h2>
                <p>Nos services facilitent la prise et la gestion des rendez-vous médicaux. Vous vous engagez à les utiliser uniquement à des fins légales.</p>

                <h2>Confidentialité</h2>
                <p>Nous nous engageons à protéger votre vie privée. Consultez notre <a href="{{ route('health.index') }}">politique relative aux données de santé</a> pour savoir comment nous collectons, utilisons et protégeons vos informations.</p>

                <h2>Sécurité des comptes</h2>
                <p>Vous êtes responsable de la confidentialité de vos identifiants et de toute activité réalisée avec votre compte. Signalez-nous immédiatement toute utilisation non autorisée.</p>

                <h2>Limitation de responsabilité</h2>
                <p>Le service est fourni « en l'état ». Nous ne garantissons pas qu'il soit ininterrompu ou exempt d'erreurs et ne saurions être tenus responsables des dommages liés à son utilisation.</p>

                <h2>Modifications</h2>
                <p>Nous pouvons modifier ces conditions à tout moment. Continuer à utiliser nos services après une modification vaut acceptation des nouvelles conditions.</p>

                <h2>Nous contacter</h2>
                <ul>
                    <li>E-mail : <a href="mailto:{{ config('clinic.email') }}">{{ config('clinic.email') }}</a></li>
                    <li>Téléphone : {{ config('clinic.phone') }}</li>
                </ul>
            </div>
        </div>
    </section>
@endsection
