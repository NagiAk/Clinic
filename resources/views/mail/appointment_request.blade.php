<x-mail-frame title="Nouvelle demande de rendez-vous">
    <p style="margin:0 0 16px;">Une demande vient d'être envoyée depuis le site.</p>
    <table role="presentation" cellspacing="0" cellpadding="6" style="font-size:14px;margin-bottom:20px;">
        <tr><td style="color:#6b8089;">Patient</td><td style="color:#0f2a33;font-weight:bold;">{{ $request->name }}</td></tr>
        <tr><td style="color:#6b8089;">CIN</td><td>{{ $request->cin }}</td></tr>
        <tr><td style="color:#6b8089;">E-mail</td><td>{{ $request->email }}</td></tr>
        <tr><td style="color:#6b8089;">Téléphone</td><td>{{ $request->phone }}</td></tr>
        <tr><td style="color:#6b8089;">Spécialité</td><td>{{ $request->specialite->nom ?? '—' }}</td></tr>
        <tr><td style="color:#6b8089;">Date souhaitée</td><td>{{ $request->preferred_date->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</td></tr>
    </table>
    <a href="{{ route('requests.show', $request) }}" style="display:inline-block;background:#1f7a8c;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:999px;font-weight:bold;">Traiter la demande</a>
</x-mail-frame>
