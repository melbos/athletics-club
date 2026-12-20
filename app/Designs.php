<?php
/**
 * The four designs of the theme. The style chosen in Appearance > Editor > Styles decides which
 * one the site uses: each style variation sets settings.custom.design.
 *
 * @package AthleticsClub
 */

declare( strict_types = 1 );

namespace AthleticsClub;

use AthleticsClub\Contracts\Registrable;

defined( 'ABSPATH' ) || exit;

final class Designs implements Registrable {

	public const DEFAULT = 'classic';

	/**
	 * Parts of a design that the templates load by a fixed name (athletics-club/home, ...).
	 */
	public const PARTS = array( 'home', 'header', 'footer' );

	public function register(): void {
		add_action( 'init', array( $this, 'register_patterns' ), 20 );
		add_filter( 'body_class', array( $this, 'body_class' ) );
		add_filter( 'render_block_core/image', array( self::class, 'site_logo' ) );
	}

	/**
	 * Design slug => name.
	 *
	 * @return array<string, string>
	 */
	public function all(): array {
		return array(
			'classic' => __( 'Classic', 'athletics-club' ),
			'light'   => __( 'Light', 'athletics-club' ),
			'dark'    => __( 'Dark', 'athletics-club' ),
			'city'    => __( 'City', 'athletics-club' ),
		);
	}

	/**
	 * Slug of the design in use.
	 */
	public function current(): string {
		$design = wp_get_global_settings( array( 'custom', 'design' ) );
		return is_string( $design ) && isset( $this->all()[ $design ] ) ? $design : self::DEFAULT;
	}

	/**
	 * Registers the homepage, header and footer of the design in use under fixed names, so one
	 * set of templates serves every design.
	 */
	public function register_patterns(): void {
		$design = $this->current();
		$titles = array(
			'home'   => __( 'Homepage of the chosen design', 'athletics-club' ),
			'header' => __( 'Header of the chosen design', 'athletics-club' ),
			'footer' => __( 'Footer of the chosen design', 'athletics-club' ),
		);
		foreach ( self::PARTS as $part ) {
			$file = get_theme_file_path( "patterns/{$part}-{$design}.php" );
			if ( ! file_exists( $file ) ) {
				continue;
			}
			register_block_pattern(
				"athletics-club/{$part}",
				array(
					'title'    => $titles[ $part ],
					'inserter' => false,
					'filePath' => $file,
				)
			);
		}
	}

	/**
	 * The site's own logo in place of the theme's sample logo, once one is set (Site Logo block or
	 * Customizer). The sample logo is black on white and the designs invert or blend it; a real
	 * logo is shown as it is (is-site-logo).
	 *
	 * @param string $html Rendered image block.
	 */
	public static function site_logo( string $html ): string {
		if ( ! str_contains( $html, 'assets/images/logo.' ) ) {
			return $html;
		}
		$id  = (int) get_theme_mod( 'custom_logo' ) ?: (int) get_option( 'site_logo' );
		$src = $id ? wp_get_attachment_image_url( $id, 'full' ) : false;
		if ( ! $src ) {
			return $html;
		}
		$tags = new \WP_HTML_Tag_Processor( $html );
		while ( $tags->next_tag( 'img' ) ) {
			if ( str_contains( (string) $tags->get_attribute( 'src' ), 'assets/images/logo.' ) ) {
				$tags->set_attribute( 'src', $src );
				$tags->set_attribute( 'alt', get_bloginfo( 'name' ) );
				$tags->add_class( 'is-site-logo' );
			}
		}
		return $tags->get_updated_html();
	}

	/**
	 * Adds the design in use as a body class (design-light, ...).
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	public function body_class( array $classes ): array {
		$classes[] = 'design-' . $this->current();
		return $classes;
	}
}
