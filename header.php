<?php
/**
 * The template for displaying the header
 *
 * Displays all of the head element and everything up until the "main" tag.
 *
 * @package solo
 * @since   1.0.2
 */

?><!DOCTYPE html>
<html>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="http://gmpg.org/xfn/11">

    <?php if ( is_singular() && pings_open( get_queried_object() ) ) : ?>
    <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
    <?php endif; ?>

    <?php wp_head(); ?>

</head>
<body <?php body_class(); ?>>

    <?php wp_body_open(); ?>

    <a class="skip-link screen-reader-text" aria-label="first content" href="#sitecontent">
        <?php esc_html_e( 'Skip to content', 'myhero' ); ?>
    </a>

<header class="page-nav-wrapper">
    <div id="page_nav" class="nav-wrapper">
        <div class="myhero-nav-logo">
            <div class="myhero-logo-container site-logo">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="bookmark">
                    <?php
                    if ( function_exists( 'myhero_theme_custom_logo' ) ) {
                        echo wp_kses_post( force_balance_tags( myhero_theme_custom_logo() ) );
                    } else {
                        bloginfo( 'name' );
                    }
                    ?>
                </a>
            </div>
        </div>

        <button
            type="button"
            class="menu-toggle"
            aria-controls="primary-menu-container"
            aria-expanded="false"
            aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'myhero' ); ?>"
        >
            <span class="menu-toggle-bar"></span>
            <span class="menu-toggle-bar"></span>
            <span class="menu-toggle-bar"></span>
        </button>

        <?php
        wp_nav_menu(
            array(
                'theme_location'  => 'primary-menu',
                'depth'           => 3,
                'container'       => 'nav',
                'container_id'    => 'primary-menu-container',
                'container_class' => 'primary-menu-container',
                'container_aria_label' => esc_attr__( 'Primary Navigation', 'myhero' ),
                'menu_class'      => 'page-nav',
                'fallback_cb'     => 'wp_page_menu',
            )
        );
        ?>
    </div>
</header>