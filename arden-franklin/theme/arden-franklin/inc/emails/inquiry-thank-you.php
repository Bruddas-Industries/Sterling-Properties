<?php
/**
 * The Arden — interest-list thank-you email (HTML).
 *
 * Built from the approved sample, arden-franklin/preview/email/inquiry-thank-you.html
 * (Nina, 2026-11-23). Change the two together. Email-client markup: tables,
 * inline styles, 600px, no SVG. Outlook desktop ignores the header image and
 * shows plain espresso.
 *
 * Variables (from arden_autoresponder_html()):
 * @var string               $first   Visitor's first name ('' if none).
 * @var array<string,string> $rows    Label => value, empty values already dropped.
 * @var string               $img     Theme images URL, with a trailing slash.
 * @var string               $contact The Arden's public email address.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="x-apple-disable-message-reformatting">
  <meta name="color-scheme" content="light only">
  <meta name="supported-color-schemes" content="light only">
    <title>Thank you for your interest in The Arden</title>

  <!--[if !mso]><!-->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant:ital,wght@0,300;0,400;1,300&family=Josefin+Sans:wght@600&family=Montserrat:wght@400;500&display=swap">
  <!--<![endif]-->
  <!--[if mso]>
  <noscript><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml></noscript>
  <style>
    .serif { font-family: Georgia, 'Times New Roman', serif !important; }
    .sans, td, p, a, span { font-family: Arial, Helvetica, sans-serif !important; }
  </style>
  <![endif]-->
  <style>
    body { margin: 0; padding: 0; width: 100% !important; background: #E4E1D9; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table { border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0; }
    img { border: 0; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; display: block; }
    a { color: #4B3D32; }
    @media only screen and (max-width: 620px) {
      .wrap { width: 100% !important; }
      .pad { padding-left: 24px !important; padding-right: 24px !important; }
      .hero-pad { padding: 40px 20px 36px !important; }
      .logo { width: 220px !important; height: auto !important; }
      .h1 { font-size: 36px !important; line-height: 40px !important; }
      .stack, .stack td { display: block !important; width: 100% !important; }
      .stack .label-cell { padding-bottom: 0 !important; font-size: 12px !important; }
      .stack .value-cell { border-top: 0 !important; padding-top: 0 !important; }
      .tag { font-size: 11px !important; letter-spacing: 3px !important; }
      .btn a { display: block !important; }
    }
  </style>
</head>
<body style="margin:0; padding:0; background:#E4E1D9;">

  <!-- Preheader: the line most inboxes show after the subject. -->
  <div style="display:none; max-height:0; overflow:hidden; mso-hide:all; font-size:1px; line-height:1px; color:#E4E1D9;">
    We've received your inquiry. Here's a little more about The Arden while you wait.&nbsp;&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;&#8203;
  </div>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#E4E1D9;">
    <tr>
      <td align="center" style="padding:32px 12px;">

        <table role="presentation" class="wrap" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px;">

          <!-- HEADER — the splash hero: logo in Stone on Espresso over the contour lines. -->
          <tr>
            <td class="hero-pad" align="center" bgcolor="#4B3D32" background="<?php echo esc_url( $img ); ?>email/header-pattern.jpg" style="background:#4B3D32 url('<?php echo esc_url( $img ); ?>email/header-pattern.jpg') center / cover no-repeat; padding:52px 32px 48px;">
              <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <td width="40" style="border-bottom:1px solid #8C8478; font-size:0; line-height:0;">&nbsp;</td>
                  <td class="sans" style="padding:0 16px 0 20px; font-family:'Josefin Sans', Arial, Helvetica, sans-serif; font-size:12px; font-weight:600; letter-spacing:4px; text-transform:uppercase; color:#CCC9C0; white-space:nowrap;">Coming Soon</td>
                  <td width="40" style="border-bottom:1px solid #8C8478; font-size:0; line-height:0;">&nbsp;</td>
                </tr>
              </table>
              <img class="logo" src="<?php echo esc_url( $img ); ?>logos/the-arden-logo-stone.png" width="280" height="100" alt="The Arden" style="width:280px; height:100px; margin:28px auto 22px; color:#CCC9C0; font-family:Georgia, serif; font-size:40px; text-align:center;">
              <p class="sans tag" style="margin:0; font-family:'Josefin Sans', Arial, Helvetica, sans-serif; font-size:12px; font-weight:600; letter-spacing:4px; text-transform:uppercase; color:#CCC9C0;">An Active Adult Rental Community</p>
            </td>
          </tr>

          <!-- THANK YOU -->
          <tr>
            <td class="pad" bgcolor="#FBFAF7" style="background:#FBFAF7; padding:48px 56px 12px;">
              <p class="sans" style="margin:0 0 14px; font-family:'Josefin Sans', Arial, Helvetica, sans-serif; font-size:12px; font-weight:600; letter-spacing:3px; text-transform:uppercase; color:#596159;">Inquiry Received</p>
              <h1 class="serif h1" style="margin:0; font-family:'Cormorant', Georgia, 'Times New Roman', serif; font-size:44px; line-height:48px; font-weight:300; color:#4B3D32;">Thank you<?php if ( '' !== $first ) : ?>, <em style="font-style:italic;"><?php echo esc_html( $first ); ?></em><?php endif; ?>.</h1>
              <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:24px 0 26px;"><tr><td width="48" style="border-top:1px solid #818981; font-size:0; line-height:0;">&nbsp;</td></tr></table>
              <p class="sans" style="margin:0 0 18px; font-family:'Montserrat', Arial, Helvetica, sans-serif; font-size:15px; line-height:26px; color:#4B3D32;">Thank you for your interest in The Arden, an active adult rental community presented by Sterling Properties, coming soon to Franklin Township, New&nbsp;Jersey.</p>
              <p class="sans" style="margin:0; font-family:'Montserrat', Arial, Helvetica, sans-serif; font-size:15px; line-height:26px; color:#4B3D32;">We've received your inquiry, and a member of our team will be in touch soon. If anything comes to mind in the meantime, simply reply to this email.</p>
            </td>
          </tr>

          <!-- YOUR INQUIRY — echoes what they submitted (sample values). -->
          <tr>
            <td class="pad" bgcolor="#FBFAF7" style="background:#FBFAF7; padding:32px 56px 48px;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#F4F2ED; border:1px solid #D9D5CB;">
                <tr>
                  <td style="padding:24px 28px 8px;">
                    <p class="sans" style="margin:0 0 6px; font-family:'Josefin Sans', Arial, Helvetica, sans-serif; font-size:11px; font-weight:600; letter-spacing:3px; text-transform:uppercase; color:#596159;">Your Inquiry</p>
                  </td>
                </tr>
                <tr>
                  <td style="padding:0 28px 20px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="sans" style="font-family:'Montserrat', Arial, Helvetica, sans-serif; font-size:14px; line-height:22px; color:#4B3D32;">
<?php foreach ( $rows as $label => $value ) : ?>
                      <tr class="stack">
                        <td class="label-cell" width="130" valign="top" style="padding:10px 0; border-top:1px solid #D9D5CB; color:#675A49;"><?php echo esc_html( $label ); ?></td>
                        <td class="value-cell" valign="top" style="padding:10px 0; border-top:1px solid #D9D5CB;"><?php echo nl2br( esc_html( $value ) ); ?></td>
                      </tr>
<?php endforeach; ?>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- WHAT'S COMING — Nina's amenity and unit-feature lists (round 3), as on the splash. -->
          <tr>
            <td class="pad" align="center" bgcolor="#4B3D32" style="background:#4B3D32; padding:48px 48px 44px;">
              <p class="sans" style="margin:0 0 10px; font-family:'Josefin Sans', Arial, Helvetica, sans-serif; font-size:11px; font-weight:600; letter-spacing:3px; text-transform:uppercase; color:#999381;">A Glimpse of What's Coming</p>
              <p class="serif" style="margin:0 0 30px; font-family:'Cormorant', Georgia, 'Times New Roman', serif; font-size:30px; line-height:36px; font-weight:300; color:#F4F2ED;">Calm, comfortable <em>&amp;</em> contemporary.</p>

              <p class="sans" style="margin:0 0 10px; font-family:'Josefin Sans', Arial, Helvetica, sans-serif; font-size:11px; font-weight:600; letter-spacing:3px; text-transform:uppercase; color:#CCC9C0;">Amenity Highlights</p>
              <p class="serif" style="margin:0 0 28px; font-family:'Cormorant', Georgia, 'Times New Roman', serif; font-size:19px; line-height:30px; color:#F4F2ED;"><span style="white-space:nowrap;">Fitness Center</span>&nbsp;&nbsp;&middot;&nbsp; <span style="white-space:nowrap;">Community Garden</span>&nbsp;&nbsp;&middot;&nbsp; <span style="white-space:nowrap;">Courtyard / Pergola</span>&nbsp;&nbsp;&middot;&nbsp; <span style="white-space:nowrap;">Dog&nbsp;Park</span>&nbsp;&nbsp;&middot;&nbsp; <span style="white-space:nowrap;">Community Clubroom</span>&nbsp;&nbsp;&middot;&nbsp; <span style="white-space:nowrap;">Pet Friendly</span>&nbsp;&nbsp;&middot;&nbsp; <span style="white-space:nowrap;">Private&nbsp;Road</span></p>

              <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 auto 28px;"><tr><td width="48" style="border-top:1px solid #818981; font-size:0; line-height:0;">&nbsp;</td></tr></table>

              <p class="sans" style="margin:0 0 10px; font-family:'Josefin Sans', Arial, Helvetica, sans-serif; font-size:11px; font-weight:600; letter-spacing:3px; text-transform:uppercase; color:#CCC9C0;">Unit Features</p>
              <p class="serif" style="margin:0; font-family:'Cormorant', Georgia, 'Times New Roman', serif; font-size:19px; line-height:30px; color:#F4F2ED;"><span style="white-space:nowrap;">Balconies</span>&nbsp;&nbsp;&middot;&nbsp; <span style="white-space:nowrap;">Quartz Countertops</span>&nbsp;&nbsp;&middot;&nbsp; <span style="white-space:nowrap;">Stainless Steel Appliances</span>&nbsp;&nbsp;&middot;&nbsp; <span style="white-space:nowrap;">In-Unit Laundry</span>&nbsp;&nbsp;&middot;&nbsp; <span style="white-space:nowrap;">Private, Covered Garage Parking Available</span>&nbsp;&nbsp;&middot;&nbsp; <span style="white-space:nowrap;">Storage Rooms Available</span></p>
            </td>
          </tr>

          <!-- CONTACT -->
          <tr>
            <td class="pad" align="center" bgcolor="#FBFAF7" style="background:#FBFAF7; padding:48px 56px;">
              <p class="serif" style="margin:0 0 12px; font-family:'Cormorant', Georgia, 'Times New Roman', serif; font-size:28px; line-height:34px; font-weight:300; color:#4B3D32;">Questions in the meantime?</p>
              <p class="sans" style="margin:0 0 28px; font-family:'Montserrat', Arial, Helvetica, sans-serif; font-size:14px; line-height:24px; color:#675A49;">100 Spangenburg Lane, Franklin Township, NJ 08873<br><a href="tel:<?php echo esc_attr( ARDEN_PHONE_TEL ); ?>" style="color:#4B3D32; text-decoration:underline;"><?php echo esc_html( ARDEN_PHONE ); ?></a><br><a href="mailto:<?php echo esc_attr( $contact ); ?>" style="color:#4B3D32; text-decoration:underline;"><?php echo esc_html( $contact ); ?></a></p>
              <table role="presentation" class="btn" cellpadding="0" cellspacing="0" border="0" style="margin:0 auto;">
                <tr>
                  <td align="center" bgcolor="#4B3D32" style="background:#4B3D32;">
                    <a href="mailto:<?php echo esc_attr( $contact ); ?>" class="sans" style="display:inline-block; padding:16px 36px; font-family:'Montserrat', Arial, Helvetica, sans-serif; font-size:12px; font-weight:500; letter-spacing:3px; text-transform:uppercase; color:#F4F2ED; text-decoration:none;">Email The Arden</a>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- FOOTER -->
          <tr>
            <td class="pad" align="center" bgcolor="#4B3D32" style="background:#4B3D32; padding:36px 48px 34px; border-top:1px solid #675A49;">
              <a href="https://sterlingpropertiesnj.com" style="text-decoration:none;"><img src="<?php echo esc_url( $img ); ?>logos/sterling-logo-white.png" width="130" height="27" alt="Sterling Properties" style="width:130px; height:27px; margin:0 auto 20px; opacity:0.8; color:#CCC9C0; font-family:Arial, sans-serif; font-size:12px;"></a>
              <p class="sans" style="margin:0 0 10px; font-family:'Montserrat', Arial, Helvetica, sans-serif; font-size:12px; line-height:20px; color:#CCC9C0;">The Arden &middot; A Sterling Properties Community<br>100 Spangenburg Lane, Franklin Township, NJ 08873</p>
              <p class="sans" style="margin:0; font-family:'Montserrat', Arial, Helvetica, sans-serif; font-size:11px; line-height:18px; color:#999381;">You're receiving this email because you inquired about The Arden.<br>Equal Housing Opportunity &middot; &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> The Arden</p>
            </td>
          </tr>

        </table>

      </td>
    </tr>
  </table>
</body>
</html>
