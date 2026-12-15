<?php
/**
 * Interest-list auto-responder.
 *
 * Nina (2026-11-23) wants every submission collected and an automatic reply.
 * Collection is inc/leads.php. This file sends the reply: after a lead is saved
 * and the leasing team emailed, the visitor gets the HTML thank-you email in
 * inc/emails/inquiry-thank-you.php, with a plain-text alternative.
 *
 * - Sent only for real submissions: spam returns before the hook fires.
 * - Sent only when the team email went through, so the visitor never sees the
 *   form's error message and a thank-you email for the same submission. (Both
 *   use the same SMTP connection, so they normally succeed or fail together.)
 * - Reply-To is the leasing team's address, so a reply reaches them.
 * - The result is recorded on the lead (`_ar_lead_autoreply`: sent / failed)
 *   and shown in its Submission box.
 *
 * Switch it off without a deploy: add_filter( 'arden_autoresponder_enabled', '__return_false' ).
 *
 * @package Arden_Franklin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The fields echoed back in "Your Inquiry", in order. Anything else (e.g. "Submitted from") is left out. */
const ARDEN_AUTOREPLY_FIELDS = [ 'Name', 'Email', 'Phone', 'Ideal Move-In', 'Questions' ];

/**
 * The fields to echo back, with empty values dropped.
 *
 * @param array<string,string> $fields Lead fields.
 * @return array<string,string>
 */
function arden_autoresponder_rows( array $fields ): array {
	$rows = [];
	foreach ( ARDEN_AUTOREPLY_FIELDS as $label ) {
		$value = trim( (string) ( $fields[ $label ] ?? '' ) );
		if ( '' !== $value ) {
			$rows[ $label ] = $value;
		}
	}
	return $rows;
}

/**
 * The HTML body.
 */
function arden_autoresponder_html( string $first, array $rows, string $contact ): string {
	$img = trailingslashit( get_template_directory_uri() ) . 'assets/images/';
	ob_start();
	include __DIR__ . '/emails/inquiry-thank-you.php';
	return (string) ob_get_clean();
}

/**
 * The plain-text alternative: the same words, for clients that do not show HTML.
 */
function arden_autoresponder_text( string $first, array $rows, string $contact ): string {
	$lines   = [];
	$lines[] = '' !== $first ? "Thank you, {$first}." : 'Thank you.';
	$lines[] = '';
	$lines[] = 'Thank you for your interest in The Arden, an active adult rental community presented by Sterling Properties, coming soon to Franklin Township, New Jersey.';
	$lines[] = '';
	$lines[] = "We've received your inquiry, and a member of our team will be in touch soon. If anything comes to mind in the meantime, simply reply to this email.";
	$lines[] = '';
	$lines[] = 'YOUR INQUIRY';
	foreach ( $rows as $label => $value ) {
		$lines[] = $label . ': ' . $value;
	}
	$lines[] = '';
	$lines[] = 'AMENITY HIGHLIGHTS: Fitness Center · Community Garden · Courtyard / Pergola · Dog Park · Community Clubroom · Pet Friendly · Private Road';
	$lines[] = 'UNIT FEATURES: Balconies · Quartz Countertops · Stainless Steel Appliances · In-Unit Laundry · Private, Covered Garage Parking Available · Storage Rooms Available';
	$lines[] = '';
	$lines[] = 'The Arden · A Sterling Properties Community';
	$lines[] = '100 Spangenburg Lane, Franklin Township, NJ 08873';
	$lines[] = ARDEN_PHONE;
	$lines[] = $contact;
	$lines[] = '';
	$lines[] = "You're receiving this email because you inquired about The Arden. Equal Housing Opportunity.";
	return implode( "\n", $lines );
}

/**
 * Send the thank-you email for a saved lead.
 *
 * @param int                  $lead_id Lead post ID (0 if saving failed).
 * @param string               $form    Short form name.
 * @param array<string,string> $fields  Lead fields.
 * @param array                $extra   'first_name', 'to' (the leasing team's address),
 *                                      'sent' (whether the team email went out).
 */
function arden_send_autoresponder( int $lead_id, string $form, array $fields, array $extra ): void {
	if ( 'interest' !== $form || empty( $extra['sent'] ) || ! apply_filters( 'arden_autoresponder_enabled', true ) ) {
		return;
	}
	$email = (string) ( $fields['Email'] ?? '' );
	if ( ! is_email( $email ) ) {
		return;
	}

	$contact = is_email( (string) ( $extra['to'] ?? '' ) ) ? (string) $extra['to'] : ARDEN_LEADS_TO;
	$first   = trim( (string) ( $extra['first_name'] ?? '' ) );
	$rows    = arden_autoresponder_rows( $fields );
	$text    = arden_autoresponder_text( $first, $rows, $contact );

	// wp_mail() cannot send multipart on its own: hand PHPMailer the plain-text
	// part for this one message.
	$alt = static function ( $mailer ) use ( $text ): void {
		$mailer->AltBody = $text; // phpcs:ignore WordPress.NamingConventions.ValidVariableName
	};
	add_action( 'phpmailer_init', $alt );
	$sent = wp_mail(
		$email,
		__( 'Thank you for your interest in The Arden', 'arden-franklin' ),
		arden_autoresponder_html( $first, $rows, $contact ),
		[
			'Content-Type: text/html; charset=UTF-8',
			'Reply-To: The Arden <' . $contact . '>',
		]
	);
	remove_action( 'phpmailer_init', $alt );

	if ( $lead_id ) {
		update_post_meta( $lead_id, '_ar_lead_autoreply', $sent ? 'sent' : 'failed' );
	}
}
add_action( 'arden_lead_submitted', 'arden_send_autoresponder', 10, 4 );
