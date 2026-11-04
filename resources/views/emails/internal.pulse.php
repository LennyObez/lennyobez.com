<!DOCTYPE html>
<html lang="fr" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="color-scheme" content="light dark">
<meta name="supported-color-schemes" content="light dark">
<title>Nouvelle demande · {{ $name }}</title>
<!--[if mso]>
<noscript><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml></noscript>
<![endif]-->
<style>
  @font-face { font-family:'Montserrat'; font-weight:100 900; font-display:swap; src:url('https://lennyobez.com/assets/fonts/montserrat-var.woff2') format('woff2'); }
  @font-face { font-family:'Red Hat Text'; font-weight:300 700; font-display:swap; src:url('https://lennyobez.com/assets/fonts/redhattext-var.woff2') format('woff2'); }
  body, table, td, a { -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; }
  table, td { mso-table-lspace:0pt; mso-table-rspace:0pt; }
  img { -ms-interpolation-mode:bicubic; border:0; outline:none; text-decoration:none; }
  body { margin:0; padding:0; width:100% !important; height:100% !important; }
  a { color:#8AA9F2; }

  @media (prefers-color-scheme: light) {
    .bg-page { background:#EDF0F4 !important; }
    .bg-card { background:#FFFFFF !important; }
    .bg-soft { background:#F8FAFC !important; border-color:#E9EDF3 !important; }
    .brd     { border-color:#E5E7EB !important; }
    .brd-t   { border-top-color:#EEF1F5 !important; }
    .t-head  { color:#1A1A2E !important; }
    .t-body  { color:#475569 !important; }
    .t-muted { color:#94A3B8 !important; }
    .t-faint { color:#94A3B8 !important; }
    .dl td   { border-color:#EEF1F5 !important; }
    .link    { color:#0039CB !important; }
    .btn     { background:#0039CB !important; }
    .btn a   { color:#FFFFFF !important; }
    .num     { color:#1A1A2E !important; }
  }
  [data-ogsc] .t-head { color:#F1F5F9 !important; }
  [data-ogsc] .t-body { color:#C7D0DC !important; }
  [data-ogsc] .t-muted{ color:#94A3B8 !important; }
  [data-ogsc] .link   { color:#8AA9F2 !important; }
  [data-ogsb] .bg-card{ background:#1A1A2E !important; }
  [data-ogsb] .bg-page{ background:#0D0D1A !important; }
  [data-ogsb] .bg-soft{ background:#15152a !important; }

  @media screen and (max-width:600px) {
    .container { width:100% !important; }
    .px { padding-left:20px !important; padding-right:20px !important; }
    .name { font-size:24px !important; }
  }
</style>
</head>
<body class="bg-page" style="margin:0; padding:0; background:#0D0D1A;">

  <div style="display:none; max-height:0; overflow:hidden; mso-hide:all; font-size:1px; line-height:1px; color:#0D0D1A; opacity:0;">
    {{ $tagLabel }} · {{ $name }}@if(!empty($gross)) · TVAC {{ $gross }}@endif · répondre en un tap.
    &zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;
  </div>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-page" style="background:#0D0D1A;">
    <tr>
      <td align="center" style="padding:20px 12px;">

        <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" class="container" style="width:600px; max-width:600px;">
          <tr>
            <td class="bg-card brd" style="background:#1A1A2E; border:1px solid #2A2A44; border-radius:14px;">

              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">

                <!-- Type tag + timestamp -->
                <tr>
                  <td class="px" style="padding:24px 28px 0 28px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                      <tr>
                        <td valign="middle" align="left">
                          <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="display:inline-block; background:{{ $tagBg }}; border:1px solid {{ $tagBorder }}; border-radius:6px;">
                            <tr><td style="padding:5px 11px;"><span style="font-family:'Montserrat',-apple-system,'Segoe UI',Arial,sans-serif; font-size:11px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase; color:{{ $tagColor }};">{{ $tagLabel }}</span></td></tr>
                          </table>
                        </td>
                        <td valign="middle" align="right" class="t-faint" style="font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:12px; color:#7C8AA0;">{{ $submittedAt }}</td>
                      </tr>
                    </table>
                  </td>
                </tr>

                <!-- Sender name + tappable contacts -->
                <tr>
                  <td class="px" style="padding:14px 28px 0 28px;">
                    <div class="name t-head" style="font-family:'Montserrat',-apple-system,'Segoe UI',Arial,sans-serif; font-size:27px; line-height:32px; font-weight:700; letter-spacing:-0.01em; color:#F1F5F9;">{{ $name }}</div>
                    <div style="margin-top:8px; font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:15px; line-height:24px;">
                      <a href="mailto:{{ $email }}" class="link" style="color:#8AA9F2; text-decoration:none; font-weight:600;">{{ $email }}</a>@if(!empty($phone))<span class="t-faint" style="color:#475569;">&nbsp;·&nbsp;</span><a href="tel:{{ $phoneHref }}" class="link" style="color:#8AA9F2; text-decoration:none; font-weight:600;">{{ $phone }}</a>@endif
                    </div>
                  </td>
                </tr>

                <!-- Definition list of fields -->
                <tr>
                  <td class="px" style="padding:20px 28px 0 28px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="dl">
                      @foreach($fields as $f)
                      <tr>
                        <td width="120" valign="top" style="padding:11px 0; border-top:1px solid #2A2A44; font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:13px; line-height:20px; color:#94A3B8;" class="t-muted">{{ $f['label'] }}</td>
                        <td valign="top" style="padding:11px 0; border-top:1px solid #2A2A44; font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:15px; line-height:23px; font-weight:{{ $f['strong'] ?? '600' }}; color:{{ ($f['strong'] ?? '600') === '600' ? '#F1F5F9' : '#C7D0DC' }};" class="t-head">{{ $f['value'] }}</td>
                      </tr>
                      @endforeach
                    </table>
                  </td>
                </tr>

                @if(!empty($lines))
                <!-- Estimate breakdown (quote submissions only) -->
                <tr>
                  <td class="px" style="padding:18px 28px 0 28px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-soft brd" style="background:#15152A; border:1px solid #2A2A44; border-radius:10px;">
                      <tr>
                        <td style="padding:16px 18px;">
                          <p class="t-faint" style="margin:0 0 8px 0; font-family:'Montserrat',-apple-system,'Segoe UI',Arial,sans-serif; font-size:11px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; color:#7C8AA0;">Estimation calculée</p>
                          <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            @foreach($lines as $line)
                            <tr>
                              <td style="padding:5px 0; font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:14px; line-height:20px; color:#C7D0DC;" class="t-body">{{ $line['label'] }}</td>
                              <td align="right" style="padding:5px 0; font-family:'SFMono-Regular',Consolas,'Liberation Mono',monospace; font-size:13px; line-height:20px; color:#F1F5F9; white-space:nowrap;" class="num">{{ $line['amount'] }}</td>
                            </tr>
                            @endforeach
                            <tr>
                              <td style="padding:6px 0 3px 0; border-top:1px solid #2A2A44; font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:13px; line-height:19px; color:#94A3B8;" class="t-muted">HTVA</td>
                              <td align="right" style="padding:6px 0 3px 0; border-top:1px solid #2A2A44; font-family:'SFMono-Regular',Consolas,'Liberation Mono',monospace; font-size:13px; line-height:19px; color:#C7D0DC; white-space:nowrap;" class="t-body">{{ $net }}</td>
                            </tr>
                            <tr>
                              <td style="padding:3px 0; font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:13px; line-height:19px; color:#94A3B8;" class="t-muted">TVA 21%</td>
                              <td align="right" style="padding:3px 0; font-family:'SFMono-Regular',Consolas,'Liberation Mono',monospace; font-size:13px; line-height:19px; color:#C7D0DC; white-space:nowrap;" class="t-body">{{ $vat }}</td>
                            </tr>
                            <tr>
                              <td style="padding:6px 0 0 0; font-family:'Montserrat',-apple-system,'Segoe UI',Arial,sans-serif; font-size:14px; line-height:22px; font-weight:700; color:#F1F5F9;" class="t-head">TVAC</td>
                              <td align="right" style="padding:6px 0 0 0; font-family:'SFMono-Regular',Consolas,'Liberation Mono',monospace; font-size:17px; line-height:22px; font-weight:700; color:#8AA9F2; white-space:nowrap;" class="link">{{ $gross }}</td>
                            </tr>
                          </table>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
                @endif

                <!-- Reply button -->
                <tr>
                  <td class="px" style="padding:22px 28px 10px 28px;">
                    <!--[if mso]>
                    <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="{{ $replyMailto }}" style="height:52px;v-text-anchor:middle;width:544px;" arcsize="20%" strokecolor="#2F56C9" fillcolor="#2F56C9">
                      <w:anchorlock/><center style="color:#FFFFFF;font-family:'Montserrat',Arial,sans-serif;font-size:16px;font-weight:700;">Répondre à {{ $firstName }}</center>
                    </v:roundrect>
                    <![endif]-->
                    <!--[if !mso]><!-- -->
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="btn" style="background:#2F56C9; border-radius:11px;">
                      <tr><td align="center" style="border-radius:11px;">
                        <a href="{{ $replyMailto }}" style="display:block; padding:16px 24px; font-family:'Montserrat',-apple-system,'Segoe UI',Arial,sans-serif; font-size:16px; font-weight:700; line-height:20px; color:#FFFFFF; text-decoration:none; border-radius:11px;">Répondre à {{ $firstName }}</a>
                      </td></tr>
                    </table>
                    <!--<![endif]-->
                  </td>
                </tr>

                <!-- Functional source line -->
                <tr>
                  <td class="px" style="padding:2px 28px 24px 28px;">
                    <p class="t-faint" style="margin:0; font-family:'SFMono-Regular',Consolas,'Liberation Mono',monospace; font-size:11px; line-height:17px; color:#7C8AA0; text-align:center;">envoyé via {{ $source }} · lennyobez.com</p>
                  </td>
                </tr>

              </table>

            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
