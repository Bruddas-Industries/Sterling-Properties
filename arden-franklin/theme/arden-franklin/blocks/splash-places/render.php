<?php
/**
 * arden/splash-places — the three places beside "The Setting".
 *
 * Six Mile Run and Colonial Park are named in the branding proposal; the
 * descriptions are public facts about each park (NJ State Parks; Somerset
 * County Parks). No distances yet: measure them from 100 Spangenburg Lane with
 * OSRM if Sterling wants them. The icons are fixed, one per slot.
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$icons = [
	1 => '<path d="M10 27V21M22 27V19"/><path d="M10 21c-3.6 0-5.5-2.2-5.5-5.2 0-2.4 1.6-4 3.3-4.6C8 7.8 10 5.5 12.8 5.5c2.4 0 4.2 1.5 4.8 3.6"/><path d="M22 19c-3.4 0-5.8-2.4-5.8-5.6 0-3.6 2.6-6.4 5.8-6.4s5.8 2.8 5.8 6.4c0 3.2-2.4 5.6-5.8 5.6z"/><path d="M3 27h26"/>',
	2 => '<circle cx="16" cy="11" r="3"/><path d="M16 8c0-2.4 1.4-3.5 3-3.5M16 8c0-2.4-1.4-3.5-3-3.5M19 11c2.4 0 3.5 1.4 3.5 3M13 11c-2.4 0-3.5 1.4-3.5 3M16 14v13"/><path d="M16 21c-2.8 0-4.6-1.6-5-4M16 23c2.8 0 4.6-1.6 5-4"/><path d="M6 27h20"/>',
	3 => '<path d="M3 21c2.2 0 2.2 1.5 4.4 1.5S9.6 21 11.8 21s2.2 1.5 4.4 1.5 2.2-1.5 4.4-1.5 2.2 1.5 4.4 1.5S27.2 21 29 21"/><path d="M3 26c2.2 0 2.2 1.5 4.4 1.5S9.6 26 11.8 26s2.2 1.5 4.4 1.5 2.2-1.5 4.4-1.5 2.2 1.5 4.4 1.5S27.2 26 29 26"/><path d="M6 17.5h20M9 17.5V12h14v5.5M7 12l9-6.5 9 6.5"/>',
];
?>
<div <?php echo get_block_wrapper_attributes( [ 'class' => 'splash-places' ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
<?php foreach ( $icons as $n => $paths ) :
	$name = arden_attr( $attributes, "place{$n}Name" );
	$text = arden_attr( $attributes, "place{$n}Text" );
	if ( '' === $name && '' === $text ) {
		continue;
	}
	?>
  <div class="splash-place"<?php echo arden_anim(); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
    <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $paths; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed markup above ?></svg>
    <div>
      <p class="splash-place__name"><?php echo esc_html( $name ); ?></p>
      <p><?php echo esc_html( $text ); ?></p>
    </div>
  </div>
<?php endforeach; ?>
</div>
