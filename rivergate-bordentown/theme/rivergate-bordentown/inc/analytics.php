<?php
/**
 * Google Analytics 4.
 *
 * - The gtag.js tag in <head>, for this property's GA4 web data stream
 * - generate_lead when a form submission is saved as a Lead (not when it is
 *   caught as spam), so the GA lead count matches wp-admin → Leads
 * - phone_click / email_click when a tel: or mailto: link is clicked
 *
 * Page views, scrolls, outbound clicks (AppFolio, Maps), file downloads and
 * video plays come from the data stream's Enhanced Measurement, not from here.
 *
 * The measurement ID is RIVERGATE_GA_ID in functions.php. Nothing is output
 * unless ALL of these hold:
 *   - the ID is set (an empty ID turns analytics off);
 *   - the environment is production (Local sets WP_ENVIRONMENT_TYPE 'local');
 *   - the site is visible to search engines (a site still on the staging host
 *     with "Discourage search engines" ticked is pre-launch and not measured);
 *   - the visitor is logged out, so staff and editors never count. Varnish
 *     does not cache logged-in requests, so this never leaks into a cached page.
 *
 * Google signals and ad personalisation are off: these sites measure, they do
 * not advertise. Turn them on here and in GA only if Sterling runs Google Ads.
 *
 * The tag is in the page HTML, so a changed ID reaches logged-out visitors
 * only after Varnish is purged (OPERATIONS → Caching).
 */

/**
 * The GA4 measurement ID, or '' when analytics should not run on this request.
 */
function rivergate_ga_id(): string {
	$id = (string) apply_filters( 'rivergate_ga_id', defined( 'RIVERGATE_GA_ID' ) ? RIVERGATE_GA_ID : '' );

	if ( ! preg_match( '/^G-[A-Z0-9]{4,}$/', $id )
		|| 'production' !== wp_get_environment_type()
		|| ! get_option( 'blog_public' )
		|| is_user_logged_in()
	) {
		return '';
	}
	return $id;
}

/**
 * The tag itself, plus the tel:/mailto: click listener. Early in <head>, as
 * Google asks, but after the SEO tags.
 */
add_action( 'wp_head', function (): void {
	$id = rivergate_ga_id();
	if ( '' === $id ) {
		return;
	}
	$config = wp_json_encode( [
		'allow_google_signals'             => false,
		'allow_ad_personalization_signals' => false,
	] );
	?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $id ); ?>"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', <?php echo wp_json_encode( $id ); ?>, <?php echo $config; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_json_encode of literals. ?>);
document.addEventListener('click', function (e) {
	var a = e.target.closest && e.target.closest('a[href^="tel:"], a[href^="mailto:"]');
	if (a) { gtag('event', a.protocol === 'tel:' ? 'phone_click' : 'email_click'); }
});
</script>
	<?php
}, 4 );

/**
 * Leads saved during this request, by form name ('tour', 'inquiry').
 *
 * @var string[]
 */
$GLOBALS['rivergate_ga_leads'] = [];

/**
 * A form submission was saved as a Lead (inc/leads.php). Spam never gets here.
 * Counted whether or not the email went out: the lead is in wp-admin either way.
 */
add_action( 'rivergate_lead_submitted', function ( int $lead_id, string $form ): void {
	$GLOBALS['rivergate_ga_leads'][] = $form;
}, 10, 2 );

/**
 * Report the leads late in the footer. The tour form is handled while the page
 * content renders and the inquiry pop-up at wp_footer priority 10, so both have
 * run by now. Form posts are never cached, so this only reaches the submitter.
 */
add_action( 'wp_footer', function (): void {
	if ( empty( $GLOBALS['rivergate_ga_leads'] ) || '' === rivergate_ga_id() ) {
		return;
	}
	echo "<script>\n";
	foreach ( array_unique( $GLOBALS['rivergate_ga_leads'] ) as $form ) {
		printf( "gtag('event', 'generate_lead', %s);\n", wp_json_encode( [ 'form_name' => $form ] ) );
	}
	echo "</script>\n";
}, 100 );
