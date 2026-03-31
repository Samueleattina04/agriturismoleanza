<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nuovo messaggio – Agriturismo Leanza La Baita</title>
<style>
  body { margin:0; padding:0; background:#f4f0e8; font-family:'Helvetica Neue',Arial,sans-serif; }
  .wrapper { max-width:620px; margin:30px auto; background:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,.10); }
  .header { background:#1e3a1e; padding:32px 40px; text-align:center; }
  .header-script { color:#e5b84a; font-size:14px; letter-spacing:2px; text-transform:uppercase; margin-bottom:6px; }
  .header h1 { color:#ffffff; font-size:22px; margin:0; font-weight:700; }
  .badge { display:inline-block; background:#c8952a; color:#3b2314; border-radius:50px; padding:4px 16px; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:1px; margin-top:10px; }
  .body { padding:36px 40px; }
  .alert-new { background:#f0f7f0; border-left:4px solid #2d5a2d; border-radius:6px; padding:14px 18px; margin-bottom:28px; color:#1e3a1e; font-size:14px; }
  .alert-new strong { display:block; font-size:15px; margin-bottom:4px; }
  .field { margin-bottom:20px; }
  .field-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:1.5px; color:#a0612a; margin-bottom:5px; }
  .field-value { font-size:15px; color:#1a1a1a; background:#faf7f2; border-radius:6px; padding:12px 16px; border:1px solid #ede7db; line-height:1.6; }
  .field-value a { color:#2d5a2d; }
  .message-box { background:#faf7f2; border-radius:8px; padding:20px; border:1px solid #ede7db; font-size:15px; color:#2c2c2c; line-height:1.8; white-space:pre-wrap; margin-bottom:28px; }
  .actions { text-align:center; margin:28px 0 8px; }
  .btn { display:inline-block; background:#c8952a; color:#3b2314 !important; text-decoration:none; border-radius:50px; padding:12px 28px; font-size:14px; font-weight:700; text-transform:uppercase; letter-spacing:1px; margin:6px; }
  .btn-outline { background:transparent; color:#2d5a2d !important; border:2px solid #2d5a2d; }
  .divider { border:none; border-top:1px solid #ede7db; margin:28px 0; }
  .footer-bar { background:#3b2314; padding:24px 40px; text-align:center; }
  .footer-bar p { color:rgba(255,255,255,.5); font-size:12px; margin:4px 0; }
  .footer-bar a { color:#e5b84a; text-decoration:none; }
  .meta-info { font-size:12px; color:#7a7a7a; text-align:center; margin-top:8px; }
</style>
</head>
<body>
<div class="wrapper">

  <div class="header">
    <div class="header-script">Agriturismo</div>
    <h1>Leanza La Baita</h1>
    <div class="badge">📩 Nuovo Messaggio dal Sito</div>
  </div>

  <div class="body">

    <div class="alert-new">
      <strong>Hai ricevuto una nuova richiesta!</strong>
      Un visitatore del sito ha compilato il modulo di contatto. Ecco i dettagli:
    </div>

    <div class="field">
      <div class="field-label">👤 Nome e Cognome</div>
      <div class="field-value">{{ $data['name'] }}</div>
    </div>

    <div class="field">
      <div class="field-label">📧 Email</div>
      <div class="field-value"><a href="mailto:{{ $data['email'] }}">{{ $data['email'] }}</a></div>
    </div>

    @if(!empty($data['phone']))
    <div class="field">
      <div class="field-label">📞 Telefono</div>
      <div class="field-value"><a href="tel:{{ $data['phone'] }}">{{ $data['phone'] }}</a></div>
    </div>
    @endif

    <div class="field">
      <div class="field-label">📋 Oggetto</div>
      <div class="field-value">{{ $data['subject'] }}</div>
    </div>

    <div class="field-label" style="margin-bottom:8px;">💬 Messaggio</div>
    <div class="message-box">{{ $data['message'] }}</div>

    <hr class="divider">

    <div class="actions">
      <a href="mailto:{{ $data['email'] }}?subject=Re: {{ rawurlencode($data['subject']) }}" class="btn">
        Rispondi via Email
      </a>
      @if(!empty($data['phone']))
      <a href="https://wa.me/{{ preg_replace('/\D/', '', $data['phone']) }}?text={{ rawurlencode('Salve ' . $data['name'] . ', ho ricevuto la sua richiesta. Come posso aiutarla?') }}" class="btn btn-outline">
        Rispondi su WhatsApp
      </a>
      @endif
    </div>

    <p class="meta-info">
      Ricevuto il {{ now()->format('d/m/Y') }} alle {{ now()->format('H:i') }}
    </p>

  </div>

  <div class="footer-bar">
    <p><strong style="color:rgba(255,255,255,.8);">Agriturismo Leanza La Baita</strong></p>
    <p>Contrada Sciammo, SS.120 km 152 – 98033 Cesaro (ME)</p>
    <p><a href="tel:+393208687666">320 86 87 666</a> &nbsp;·&nbsp; <a href="mailto:leanzaturismorurale@gmail.com">leanzaturismorurale@gmail.com</a></p>
    <p style="margin-top:12px;">Email generata automaticamente dal sito web.</p>
  </div>

</div>
</body>
</html>
