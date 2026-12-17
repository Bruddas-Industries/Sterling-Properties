<?php
/**
 * The Arden (Franklin Township) — functions.php
 *
 * Forked from riverbend-florhampark 1.0.3 (itself Bellclair 1.1.4 plus the
 * property send-as address), cut down to the coming-soon splash: one page,
 * no menus, CPTs, ACF, map or inquiry pop-up. The full site (December) brings
 * those back from Riverbend.
 */

define( 'ARDEN_VERSION', '1.0.4' );
// Google Analytics 4 measurement ID (G-…) of this property's web data stream,
// in the Sterling Properties GA account. '' turns analytics off (inc/analytics.php;
// OPERATIONS → Analytics).
define( 'ARDEN_GA_ID', 'G-NBVLMKC11E' );
// This property's sending address. FluentSMTP picks its connection by matching
// the From address against each connection's sender, exactly and case-sensitively,
// so this must match the sender Rob saves in FluentSMTP character for character
// (inc/email-settings.php; OPERATIONS → Mail). He capitalised the others
// ("Riverbend@", "Rivergate@", "Bellclaire@"): change this to match once he
// has set up thearden@spgnj.com.
define( 'ARDEN_MAIL_FROM', 'thearden@spgnj.com' );
// Where interest-list submissions go when the form block has no recipient of its own.
define( 'ARDEN_LEADS_TO', 'thearden@spgnj.com' );
// Leasing phone (Nina, 2026-12-14), as shown and as dialled. Used by the thank-you
// email and the form's error message; the page shows it as pattern content.
define( 'ARDEN_PHONE', '(732) 917-4956' );
define( 'ARDEN_PHONE_TEL', '+17329174956' );
// Brand faces are Ansam and Mont, which are commercial and not yet licensed for
// web; Cormorant and Montserrat stand in. Josefin Sans is the third brand face
// and is a Google Font. See assets/fonts/README.txt and the @font-face block at
// the end of global.css. Drop the stand-ins from this URL once the licensed
// files are self-hosted.
define( 'ARDEN_FONTS_URL', 'https://fonts.googleapis.com/css2?family=Cormorant:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Josefin+Sans:wght@400;600&family=Montserrat:wght@400;500&display=swap' );

// Block editor integration: dynamic blocks, block styles, patterns, body class.
require_once get_template_directory() . '/inc/blocks.php';
// Form submissions are saved as Leads before they are emailed; spam checks.
require_once get_template_directory() . '/inc/leads.php';
// The HTML thank-you email sent to each person who joins the interest list.
require_once get_template_directory() . '/inc/autoresponder.php';
// Lets a non-Administrator (Sterling IT) configure FluentSMTP.
require_once get_template_directory() . '/inc/email-settings.php';
// Titles, descriptions, Open Graph, JSON-LD, author lockdown.
require_once get_template_directory() . '/inc/seo.php';
// Google Analytics 4: the tag, lead events, phone/email clicks.
require_once get_template_directory() . '/inc/analytics.php';


// ---------------------------------------------------------------------------
// 1. THEME SETUP
// ---------------------------------------------------------------------------

function arden_theme_setup(): void {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list',
        'gallery', 'caption', 'style', 'script',
    ] );
    add_theme_support( 'align-wide' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'responsive-embeds' );
    add_editor_style( array_filter( [ ARDEN_FONTS_URL, 'assets/css/global.css' ] ) );
}
add_action( 'after_setup_theme', 'arden_theme_setup' );


// ---------------------------------------------------------------------------
// 2. ENQUEUE ASSETS
// ---------------------------------------------------------------------------

function arden_enqueue_assets(): void {
    if ( ARDEN_FONTS_URL ) {
        wp_enqueue_style( 'arden-fonts', ARDEN_FONTS_URL, [], null );
    }

    wp_enqueue_style(
        'arden-global',
        get_template_directory_uri() . '/assets/css/global.css',
        ARDEN_FONTS_URL ? [ 'arden-fonts' ] : [],
        ARDEN_VERSION
    );

    wp_enqueue_script(
        'arden-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        ARDEN_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'arden_enqueue_assets' );

// Open the Google Fonts connections early.
function arden_resource_hints( array $urls, string $relation ): array {
    if ( ARDEN_FONTS_URL && 'preconnect' === $relation ) {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = [ 'href' => 'https://fonts.gstatic.com', 'crossorigin' ];
    }
    return $urls;
}
add_filter( 'wp_resource_hints', 'arden_resource_hints', 10, 2 );


// ---------------------------------------------------------------------------
// 3. PAGE TEMPLATES
// ---------------------------------------------------------------------------

function arden_add_page_templates( array $templates ): array {
    // Pages are built with the block editor on the Block Canvas template, from
    // the "Arden Page — *" block patterns (see patterns/page-*.php).
    $templates['templates/page-canvas.php'] = __( 'Block Canvas (Full Width)', 'arden-franklin' );
    return $templates;
}
add_filter( 'theme_page_templates', 'arden_add_page_templates' );


// ---------------------------------------------------------------------------
// 4. CLEAN UP WORDPRESS HEAD
// ---------------------------------------------------------------------------

function arden_clean_head(): void {
    remove_action( 'wp_head', 'rsd_link' );
    remove_action( 'wp_head', 'wlwmanifest_link' );
    remove_action( 'wp_head', 'wp_generator' );
    remove_action( 'wp_head', 'wp_shortlink_wp_head' );
    remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
}
add_action( 'init', 'arden_clean_head' );

// Core's users sitemap lists every author of a published page — here, the
// developer login. A property site has no author archives worth indexing.
function arden_remove_users_sitemap( $provider, string $name ) {
    return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'arden_remove_users_sitemap', 10, 2 );

// Browser/home-screen icon: the "ar" mark, shipped with the theme in
// assets/images/site-icon/ (one PNG per size core asks for). Feeding it through
// get_site_icon_url lets core emit every <link rel="icon"> tag on the front end,
// wp-admin and login, and makes /favicon.ico redirect here instead of to the
// WordPress logo. A Site Icon set in the Customizer still wins.
function arden_site_icon_url( $url, int $size, $blog_id ) {
    if ( get_option( 'site_icon' ) || ( $blog_id && (int) $blog_id !== get_current_blog_id() ) ) {
        return $url;
    }
    $file = 512;
    foreach ( [ 32, 180, 192, 270 ] as $available ) {
        if ( $size <= $available ) {
            $file = $available;
            break;
        }
    }
    return get_template_directory_uri() . '/assets/images/site-icon/site-icon-' . $file . '.png?ver=' . ARDEN_VERSION;
}
add_filter( 'get_site_icon_url', 'arden_site_icon_url', 10, 3 );


// ---------------------------------------------------------------------------
// 5. BODY CLASSES
// ---------------------------------------------------------------------------

function arden_body_classes( array $classes ): array {
    if ( is_page() ) {
        $post = get_post();
        if ( $post ) {
            $classes[] = 'page-' . $post->post_name;
        }
    }
    // The coming-soon site is one page: the splash header and footer apply everywhere.
    $classes[] = 'is-splash';
    return $classes;
}
add_filter( 'body_class', 'arden_body_classes' );


// ---------------------------------------------------------------------------
// 6. LINKS IN THE HEADER AND FOOTER
// ---------------------------------------------------------------------------

/**
 * A link to a section of the splash: a bare fragment on the front page (so the
 * smooth scroll in main.js handles it), the front page plus fragment elsewhere.
 */
function arden_section_url( string $id ): string {
    return is_front_page() ? '#' . $id : home_url( '/#' . $id );
}
