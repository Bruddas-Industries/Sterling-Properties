<?php
/**
 * arden/splash-hero — the coming-soon hero.
 *
 * No photography or renderings exist yet, so the hero is the brand itself: the
 * primary logo in Stone on Espresso over the contour-line texture (global.css
 * 29n). The logo is fixed; the lines and buttons are editable in the sidebar.
 * Copy rule (Nina, 2026-11-23): "active adult rental community"; never
 * "senior", "elderly" or "retirement"; no age claims.
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$a    = $attributes;
$logo = get_template_directory_uri() . '/assets/images/logos/the-arden-logo-stone.png';

// "Franklin Township, New Jersey" should not break across lines: keep the
// preview's non-breaking spaces inside the place name.
$tagline = arden_attr( $a, 'tagline', 'Calm, comfortable & contemporary living, coming soon to Franklin Township, New Jersey.' );
$tagline = str_replace(
	[ 'Franklin Township', 'New Jersey' ],
	[ "Franklin\u{00A0}Township", "New\u{00A0}Jersey" ],
	$tagline
);

$primary_label   = arden_attr( $a, 'primaryLabel' );
$secondary_label = arden_attr( $a, 'secondaryLabel' );
$scroll_label    = arden_attr( $a, 'scrollLabel' );
?>
<section <?php echo get_block_wrapper_attributes( [ 'class' => 'splash-hero', 'aria-label' => 'The Arden — an active adult rental community, coming soon' ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
  <div class="splash-pattern" aria-hidden="true"></div>
  <div class="splash-hero__content">
    <p class="splash-hero__kicker"><span><?php echo esc_html( arden_attr( $a, 'kicker', 'Coming Soon' ) ); ?></span></p>
    <h1 class="splash-hero__logo">
      <img src="<?php echo esc_url( $logo ); ?>" alt="<?php esc_attr_e( 'The Arden', 'arden-franklin' ); ?>" width="900" height="322" fetchpriority="high">
    </h1>
    <p class="splash-hero__community"><?php echo esc_html( arden_attr( $a, 'community', 'An Active Adult Rental Community' ) ); ?></p>
    <p class="splash-hero__tagline"><?php echo esc_html( $tagline ); ?></p>
    <?php if ( $primary_label || $secondary_label ) : ?>
    <div class="splash-hero__ctas">
      <?php if ( $primary_label ) : ?>
      <a href="<?php echo esc_url( arden_attr( $a, 'primaryUrl', '#inquire' ) ); ?>" class="btn btn--primary"><?php echo esc_html( $primary_label ); ?></a>
      <?php endif; ?>
      <?php if ( $secondary_label ) : ?>
      <a href="<?php echo esc_url( arden_attr( $a, 'secondaryUrl', '#about' ) ); ?>" class="btn btn--ghost"><?php echo esc_html( $secondary_label ); ?></a>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
  <?php if ( $scroll_label ) : ?>
  <a class="splash-hero__scroll" href="<?php echo esc_url( arden_attr( $a, 'secondaryUrl', '#about' ) ); ?>"><?php echo esc_html( $scroll_label ); ?></a>
  <?php endif; ?>
</section>
