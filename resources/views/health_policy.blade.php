@extends('layout')

@section('title', 'Données de santé')

@section('content')
    @include('partials.page-hero', ['eyebrow' => 'Informations légales', 'title' => 'Politique relative aux données de santé'])

    <section class="section pt-4">
        <div class="container">
            <div class="prose">
                <p>Nous nous engageons à protéger la confidentialité et la sécurité de vos informations de santé. Cette politique explique comment nous les collectons, les utilisons et les protégeons.</p>

                <h2>Collecte</h2>
                <p>Nous collectons les informations de santé que vous nous fournissez directement ou que nous transmettent vos professionnels de santé. Elles servent à organiser vos soins et à améliorer nos services.</p>

                <h2>Utilisation</h2>
                <p>Vos informations servent à vous prodiguer des soins, à planifier vos rendez-vous et à communiquer avec les professionnels qui vous suivent. Elles peuvent aussi être analysées pour améliorer nos services.</p>

                <h2>Protection</h2>
                <p>Nous appliquons des mesures de sécurité pour empêcher tout accès, usage ou divulgation non autorisé : chiffrement, contrôle des accès et stockage sécurisé.</p>

                <h2>Partage</h2>
                <p>Vos informations peuvent être partagées avec les professionnels de santé impliqués dans vos soins, lorsque la loi l'exige, ou avec votre consentement.</p>

                <h2>Vos droits</h2>
                <p>Vous pouvez accéder à vos informations de santé, les faire corriger ou demander leur suppression, ainsi que limiter leur utilisation et leur partage.</p>

                <h2>Modifications</h2>
                <p>Cette politique peut évoluer. Toute modification sera publiée sur ce site.</p>

                <h2>Nous contacter</h2>
                <ul>
                    <li>E-mail : <a href="mailto:{{ config('clinic.email') }}">{{ config('clinic.email') }}</a></li>
                    <li>Téléphone : {{ config('clinic.phone') }}</li>
                </ul>
            </div>
        </div>
    </section>
@endsection
