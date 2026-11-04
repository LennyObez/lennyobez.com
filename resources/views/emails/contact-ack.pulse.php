<!DOCTYPE html>
<html lang="en" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="color-scheme" content="light dark">
<meta name="supported-color-schemes" content="light dark">
<title>We received your message</title>
<!--[if mso]>
<noscript><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml></noscript>
<![endif]-->
<style>
  /* Progressive-enhancement web fonts, never a hard dependency (system stack fallback below) */
  @font-face { font-family:'Montserrat'; font-weight:100 900; font-display:swap; src:url('https://lennyobez.com/assets/fonts/montserrat-var.woff2') format('woff2'); }
  @font-face { font-family:'Red Hat Text'; font-weight:300 700; font-display:swap; src:url('https://lennyobez.com/assets/fonts/redhattext-var.woff2') format('woff2'); }

  /* Client resets */
  body, table, td, a { -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; }
  table, td { mso-table-lspace:0pt; mso-table-rspace:0pt; }
  img { -ms-interpolation-mode:bicubic; border:0; outline:none; text-decoration:none; }
  body { margin:0; padding:0; width:100% !important; height:100% !important; }
  a { color:#94A3B8; }

  /* Light-mode aware (Apple Mail, iOS, some others) */
  @media (prefers-color-scheme: light) {
    .bg-page      { background:#EDF0F4 !important; }
    .bg-card      { background:#FFFFFF !important; }
    .bg-quote     { background:#F8FAFC !important; border-color:#E5E7EB !important; }
    .brd          { border-color:#E5E7EB !important; }
    .brd-t        { border-top-color:#EEF1F5 !important; }
    .t-head       { color:#1A1A2E !important; }
    .t-body       { color:#475569 !important; }
    .t-muted      { color:#94A3B8 !important; }
    .t-faint      { color:#94A3B8 !important; }
    .eyebrow      { color:#64748B !important; }
    .btn          { background:#334155 !important; }
    .btn a        { color:#FFFFFF !important; }
    .foot a       { color:#64748B !important; }
  }
  /* Outlook.com dark-mode hooks */
  [data-ogsc] .t-head  { color:#F1F5F9 !important; }
  [data-ogsc] .t-body  { color:#C7D0DC !important; }
  [data-ogsc] .t-muted { color:#94A3B8 !important; }
  [data-ogsb] .bg-card { background:#1A1A2E !important; }
  [data-ogsb] .bg-page { background:#0D0D1A !important; }
  [data-ogsb] .bg-quote{ background:#15152a !important; }

  @media screen and (max-width:600px) {
    .container { width:100% !important; }
    .px       { padding-left:24px !important; padding-right:24px !important; }
    .h1       { font-size:26px !important; line-height:32px !important; }
  }
</style>
</head>
<body class="bg-page" style="margin:0; padding:0; background:#0D0D1A;">

  <!-- Preheader: shown in the inbox list, hidden in the body -->
  <div style="display:none; max-height:0; overflow:hidden; mso-hide:all; font-size:1px; line-height:1px; color:#0D0D1A; opacity:0;">
    @t('emails.contact_ack_preheader')
    &zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;
  </div>

  <!-- Page background -->
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-page" style="background:#0D0D1A;">
    <tr>
      <td align="center" style="padding:32px 16px;">

        <!-- 600px container -->
        <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" class="container" style="width:600px; max-width:600px;">

          <!-- Card -->
          <tr>
            <td class="bg-card brd" style="background:#1A1A2E; border:1px solid #2A2A44; border-radius:16px;">

              <!-- Header block -->
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <td class="px" style="padding:40px 44px 8px 44px;">
                    <p class="eyebrow" style="margin:0 0 16px 0; font-family:'Montserrat',-apple-system,'Segoe UI',Arial,sans-serif; font-size:12px; font-weight:600; letter-spacing:0.14em; text-transform:uppercase; color:#94A3B8;">
                      @t('emails.contact_ack_eyebrow')
                    </p>
                    <h1 class="h1 t-head" style="margin:0; font-family:'Montserrat',-apple-system,'Segoe UI',Arial,sans-serif; font-size:30px; line-height:37px; font-weight:700; letter-spacing:-0.01em; color:#F1F5F9;">
                      @t('emails.contact_ack_heading', ['first_name' => $firstName])
                    </h1>
                    <p class="t-body" style="margin:18px 0 0 0; font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:16px; line-height:25px; color:#C7D0DC;">
                      @t('emails.contact_ack_lead')
                    </p>
                  </td>
                </tr>

                <!-- Recap card -->
                <tr>
                  <td class="px" style="padding:28px 44px 4px 44px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-quote brd" style="background:#15152A; border:1px solid #2A2A44; border-radius:12px;">
                      <tr>
                        <td style="padding:22px 24px 24px 24px;">

                          <p class="t-faint" style="margin:0 0 14px 0; font-family:'Montserrat',-apple-system,'Segoe UI',Arial,sans-serif; font-size:11px; font-weight:600; letter-spacing:0.12em; text-transform:uppercase; color:#7C8AA0;">
                            @t('emails.contact_ack_recap_label')
                          </p>

                          <!-- Name -->
                          <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                              <td width="88" valign="top" style="padding:0 0 10px 0; font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:13px; line-height:20px; color:#94A3B8;" class="t-muted">@t('emails.contact_ack_field_name')</td>
                              <td valign="top" style="padding:0 0 10px 0; font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:15px; line-height:20px; font-weight:600; color:#F1F5F9;" class="t-head">{{ $name }}</td>
                            </tr>
                            <tr>
                              <td width="88" valign="top" style="padding:0 0 16px 0; font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:13px; line-height:20px; color:#94A3B8;" class="t-muted">@t('emails.contact_ack_field_subject')</td>
                              <td valign="top" style="padding:0 0 16px 0; font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:15px; line-height:20px; font-weight:600; color:#F1F5F9;" class="t-head">{{ $subject }}</td>
                            </tr>
                          </table>

                          <!-- Message, quoted in a bordered block -->
                          <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-card brd" style="background:#1A1A2E; border:1px solid #2A2A44; border-radius:8px;">
                            <tr>
                              <td style="padding:16px 18px; font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:15px; line-height:24px; color:#C7D0DC;" class="t-body">
                                {{ $message }}
                              </td>
                            </tr>
                          </table>

                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>

                <!-- Secondary CTA -->
                <tr>
                  <td class="px" align="left" style="padding:26px 44px 28px 44px;">
                    <!--[if mso]>
                    <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="{{ $homeUrl }}" style="height:48px;v-text-anchor:middle;width:196px;" arcsize="22%" strokecolor="#475569" fillcolor="#475569">
                      <w:anchorlock/>
                      <center style="color:#FFFFFF;font-family:'Montserrat',Arial,sans-serif;font-size:15px;font-weight:600;">@t('emails.contact_ack_cta')</center>
                    </v:roundrect>
                    <![endif]-->
                    <!--[if !mso]><!-- -->
                    <table role="presentation" cellpadding="0" cellspacing="0" border="0" class="btn" style="background:#475569; border-radius:10px;">
                      <tr>
                        <td align="center" style="border-radius:10px;">
                          <a href="{{ $homeUrl }}" style="display:inline-block; padding:14px 26px; font-family:'Montserrat',-apple-system,'Segoe UI',Arial,sans-serif; font-size:15px; font-weight:600; line-height:20px; color:#FFFFFF; text-decoration:none; border-radius:10px;">@t('emails.contact_ack_cta')&nbsp;&nbsp;&rarr;</a>
                        </td>
                      </tr>
                    </table>
                    <!--<![endif]-->
                  </td>
                </tr>

                <!-- Sign-off with monogram -->
                <tr>
                  <td class="px brd-t" style="padding:30px 44px 40px 44px; border-top:1px solid #2A2A44;">
                    <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                      <tr>
                        <td valign="middle" width="52" style="padding-right:14px;">
                          <img src="{{ $logoUrl }}" width="40" height="40" alt="Lenny Obez" style="display:block; width:40px; height:40px; border:0;">
                        </td>
                        <td valign="middle">
                          <p class="t-body" style="margin:0; font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:15px; line-height:22px; color:#C7D0DC;">
                            @t('emails.contact_ack_signoff')<br>
                            <span class="t-head" style="font-family:'Montserrat',-apple-system,'Segoe UI',Arial,sans-serif; font-weight:600; color:#F1F5F9;">Lenny Obez</span> <span class="t-muted" style="color:#94A3B8;">· @t('emails.contact_ack_location')</span>
                          </p>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>

            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td class="px foot" style="padding:22px 24px 8px 24px;">
              <p class="t-faint" style="margin:0; font-family:'Red Hat Text',-apple-system,'Segoe UI',Arial,sans-serif; font-size:12px; line-height:19px; color:#7C8AA0; text-align:center;">
                Lenny Obez · Rue Ste Catherine 12/000A, 4500 Huy, Belgique · <a href="mailto:contact@lennyobez.com" style="color:#94A3B8; text-decoration:none;">contact@lennyobez.com</a> · <a href="https://lennyobez.com" style="color:#94A3B8; text-decoration:none;">lennyobez.com</a>
              </p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
