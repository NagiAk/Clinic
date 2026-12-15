<x-mail-frame title="Votre rendez-vous est confirmé">
    <p style="margin:0 0 16px;">Bonjour {{ $fullname }},</p>
    <p style="margin:0 0 16px;">Nous avons le plaisir de vous confirmer votre rendez-vous :</p>
    <table role="presentation" cellspacing="0" cellpadding="6" style="font-size:14px;margin-bottom:20px;background:#eaf5f7;border-radius:10px;width:100%;">
        <tr><td style="color:#6b8089;padding-left:14px;">Date</td><td style="color:#0f2a33;font-weight:bold;">{{ $date }}</td></tr>
        <tr><td style="color:#6b8089;padding-left:14px;">Heure</td><td style="color:#0f2a33;font-weight:bold;">{{ $time }}</td></tr>
        <tr><td style="color:#6b8089;padding-left:14px;">Médecin</td><td>Dr {{ $doctor }} — {{ $specialite }}</td></tr>
    </table>
    <p style="margin:0 0 8px;">Merci de vous présenter 15 minutes avant l'heure prévue, muni(e) de votre CIN.</p>
    <p style="margin:0;">Pour annuler ou déplacer ce rendez-vous, appelez-nous au {{ config('clinic.phone') }}.</p>
</x-mail-frame>
