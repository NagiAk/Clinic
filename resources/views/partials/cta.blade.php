<section class="pb-5 mb-4">
    <div class="container">
        <div class="cta-band reveal">
            <div class="row align-items-center position-relative" style="z-index:1">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <h2>{{ $title ?? "Besoin d'un rendez-vous ?" }}</h2>
                    <p>{{ $text ?? 'Envoyez votre demande en ligne, nous revenons vers vous rapidement.' }}</p>
                </div>
                <div class="col-lg-4 text-lg-right">
                    <a href="{{ route('form') }}" class="btn btn-light btn-lg"><i class="fa-regular fa-calendar-check"></i>Prendre rendez-vous</a>
                </div>
            </div>
        </div>
    </div>
</section>
