<?php
/**
 * Theme supports, translations and editor styles.
 *
 * @package AthleticsClub
 */

declare( strict_types = 1 );

namespace AthleticsClub;

use AthleticsClub\Contracts\Registrable;

defined( 'ABSPATH' ) || exit;

final class Setup implements Registrable {

	public function register(): void {
		add_action( 'after_setup_theme', array( $this, 'supports' ) );
		add_action( 'init', array( $this, 'translations' ) );
	}

	/**
	 * Editor styles: the same compiled CSS as the front end, so blocks look alike in both.
	 */
	public function supports(): void {
		add_theme_support( 'editor-styles' );
		add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
		add_editor_style( Assets::EDITOR_CSS );
	}

	public function translations(): void {
		load_theme_textdomain( Theme::TEXT_DOMAIN, get_template_directory() . '/languages' );
	}
}
