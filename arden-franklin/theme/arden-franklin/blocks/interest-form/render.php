<?php
/**
 * arden/interest-form — the interest-list form card.
 *
 * Nina's brief: "Inquire here for more information". Every submission is saved
 * as a Lead, then emailed to the leasing team (inc/leads.php), and the visitor
 * gets the thank-you email (inc/autoresponder.php). The form posts back to the
 * page; Varnish never caches a POST, so the result is always fresh.
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$a         = $attributes;
$recipient = is_email( (string) ( $a['recipientEmail'] ?? '' ) ) ? (string) $a['recipientEmail'] : ARDEN_LEADS_TO;

// Handle a submission (front end only; never during the editor's REST preview).
$state = '';      // '', 'sent', 'failed' or 'invalid'.
$first = '';
$old   = [];      // Submitted values, re-filled after an error.

if ( ! arden_in_editor() && 'interest' === ( $_POST['ar_form'] ?? '' ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- public form; spam checks in inc/leads.php
	$old = [
		'first_name' => sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) ),
		'last_name'  => sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) ),
		'email'      => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
		'phone'      => sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ),
		'move_date'  => sanitize_text_field( wp_unslash( $_POST['move_date'] ?? '' ) ),
		'message'    => sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) ),
	];
	$first = $old['first_name'];

	if ( '' === $old['first_name'] || '' === $old['last_name'] || ! is_email( $old['email'] ) ) {
		// The browser enforces these first; this only catches a client without it.
		$state = 'invalid';
	} else {
		$sent  = arden_submit_lead(
			'interest',
			__( 'Interest List', 'arden-franklin' ),
			$recipient,
			[
				'Name'           => trim( $old['first_name'] . ' ' . $old['last_name'] ),
				'Email'          => $old['email'],
				'Phone'          => $old['phone'],
				'Ideal Move-In'  => $old['move_date'],
				'Questions'      => $old['message'],
				'Submitted from' => esc_url_raw( (string) wp_get_referer() ),
			],
			[ 'first_name' => $old['first_name'] ]
		);
		$state = $sent ? 'sent' : 'failed';
	}
}

$mark  = get_template_directory_uri() . '/assets/images/logos/arden-mark-espresso.png';
$value = static fn( string $key ): string => esc_attr( $old[ $key ] ?? '' );
?>
<div <?php echo get_block_wrapper_attributes( [ 'class' => 'splash-form' ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo arden_anim(); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
<?php if ( 'sent' === $state ) : ?>
  <div class="splash-form__success" role="status" tabindex="-1">
    <img src="<?php echo esc_url( $mark ); ?>" alt="" aria-hidden="true">
    <h3><?php echo esc_html( arden_attr( $a, 'successHeading', 'Thank you' ) . ( '' !== $first ? ', ' . $first : '' ) ); ?>.</h3>
    <p><?php echo esc_html( arden_attr( $a, 'successText' ) ); ?></p>
  </div>
<?php else : ?>
  <h3 class="splash-form__title"><?php echo esc_html( arden_attr( $a, 'title', 'Inquire for more information' ) ); ?></h3>
  <?php if ( '' !== arden_attr( $a, 'intro' ) ) : ?>
  <p class="splash-form__intro"><?php echo esc_html( arden_attr( $a, 'intro' ) ); ?></p>
  <?php endif; ?>
  <form class="contact-form" id="interest-form" action="#inquire" method="post" aria-label="<?php esc_attr_e( 'Interest list form', 'arden-franklin' ); ?>">
    <input type="hidden" name="ar_form" value="interest">
    <?php arden_lead_trap_fields( 'interest' ); ?>

    <?php if ( 'failed' === $state ) : ?>
    <p class="splash-form__alert" role="alert">
      <?php
      printf(
        /* translators: 1: phone link, 2: email link. */
        esc_html__( 'Sorry, something went wrong sending your details. Please try again, call us at %1$s, or email us at %2$s.', 'arden-franklin' ),
        '<a href="tel:' . esc_attr( ARDEN_PHONE_TEL ) . '">' . esc_html( ARDEN_PHONE ) . '</a>',
        '<a href="mailto:' . esc_attr( $recipient ) . '">' . esc_html( $recipient ) . '</a>'
      );
      ?>
    </p>
    <?php elseif ( 'invalid' === $state ) : ?>
    <p class="splash-form__alert" role="alert"><?php esc_html_e( 'Please enter your first and last name and a valid email address.', 'arden-franklin' ); ?></p>
    <?php endif; ?>

    <div class="form-row">
      <div class="form-group">
        <label for="first-name">First Name *</label>
        <input type="text" id="first-name" name="first_name" placeholder="Jane" autocomplete="given-name" required value="<?php echo $value( 'first_name' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>">
      </div>
      <div class="form-group">
        <label for="last-name">Last Name *</label>
        <input type="text" id="last-name" name="last_name" placeholder="Smith" autocomplete="family-name" required value="<?php echo $value( 'last_name' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>">
      </div>
    </div>
    <div class="form-group">
      <label for="email">Email Address *</label>
      <input type="email" id="email" name="email" placeholder="jane@example.com" autocomplete="email" required value="<?php echo $value( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>">
    </div>
    <div class="form-group">
      <label for="phone">Phone Number</label>
      <input type="tel" id="phone" name="phone" placeholder="(732) 000-0000" autocomplete="tel" value="<?php echo $value( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>">
    </div>
    <div class="form-group">
      <label for="move-date">Ideal Move-In Timing</label>
      <input type="text" id="move-date" name="move_date" placeholder="e.g. Spring 2027" value="<?php echo $value( 'move_date' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>">
    </div>
    <div class="form-group">
      <label for="message">Questions (optional)</label>
      <textarea id="message" name="message" placeholder="Anything you'd like the leasing team to know..."><?php echo esc_textarea( $old['message'] ?? '' ); ?></textarea>
    </div>
    <button type="submit" class="btn btn--primary"><?php echo esc_html( arden_attr( $a, 'buttonLabel', 'Join the Interest List' ) ); ?></button>
    <?php if ( '' !== arden_attr( $a, 'finePrint' ) ) : ?>
    <p class="splash-form__fine"><?php echo esc_html( arden_attr( $a, 'finePrint' ) ); ?></p>
    <?php endif; ?>
  </form>
<?php endif; ?>
</div>
