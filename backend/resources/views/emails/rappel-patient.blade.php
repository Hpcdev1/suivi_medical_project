<!DOCTYPE html>
<html lang="fr">
<body style="margin:0;padding:24px;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#0b1f33;">
  <table role="presentation" width="100%" style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:16px;overflow:hidden;">
    <tr>
      <td style="background:linear-gradient(135deg,#15897f,#0b1f33);padding:28px 32px;color:#ffffff;">
        <div style="font-size:13px;letter-spacing:2px;text-transform:uppercase;opacity:.8;">{{ config('app.name') }}</div>
        <div style="font-size:24px;font-weight:bold;margin-top:6px;">Rappel de rendez-vous</div>
      </td>
    </tr>
    <tr>
      <td style="padding:32px;">
        <p style="margin:0 0 16px;font-size:16px;">Bonjour {{ $rdv->patient->user->name }},</p>
        <p style="margin:0 0 20px;font-size:15px;line-height:1.6;">
          Nous vous rappelons votre prochain rendez-vous à l'hôpital.
        </p>
        <table role="presentation" width="100%" style="background:#effcf9;border-radius:12px;padding:18px;">
          <tr><td style="font-size:14px;line-height:1.9;">
            <strong>Date :</strong> {{ $rdv->date_heure->format('d/m/Y') }}<br>
            <strong>Heure :</strong> {{ $rdv->date_heure->format('H:i') }}<br>
            <strong>Médecin :</strong> Dr {{ $rdv->medecin->user->name }} ({{ $rdv->medecin->specialite }})<br>
            @if($rdv->motif)<strong>Motif :</strong> {{ $rdv->motif }}<br>@endif
          </td></tr>
        </table>
        <p style="margin:20px 0 0;font-size:14px;line-height:1.6;color:#475569;">
          Merci de vous présenter 15 minutes à l'avance avec votre carnet de santé.
          En cas d'empêchement, contactez l'hôpital dès que possible.
        </p>
      </td>
    </tr>
    <tr>
      <td style="padding:16px 32px;background:#f8fafc;font-size:12px;color:#94a3b8;">
        Message automatique — merci de ne pas répondre.
      </td>
    </tr>
  </table>
</body>
</html>
