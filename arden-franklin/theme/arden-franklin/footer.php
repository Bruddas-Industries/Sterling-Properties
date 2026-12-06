<?php
/**
 * footer.php — The Arden (coming-soon splash)
 */
$ar_assets = get_template_directory_uri() . '/assets';
?>

</main><!-- /#top -->

<footer class="site-footer" role="contentinfo">

    <div class="footer-inner">
        <a href="<?php echo esc_url( is_front_page() ? '#top' : home_url( '/' ) ); ?>" class="footer-logo" aria-label="<?php esc_attr_e( 'The Arden — back to top', 'arden-franklin' ); ?>">
            <img src="<?php echo esc_url( $ar_assets ); ?>/images/logos/the-arden-logo-stone.png"
                 alt="<?php esc_attr_e( 'The Arden', 'arden-franklin' ); ?>" width="201" height="72">
        </a>

        <nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer navigation', 'arden-franklin' ); ?>">
            <a href="<?php echo esc_url( arden_section_url( 'about' ) ); ?>"><?php esc_html_e( 'About', 'arden-franklin' ); ?></a>
            <a href="<?php echo esc_url( arden_section_url( 'setting' ) ); ?>"><?php esc_html_e( 'The Setting', 'arden-franklin' ); ?></a>
            <a href="<?php echo esc_url( arden_section_url( 'inquire' ) ); ?>"><?php esc_html_e( 'Inquire', 'arden-franklin' ); ?></a>
        </nav>
    </div><!-- /.footer-inner -->

    <div class="footer-badges" aria-label="<?php esc_attr_e( 'Fair housing and accessibility', 'arden-franklin' ); ?>">
        <img src="<?php echo esc_url( $ar_assets ); ?>/images/badges/equal-housing.svg" alt="<?php esc_attr_e( 'Equal Housing Opportunity', 'arden-franklin' ); ?>" width="26" height="25">
        <img src="<?php echo esc_url( $ar_assets ); ?>/images/badges/accessible.svg" alt="<?php esc_attr_e( 'Accessible community', 'arden-franklin' ); ?>" width="22" height="25">
        <img src="<?php echo esc_url( $ar_assets ); ?>/images/badges/no-smoking.svg" alt="<?php esc_attr_e( 'Smoke-free community', 'arden-franklin' ); ?>" width="25" height="25">
    </div>

    <div class="footer-bottom">
        <p class="footer-bottom__copy">
            &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> The Arden. A Sterling Properties Community. All rights reserved.
            Made with <span class="footer-heart" role="img" aria-label="love">&#9829;&#xFE0E;</span> by <a href="https://bruddasindustries.com" target="_blank" rel="noopener noreferrer">Brudda's Industries</a>.
        </p>
        <a class="footer-bottom__brand" href="https://sterlingpropertiesnj.com" target="_blank" rel="noopener noreferrer"
           aria-label="<?php esc_attr_e( 'A Sterling Properties community', 'arden-franklin' ); ?>">
            <img class="footer-sterling-logo" src="<?php echo esc_url( $ar_assets ); ?>/images/logos/sterling-logo-white.png" alt="Sterling Properties">
        </a>
        <div class="footer-bottom__links">
            <?php /* No Privacy Policy link: Sterling has no published policy to point at. */ ?>
            <a href="<?php echo esc_url( arden_section_url( 'inquire' ) ); ?>"><?php esc_html_e( 'Join the Interest List', 'arden-franklin' ); ?></a>
        </div>
    </div><!-- /.footer-bottom -->

</footer><!-- /.site-footer -->

<?php wp_footer(); ?>

</body>
</html>
