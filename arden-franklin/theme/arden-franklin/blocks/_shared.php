<?php
/**
 * Shared helpers for The Arden's dynamic blocks.
 *
 * The splash needs only the editor guard. When the full site is built, bring
 * the amenity, floor-plan and icon helpers back from Riverbend's _shared.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Are we rendering inside the block editor (ServerSideRender REST request)?
 * Used to suppress scroll-reveal hooks so previews aren't blank (main.js, which
 * adds the .is-visible class, does not run in the editor canvas), and to skip
 * form handling.
 */
function arden_in_editor(): bool {
	return defined( 'REST_REQUEST' ) && REST_REQUEST;
}

/**
 * Returns the ` data-animate` attribute string for front-end output, or an
 * empty string in the editor (where [data-animate] would stay opacity:0).
 *
 * @param string $variant Optional reveal variant: '', 'fade', 'left', 'right', 'scale'.
 */
function arden_anim( string $variant = '' ): string {
	if ( arden_in_editor() ) {
		return '';
	}
	return $variant ? ' data-animate="' . esc_attr( $variant ) . '"' : ' data-animate';
}

/**
 * An attribute's value, or $fallback when it is missing or blank. Lets a block
 * keep showing its default copy if the client clears a field.
 */
function arden_attr( array $attributes, string $key, string $fallback = '' ): string {
	$value = isset( $attributes[ $key ] ) ? trim( (string) $attributes[ $key ] ) : '';
	return '' !== $value ? $value : $fallback;
}
