<!DOCTYPE html>
<html lang="fr">
<body style="margin:0;padding:24px;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#0b1f33;">
  <table role="presentation" width="100%" style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:16px;overflow:hidden;">
    <tr>
      <td style="background:linear-gradient(135deg,#0b1f33,#15897f);padding:28px 32px;color:#ffffff;">
        <div style="font-size:13px;letter-spacing:2px;text-transform:uppercase;opacity:.8;">{{ config('app.name') }}</div>
        <div style="font-size:24px;font-weight:bold;margin-top:6px;">Rendez-vous à venir</div>
      </td>
    </tr>
    <tr>
      <td style="padding:32px;">
        <p style="margin:0 0 16px;font-size:16px;">Bonjour Dr {{ $rdv->medecin->user->name }},</p>
        <p style="margin:0 0 20px;font-size:15px;line-height:1.6;">
          Un rendez-vous approche dans votre agenda.
        </p>
        <table role="presentation" width="100%" style="background:#effcf9;border-radius:12px;padding:18px;">
          <tr><td style="font-size:14px;line-height:1.9;">
            <strong>Patient :</strong> {{ $rdv->patient->user->name }}<br>
            <strong>Carnet :</strong> {{ $rdv->patient->numero_carnet }}<br>
            <strong>Date :</strong> {{ $rdv->date_heure->format('d/m/Y') }}<br>
            <strong>Heure :</strong> {{ $rdv->date_heure->format('H:i') }}<br>
            @if($rdv->motif)<strong>Motif :</strong> {{ $rdv->motif }}<br>@endif
          </td></tr>
        </table>
        <p style="margin:20px 0 0;font-size:14px;line-height:1.6;color:#475569;">
          Pensez à consulter le carnet du patient avant la consultation.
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
