<?php
/**
 * Sections of the theme: every part of a page (hero, races, news, header, footer, ...) is a core
 * Group block with the section's BEM classes, and one section can have variants (one per design,
 * or its own, e.g. sponsors as a grid or a list):
 *
 *   <section class="wp-block-group c-block b-hero b-hero--light"> core blocks </section>
 *
 * The theme registers no block types. In the editor (resources/scripts/editor/sections.js) every
 * section is a variation of the Group block in the inserter, filled with the content of the design
 * in use, and a selected section gets a Variant panel.
 *
 * @package AthleticsClub
 */

declare( strict_types = 1 );

namespace AthleticsClub;

use AthleticsClub\Contracts\Registrable;

defined( 'ABSPATH' ) || exit;

final class Sections implements Registrable {

	public const EDITOR_HANDLE = 'athletics-club-sections';
	public const EDITOR_JS     = 'public/js/editor/sections.js';

	public function register(): void {
		add_action( 'enqueue_block_editor_assets', array( $this, 'editor_script' ), 5 );
	}

	/**
	 * The editor script and the sections' settings.
	 */
	public function editor_script(): void {
		$path = get_theme_file_path( self::EDITOR_JS );
		wp_enqueue_script(
			self::EDITOR_HANDLE,
			get_theme_file_uri( self::EDITOR_JS ),
			array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-compose', 'wp-element', 'wp-hooks', 'wp-i18n', 'wp-data' ),
			file_exists( $path ) ? (string) filemtime( $path ) : Theme::version(),
			array( 'in_footer' => true )
		);
		wp_set_script_translations( self::EDITOR_HANDLE, 'athletics-club', get_template_directory() . '/languages' );
		wp_add_inline_script( self::EDITOR_HANDLE, 'window.athleticsClubSections = ' . wp_json_encode( self::all() ) . ';', 'before' );
	}

