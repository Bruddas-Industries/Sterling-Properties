<?php
/**
 * Search and sharing metadata.
 *
 * - Document titles and meta descriptions per page
 * - Open Graph / Twitter card tags, so shared links show a photo and summary
 * - JSON-LD on the homepage (WebSite + ApartmentComplex)
 * - Author archives, ?author=N and the public users REST route are closed,
 *   so the developer login is not discoverable
 *
 * The copy below is the fallback. A page's Excerpt (enabled for pages here,
 * in the editor sidebar under Page → Excerpt) overrides its description, so
 * the client can change it without a deploy. Titles stay in code — filter
 * `arden_seo_pages` to change them.
 *
 * If an SEO plugin is ever activated, the title/description/OG/JSON-LD output
 * steps aside so the two never emit duplicate tags. The sitemap and author
 * lockdown stay on either way.
 */

/**
 * True when a dedicated SEO plugin is handling head metadata.
 */
function arden_seo_plugin_active(): bool {
	return defined( 'WPSEO_VERSION' )            // Yoast
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'THE_SEO_FRAMEWORK_VERSION' )
		|| defined( 'AIOSEO_VERSION' )
		|| defined( 'SEOPRESS_VERSION' );
}

/**
 * Title + description per page, keyed by page slug ('home' = front page).
 * Titles stay under ~60 characters and descriptions under ~160, which is
 * roughly what Google shows before truncating.
 *
 * Copy follows the client-verified constraints in docs/STATUS.md.
 */
function arden_seo_pages(): array {
	// The coming-soon splash's title, description and share copy, as approved on
	// the preview (round 3, 2026-11-23). 'og_title' / 'og_description' are the
	// share-card versions, when they differ.
	return apply_filters( 'arden_seo_pages', [
		'home' => [
			'title'          => 'The Arden — An Active Adult Rental Community Coming Soon to Franklin Township, NJ',
			'description'    => 'The Arden, a new active adult rental community presented by Sterling Properties in Franklin Township, New Jersey, is coming soon. Join the interest list for floor plans, pricing and leasing dates.',
			'og_title'       => 'The Arden — An Active Adult Rental Community, Coming Soon',
			'og_description' => 'Calm, comfortable and contemporary active adult living, coming soon to Franklin Township, New Jersey.',
		],
	] );
}

/**
 * The arden_seo_pages() entry for the current request, or [] if none.
 */
function arden_seo_current(): array {
	$pages = arden_seo_pages();
	if ( is_front_page() ) {
		return $pages['home'] ?? [];
	}
	if ( is_page() ) {
		$post = get_queried_object();
		return $pages[ $post->post_name ?? '' ] ?? [];
	}
	return [];
}

/**
 * Meta description for the current request: the page Excerpt if the client
 * wrote one, otherwise the theme's copy, otherwise the site tagline.
 */
function arden_seo_description(): string {
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post && has_excerpt( $post ) ) {
			return wp_strip_all_tags( get_the_excerpt( $post ), true );
		}
	}
	$entry = arden_seo_current();
	return $entry['description'] ?? (string) get_bloginfo( 'description' );
}

// Excerpt box for pages, so descriptions are editable in the block editor.
add_action( 'init', function (): void {
	add_post_type_support( 'page', 'excerpt' );
} );

// Search Console ownership: URL-prefix property https://theardennj.com/,
// HTML-tag method (2026-12-09). Google re-checks it periodically, so removing it
// un-verifies the property. The Arden only — never copy it to another property.
// Printed even when an SEO plugin is active.
add_action( 'wp_head', function (): void {
	if ( is_front_page() ) {
		echo '<meta name="google-site-verification" content="78I9GD5xd-T5xLUjpU7p2igGHgGfgMfUgjP5Hh2ltXU">' . "\n";
	}
}, 1 );

add_filter( 'document_title_separator', fn() => '|' );

add_filter( 'pre_get_document_title', function ( string $title ): string {
	if ( arden_seo_plugin_active() ) {
		return $title;
	}
	$entry = arden_seo_current();
	return $entry['title'] ?? $title;
} );


// ---------------------------------------------------------------------------
// HEAD TAGS — description, Open Graph, Twitter card
// ---------------------------------------------------------------------------

