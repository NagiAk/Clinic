<x-mail-frame title="Votre demande de rendez-vous">
    <p style="margin:0 0 16px;">Bonjour {{ $request->name }},</p>
    <p style="margin:0 0 16px;">Nous ne sommes malheureusement pas en mesure de donner suite à votre demande de rendez-vous en {{ $request->specialite->nom ?? 'consultation' }} pour le {{ $request->preferred_date->locale('fr')->isoFormat('D MMMM YYYY') }}.</p>
    @if ($request->decline_reason)
        <p style="margin:0 0 16px;padding:12px 14px;background:#f5f8f8;border-radius:10px;"><strong>Motif :</strong> {{ $request->decline_reason }}</p>
    @endif
    <p style="margin:0 0 16px;">Vous pouvez envoyer une nouvelle demande avec une autre date, ou nous appeler au {{ config('clinic.phone') }}.</p>
    <a href="{{ route('form') }}" style="display:inline-block;background:#1f7a8c;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:999px;font-weight:bold;">Nouvelle demande</a>
</x-mail-frame>