	/**
	 * Section slug => settings: title, description, icon, BEM class, HTML tag, whether it holds
	 * blocks, default variant, variants (slug => label) and the blocks a new one starts with.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function all(): array {
		static $all = null;
		return $all ??= array(
			'blog-quote' => array(
				'title'       => __( 'Blog and quote', 'athletics-club' ),
				'description' => __( 'The club motto next to the latest blog posts.', 'athletics-club' ),
				'icon'        => 'rss',
				'class'       => 'b-blog-quote',
				'tagName'     => 'section',
				'inner'       => true,
				'default'     => 'classic',
				'variants'    => array(
					'classic' => __( 'Classic', 'athletics-club' ),
					'light' => __( 'Light', 'athletics-club' ),
					'dark' => __( 'Dark', 'athletics-club' ),
					'city' => __( 'City', 'athletics-club' ),
				),
				'template'    => array(),
			),
			'blog' => array(
				'title'       => __( 'Blog', 'athletics-club' ),
				'description' => __( 'Posts from the club blog.', 'athletics-club' ),
				'icon'        => 'rss',
				'class'       => 'b-blog',
				'tagName'     => 'section',
				'inner'       => true,
				'default'     => 'classic',
				'variants'    => array(
					'classic' => __( 'Classic', 'athletics-club' ),
					'light' => __( 'Light', 'athletics-club' ),
					'dark' => __( 'Dark', 'athletics-club' ),
					'city' => __( 'City', 'athletics-club' ),
				),
				'template'    => array(),
			),
			'card' => array(
				'title'       => __( 'Card', 'athletics-club' ),
				'description' => __( 'A box with content.', 'athletics-club' ),
				'icon'        => 'index-card',
				'class'       => 'c-card',
				'tagName'     => 'div',
				'inner'       => true,
				'default'     => 'default',
				'variants'    => array(
					'default' => __( 'Classic', 'athletics-club' ),
					'accent' => __( 'Highlighted', 'athletics-club' ),
				),
				'template'    => array(
					array(
						'core/paragraph',
						array(
							'className' => 'c-label',
							'placeholder' => __( 'Label', 'athletics-club' ),
						),
					),
					array(
						'core/paragraph',
						array(
							'placeholder' => __( 'Card text', 'athletics-club' ),
						),
					),
				),
			),
			'contact' => array(
				'title'       => __( 'Contact', 'athletics-club' ),
				'description' => __( 'Contact details as cards.', 'athletics-club' ),
				'icon'        => 'email',
				'class'       => 'b-contact',
				'tagName'     => 'div',
				'inner'       => true,
				'default'     => 'cards',
				'variants'    => array(
					'cards' => __( 'Cards', 'athletics-club' ),
					'list' => __( 'List', 'athletics-club' ),
				),
				'template'    => array(
					array(
						'athletics-club/card',
						array(
							'className' => 'b-contact__item',
						),
						array(
							array(
								'core/paragraph',
								array(
									'className' => 'c-label',
									'content' => __( 'E-mail', 'athletics-club' ),
								),
							),
							array(
								'core/paragraph',
								array(
									'className' => 'b-contact__value',
									'content' => '<a href="mailto:hello@example.com">hello@example.com</a>',
								),
							),
						),
					),
					array(
						'athletics-club/card',
						array(
							'className' => 'b-contact__item',
						),
						array(
							array(
								'core/paragraph',
								array(
									'className' => 'c-label',
									'content' => __( 'Address', 'athletics-club' ),
								),
							),
							array(
								'core/paragraph',
								array(
									'className' => 'b-contact__value',
									'content' => __( '123 Harbour Road, Riverside', 'athletics-club' ),
								),
							),
						),
					),
				),
			),
			'features' => array(
				'title'       => __( 'How we run', 'athletics-club' ),
				'description' => __( 'Three short points about how the club works.', 'athletics-club' ),
				'icon'        => 'columns',
				'class'       => 'b-features',
				'tagName'     => 'section',
				'inner'       => true,
				'default'     => 'classic',
				'variants'    => array(
					'classic' => __( 'Classic', 'athletics-club' ),
					'light' => __( 'Light', 'athletics-club' ),
					'dark' => __( 'Dark', 'athletics-club' ),
					'city' => __( 'City', 'athletics-club' ),
				),
				'template'    => array(),
			),
			'footer' => array(
				'title'       => __( 'Footer', 'athletics-club' ),
				'description' => __( 'Footer with contact details and links.', 'athletics-club' ),
				'icon'        => 'table-row-after',
				'class'       => 'c-footer',
				'tagName'     => 'footer',
				'inner'       => true,
				'default'     => 'classic',
				'variants'    => array(
					'classic' => __( 'Classic', 'athletics-club' ),
					'light' => __( 'Light', 'athletics-club' ),
					'dark' => __( 'Dark', 'athletics-club' ),
					'city' => __( 'City', 'athletics-club' ),
				),
				'template'    => array(),
			),
			'header' => array(
				'title'       => __( 'Header', 'athletics-club' ),
				'description' => __( 'Site header with logo and menu.', 'athletics-club' ),
				'icon'        => 'table-row-before',
				'class'       => 'c-header',
				'tagName'     => 'header',
				'inner'       => true,
				'default'     => 'classic',
				'variants'    => array(
					'classic' => __( 'Classic', 'athletics-club' ),
					'light' => __( 'Light', 'athletics-club' ),
					'dark' => __( 'Dark', 'athletics-club' ),
					'city' => __( 'City', 'athletics-club' ),
				),
				'template'    => array(),
			),
			'hero' => array(
				'title'       => __( 'Hero', 'athletics-club' ),
				'description' => __( 'The top of the homepage: the club message, a photo and buttons.', 'athletics-club' ),
				'icon'        => 'cover-image',
				'class'       => 'b-hero',
				'tagName'     => 'section',
				'inner'       => true,
				'default'     => 'classic',
				'variants'    => array(
					'classic' => __( 'Classic', 'athletics-club' ),
					'light' => __( 'Light', 'athletics-club' ),
					'dark' => __( 'Dark', 'athletics-club' ),
					'city' => __( 'City', 'athletics-club' ),
				),
				'template'    => array(),
			),
			'join' => array(
				'title'       => __( 'Join', 'athletics-club' ),
				'description' => __( 'A call to join the club.', 'athletics-club' ),
				'icon'        => 'groups',
				'class'       => 'b-join',
				'tagName'     => 'section',
				'inner'       => true,
				'default'     => 'classic',
				'variants'    => array(
					'classic' => __( 'Classic', 'athletics-club' ),
					'light' => __( 'Light', 'athletics-club' ),
					'dark' => __( 'Dark', 'athletics-club' ),
					'city' => __( 'City', 'athletics-club' ),
				),
				'template'    => array(),
			),
			'news' => array(
				'title'       => __( 'News', 'athletics-club' ),
				'description' => __( 'Club news.', 'athletics-club' ),
				'icon'        => 'megaphone',
				'class'       => 'b-news',
				'tagName'     => 'section',
				'inner'       => true,
				'default'     => 'classic',
				'variants'    => array(
					'classic' => __( 'Classic', 'athletics-club' ),
					'light' => __( 'Light', 'athletics-club' ),
					'dark' => __( 'Dark', 'athletics-club' ),
					'city' => __( 'City', 'athletics-club' ),
				),
				'template'    => array(),
			),
			'page-header' => array(
				'title'       => __( 'Page title', 'athletics-club' ),
				'description' => __( 'A band with the title at the top of a page.', 'athletics-club' ),
				'icon'        => 'heading',
				'class'       => 'b-page-header',
				'tagName'     => 'div',
				'inner'       => true,
				'default'     => 'band',
				'variants'    => array(
					'band' => __( 'Colour band', 'athletics-club' ),
					'plain' => __( 'No background', 'athletics-club' ),
				),
				'template'    => array(
					array(
						'core/group',
						array(
							'className' => 'o-container b-page-header__inner',
							'layout' => array(
								'type' => 'default',
							),
						),
						array(
							array(
								'core/html',
								array(
									'content' => '<span class="b-page-header__bar" aria-hidden="true"></span>',
								),
							),
							array(
								'core/heading',
								array(
									'level' => 1,
									'className' => 'c-title c-title--page',
									'placeholder' => __( 'Page title', 'athletics-club' ),
								),
							),
						),
					),
				),
			),
			'quote' => array(
				'title'       => __( 'Quote', 'athletics-club' ),
				'description' => __( 'The club motto.', 'athletics-club' ),
				'icon'        => 'editor-quote',
				'class'       => 'b-quote',
				'tagName'     => 'section',
				'inner'       => true,
				'default'     => 'classic',
				'variants'    => array(
					'classic' => __( 'Classic', 'athletics-club' ),
					'light' => __( 'Light', 'athletics-club' ),
					'dark' => __( 'Dark', 'athletics-club' ),
					'city' => __( 'City', 'athletics-club' ),
				),
				'template'    => array(),
			),
			'races' => array(
				'title'       => __( 'Races', 'athletics-club' ),
				'description' => __( 'A list of races with dates and entry links.', 'athletics-club' ),
				'icon'        => 'flag',
				'class'       => 'b-races',
				'tagName'     => 'section',
				'inner'       => true,
				'default'     => 'classic',
				'variants'    => array(
					'classic' => __( 'Classic', 'athletics-club' ),
					'light' => __( 'Light', 'athletics-club' ),
					'dark' => __( 'Dark', 'athletics-club' ),
					'city' => __( 'City', 'athletics-club' ),
				),
				'template'    => array(),
			),
			'sponsors' => array(
				'title'       => __( 'Sponsors', 'athletics-club' ),
				'description' => __( 'Sponsor logos and names.', 'athletics-club' ),
				'icon'        => 'awards',
				'class'       => 'b-sponsors',
				'tagName'     => 'div',
				'inner'       => true,
				'default'     => 'grid',
				'variants'    => array(
					'grid' => __( 'Grid', 'athletics-club' ),
					'list' => __( 'List', 'athletics-club' ),
				),
				'template'    => array(
					array(
						'athletics-club/card',
						array(
							'className' => 'b-sponsors__item',
						),
						array(
							array(
								'core/image',
								array(
									'className' => 'b-sponsors__logo',
									'sizeSlug' => 'full',
								),
							),
							array(
								'core/paragraph',
								array(
									'className' => 'b-sponsors__name',
									'placeholder' => __( 'Sponsor name', 'athletics-club' ),
								),
							),
						),
					),
				),
			),
			'statement' => array(
				'title'       => __( 'Club statement', 'athletics-club' ),
				'description' => __( 'A short statement about what the club is.', 'athletics-club' ),
				'icon'        => 'format-quote',
				'class'       => 'b-statement',
				'tagName'     => 'section',
				'inner'       => true,
				'default'     => 'classic',
				'variants'    => array(
					'classic' => __( 'Classic', 'athletics-club' ),
					'light' => __( 'Light', 'athletics-club' ),
					'dark' => __( 'Dark', 'athletics-club' ),
					'city' => __( 'City', 'athletics-club' ),
				),
				'template'    => array(),
			),
			'topbar' => array(
				'title'       => __( 'Top bar', 'athletics-club' ),
				'description' => __( 'A short notice above the header.', 'athletics-club' ),
				'icon'        => 'info-outline',
				'class'       => 'c-topbar',
				'tagName'     => 'div',
				'inner'       => true,
				'default'     => 'classic',
				'variants'    => array(
					'classic' => __( 'Classic', 'athletics-club' ),
					'light' => __( 'Light', 'athletics-club' ),
					'dark' => __( 'Dark', 'athletics-club' ),
					'city' => __( 'City', 'athletics-club' ),
				),
				'template'    => array(),
			),
			'values' => array(
				'title'       => __( 'Values', 'athletics-club' ),
				'description' => __( 'What the club offers, with the club motto.', 'athletics-club' ),
				'icon'        => 'heart',
				'class'       => 'b-values',
				'tagName'     => 'section',
				'inner'       => true,
				'default'     => 'classic',
				'variants'    => array(
					'classic' => __( 'Classic', 'athletics-club' ),
					'light' => __( 'Light', 'athletics-club' ),
					'dark' => __( 'Dark', 'athletics-club' ),
					'city' => __( 'City', 'athletics-club' ),
				),
				'template'    => array(),
			),
		);
	}

	/**
	 * The section and variant of a Group block's classes, e.g. 'c-block b-hero b-hero--dark' gives
	 * array( 'hero', 'dark' ), or null.
	 *
	 * @param string $class_name Classes of the block.
	 * @return array{0: string, 1: string}|null
	 */
	public static function find( string $class_name ): ?array {
		$classes = preg_split( '/\s+/', trim( $class_name ) ) ?: array();
		foreach ( self::all() as $slug => $section ) {
			foreach ( $classes as $class ) {
				if ( str_starts_with( $class, $section['class'] . '--' ) ) {
					return array( $slug, substr( $class, strlen( $section['class'] ) + 2 ) );
				}
			}
		}
		return null;
	}
}
