<?php
/**
 * Drop-down menu item of the header (c-submenu), made of core blocks: the link to a page, a toggle
 * button and a Page List block with the page's published sub-pages. The header patterns call it,
 * so the sub-pages of the site's own page are listed; edited in the Site Editor it stays ordinary
 * blocks.
 *
 * Opens on hover and keyboard focus without JavaScript; resources/scripts/components/submenu.js
 * adds click and touch, Escape and aria-expanded.
 *
 * @package AthleticsClub
 */

declare( strict_types = 1 );

namespace AthleticsClub;

defined( 'ABSPATH' ) || exit;

final class Submenu {

	/**
	 * Block markup of the menu item.
	 *
	 * @param string $slug    Path of the page whose sub-pages are listed (e.g. 'about').
	 * @param string $label   Text of the menu item.
	 * @param string $variant Design of the list (classic, light, dark, city).
	 */
	public static function markup( string $slug, string $label, string $variant ): string {
		$page = get_page_by_path( $slug );
		$url  = $page instanceof \WP_Post ? (string) get_permalink( $page ) : home_url( '/' . $slug . '/' );
		$link = sprintf( '<a class="c-submenu__link" href="%s">%s</a>', esc_url( $url ), esc_html( $label ) );
		$item = '<!-- wp:paragraph {"className":"c-nav__item c-submenu__item"} -->' . "\n"
			. '<p class="c-nav__item c-submenu__item">' . $link . '</p>' . "\n<!-- /wp:paragraph -->";

		$children = $page instanceof \WP_Post ? get_pages( array( 'parent' => $page->ID, 'post_status' => 'publish', 'number' => 1 ) ) : array();
		if ( ! $children ) {
			return $item;
		}
		/* translators: %s: menu item, e.g. "About". */
		$hidden = esc_html( sprintf( __( 'Sub-pages: %s', 'athletics-club' ), $label ) );
		$button = '<!-- wp:html -->' . "\n"
			. '<button type="button" class="c-submenu__toggle js-submenu-toggle" aria-expanded="false"><span class="u-visually-hidden">' . $hidden . '</span>'
			. '<svg class="c-submenu__icon" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M2 4.5 6 8.5 10 4.5" fill="none" stroke="currentColor" stroke-width="2"/></svg></button>'
			. "\n<!-- /wp:html -->";
		$list   = sprintf( '<!-- wp:page-list {"parentPageID":%d,"className":"c-submenu__list"} /-->', $page->ID );
		$class  = 'c-submenu c-submenu--' . sanitize_html_class( $variant ) . ' js-submenu';

		return sprintf(
			'<!-- wp:group {"className":"%1$s","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group %1$s">%2$s' . "\n\n" . '%3$s' . "\n\n" . '%4$s</div>' . "\n<!-- /wp:group -->",
			$class,
			$item,
			$button,
			$list
		);
	}
}