function arden_seo_head_tags(): void {
	if ( arden_seo_plugin_active() || is_404() || is_search() ) {
		return;
	}

	$description = arden_seo_description();
	$entry       = arden_seo_current();
	$url         = is_front_page() ? home_url( '/' ) : (string) wp_get_canonical_url();

	// Featured image if the page has one, otherwise the 1200×630 share card
	// (the hero: logo, "Coming Soon" and the community line on the contours).
	$image = [
		'url'    => get_template_directory_uri() . '/assets/images/social/share.jpg',
		'width'  => 1200,
		'height' => 630,
		'alt'    => 'The Arden — an active adult rental community, coming soon to Franklin Township, NJ',
	];
	if ( is_singular() && has_post_thumbnail() ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
		if ( $src ) {
			$image = [
				'url'    => $src[0],
				'width'  => (int) $src[1],
				'height' => (int) $src[2],
				'alt'    => (string) get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ),
			];
		}
	}

	$tags = [
		[ 'name', 'description', $description ],
		[ 'property', 'og:locale', 'en_US' ],
		[ 'property', 'og:type', 'website' ],
		[ 'property', 'og:site_name', get_bloginfo( 'name' ) ],
		[ 'property', 'og:title', $entry['og_title'] ?? wp_get_document_title() ],
		[ 'property', 'og:description', $entry['og_description'] ?? $description ],
		[ 'property', 'og:url', $url ],
		[ 'property', 'og:image', $image['url'] ],
		[ 'property', 'og:image:width', (string) $image['width'] ],
		[ 'property', 'og:image:height', (string) $image['height'] ],
		[ 'property', 'og:image:alt', $image['alt'] ],
		[ 'name', 'twitter:card', 'summary_large_image' ],
	];

	foreach ( $tags as [ $attr, $key, $value ] ) {
		if ( '' === $value ) {
			continue;
		}
		$escaped = 'og:url' === $key || 'og:image' === $key ? esc_url( $value ) : esc_attr( $value );
		printf( "<meta %s=\"%s\" content=\"%s\">\n", $attr, esc_attr( $key ), $escaped );
	}
}
add_action( 'wp_head', 'arden_seo_head_tags', 2 );


// ---------------------------------------------------------------------------
// STRUCTURED DATA — homepage only
// ---------------------------------------------------------------------------

function arden_seo_schema(): void {
	if ( arden_seo_plugin_active() || ! is_front_page() ) {
		return;
	}

	$home = home_url( '/' );
	$img  = get_template_directory_uri() . '/assets/images/';

	// Nina's amenity and unit-feature lists (round 3, 2026-11-23), as on the page.
	$amenities = [
		'Fitness Center', 'Community Garden', 'Courtyard / Pergola', 'Dog Park',
		'Community Clubroom', 'Pet Friendly', 'Private Road',
		'Balconies', 'Quartz Countertops', 'Stainless Steel Appliances', 'In-Unit Laundry',
		'Private, Covered Garage Parking Available', 'Storage Rooms Available',
	];

	// Telephone from Nina (2026-12-14). No opening hours or geo: neither is
	// confirmed yet (STATUS → "Waiting on Nina"). Add them here when they are.
	$graph = [
		[
			'@type' => 'WebSite',
			'@id'   => $home . '#website',
			'url'   => $home,
			'name'  => get_bloginfo( 'name' ),
		],
		[
			'@type'          => 'ApartmentComplex',
			'@id'            => $home . '#residence',
			'name'           => 'The Arden',
			'url'            => $home,
			'description'    => arden_seo_description(),
			'image'          => [ $img . 'social/share.jpg' ],
			'logo'           => $img . 'site-icon/site-icon-512.png',
			'telephone'      => '+1-732-917-4956',
			'email'          => 'thearden@spgnj.com',
			'address'        => [
				'@type'           => 'PostalAddress',
				'streetAddress'   => '100 Spangenburg Lane',
				'addressLocality' => 'Franklin Township',
				'addressRegion'   => 'NJ',
				'postalCode'      => '08873',
				'addressCountry'  => 'US',
			],
			'amenityFeature' => array_map(
				fn( string $name ) => [ '@type' => 'LocationFeatureSpecification', 'name' => $name, 'value' => true ],
				$amenities
			),
		],
	];

	printf(
		"<script type=\"application/ld+json\">%s</script>\n",
		wp_json_encode( [ '@context' => 'https://schema.org', '@graph' => $graph ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG )
	);
}
add_action( 'wp_head', 'arden_seo_schema', 3 );


// ---------------------------------------------------------------------------
// SITEMAP
// ---------------------------------------------------------------------------

// Nothing to hide: the splash is one page.


// ---------------------------------------------------------------------------
// AUTHOR LOCKDOWN — keep the login out of public URLs
// ---------------------------------------------------------------------------

// /author/<login>/ and ?author=N both resolve to an author archive. Priority 1
// runs before core's redirect_canonical, which would otherwise turn ?author=1
// into /author/<login>/ and reveal it.
add_action( 'template_redirect', function (): void {
	if ( is_author() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 1 );

// /wp-json/wp/v2/users lists every author of a published page, login slug
// included. The block editor still needs it, so only logged-out requests lose it.
add_filter( 'rest_endpoints', function ( array $endpoints ): array {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( str_starts_with( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
} );

// oEmbed responses (used when a page link is pasted into another site) name
// the author and link to their archive. Credit the site instead.
add_filter( 'oembed_response_data', function ( array $data ): array {
	$data['author_name'] = get_bloginfo( 'name' );
	$data['author_url']  = home_url( '/' );
	return $data;
} );
