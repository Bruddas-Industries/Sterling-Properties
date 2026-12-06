<?php
/**
 * Block editor integration for The Arden.
 *
 * - Registers the theme's dynamic blocks (blocks/*) from their block.json.
 * - Adds an "Arden" block category + button block styles that map core
 *   buttons onto the theme's .btn appearance.
 * - Enqueues the no-build editor script (assets/js/blocks-editor.js).
 * - Registers an "Arden" pattern category (pattern files live in /patterns,
 *   auto-registered by WordPress 6.0+).
 * - Adds the .has-video-hero body class on pages that use arden/splash-hero so
 *   the navigation goes transparent over the hero.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/../blocks/_shared.php';

/**
 * Register the dynamic blocks from their block.json directories.
 */
function arden_register_blocks(): void {
	$blocks = [ 'splash-hero', 'splash-places', 'interest-form' ];
	foreach ( $blocks as $block ) {
		register_block_type( get_template_directory() . '/blocks/' . $block );
	}
}
add_action( 'init', 'arden_register_blocks' );

/**
 * Add an "Arden" category to the block inserter.
 */
add_filter( 'block_categories_all', function ( array $categories ): array {
	array_unshift( $categories, [
		'slug'  => 'arden',
		'title' => __( 'The Arden', 'arden-franklin' ),
		'icon'  => null,
	] );
	return $categories;
} );

/**
 * Enqueue the editor-only script that supplies the dynamic blocks' edit UI.
 */
add_action( 'enqueue_block_editor_assets', function (): void {
	wp_enqueue_script(
		'arden-blocks-editor',
		get_template_directory_uri() . '/assets/js/blocks-editor.js',
		[ 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ],
		ARDEN_VERSION,
		true
	);
	wp_set_script_translations( 'arden-blocks-editor', 'arden-franklin' );
} );

/**
 * Button block styles that map core buttons onto the theme's .btn appearance,
 * plus the "Eyebrow" paragraph style. Visual rules live in global.css.
 */
add_action( 'init', function (): void {
	register_block_style( 'core/button', [ 'name' => 'arden-primary',   'label' => __( 'Arden Primary',   'arden-franklin' ) ] );
	register_block_style( 'core/button', [ 'name' => 'arden-secondary', 'label' => __( 'Arden Secondary', 'arden-franklin' ) ] );
	register_block_style( 'core/button', [ 'name' => 'arden-ghost',     'label' => __( 'Arden Ghost (dark)', 'arden-franklin' ) ] );
	register_block_style( 'core/paragraph', [ 'name' => 'arden-eyebrow', 'label' => __( 'Eyebrow', 'arden-franklin' ) ] );
} );

/**
 * Register the "Arden" pattern category (priority 9 — before WordPress
 * auto-registers the theme's /patterns files on init).
 */
add_action( 'init', function (): void {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category( 'arden', [ 'label' => __( 'The Arden', 'arden-franklin' ) ] );
	}
}, 9 );

/**
 * Transparent-nav body class on any page whose content includes the hero block.
 */
add_filter( 'body_class', function ( array $classes ): array {
	if ( is_page() && has_block( 'arden/splash-hero', get_queried_object() ) ) {
		$classes[] = 'has-video-hero';
	}
	return $classes;
} );
