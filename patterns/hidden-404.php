<?php
/**
 * Title: 404
 * Slug: athletics-club/hidden-404
 * Inserter: no
 * Description: The content of the 404 page.
 *
 * @package AthleticsClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Page title"},"className":"c-block b-page-header b-page-header--band","layout":{"type":"default"}} -->
<div class="wp-block-group c-block b-page-header b-page-header--band"><!-- wp:group {"className":"o-container b-page-header__inner","layout":{"type":"default"}} -->
<div class="wp-block-group o-container b-page-header__inner"><!-- wp:html -->
<span class="b-page-header__bar" aria-hidden="true"></span>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"c-label"} -->
<p class="c-label"><?php esc_html_e( 'Error 404', 'athletics-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"c-title c-title--page"} -->
<h1 class="wp-block-heading c-title c-title--page"><?php esc_html_e( 'Page not found', 'athletics-club' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"main","className":"b-content","layout":{"type":"default"}} -->
<main class="wp-block-group b-content"><!-- wp:group {"className":"o-container o-container--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group o-container o-container--narrow"><!-- wp:paragraph {"className":"c-prose"} -->
<p class="c-prose"><?php esc_html_e( 'The page you are looking for does not exist or has moved. Search the site or go back to the homepage.', 'athletics-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'search form label', 'athletics-club' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr_x( 'Search', 'search button text', 'athletics-club' ); ?>"} /--></div>
<!-- /wp:group --></main>
<!-- /wp:group -->
