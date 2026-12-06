<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php /* The coming-soon header has no menu: two section links and the Inquire
         button. The full site (December) brings back Riverbend's overlay nav. */ ?>
<header class="site-header" id="site-header" role="banner">
    <nav class="nav-inner" aria-label="<?php esc_attr_e( 'Primary navigation', 'arden-franklin' ); ?>">

        <?php /* Espresso logo on the light field, Stone over the hero (global.css 29c). */ ?>
        <a href="<?php echo esc_url( is_front_page() ? '#top' : home_url( '/' ) ); ?>" class="nav-logo" aria-label="<?php esc_attr_e( 'The Arden — back to top', 'arden-franklin' ); ?>">
            <img class="logo--on-light" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/logos/the-arden-logo-espresso.png"
                 alt="<?php esc_attr_e( 'The Arden', 'arden-franklin' ); ?>" width="129" height="46">
            <img class="logo--on-dark" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/logos/the-arden-logo-stone.png"
                 alt="<?php esc_attr_e( 'The Arden', 'arden-franklin' ); ?>" width="129" height="46">
        </a>

        <div class="nav-actions">
            <a href="<?php echo esc_url( arden_section_url( 'about' ) ); ?>" class="splash-nav-link"><?php esc_html_e( 'About', 'arden-franklin' ); ?></a>
            <a href="<?php echo esc_url( arden_section_url( 'setting' ) ); ?>" class="splash-nav-link"><?php esc_html_e( 'The Setting', 'arden-franklin' ); ?></a>
            <a href="<?php echo esc_url( arden_section_url( 'inquire' ) ); ?>" class="btn btn--nav"><?php esc_html_e( 'Inquire', 'arden-franklin' ); ?></a>
        </div>

    </nav>
</header>

<main id="top" role="main">
