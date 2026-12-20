<?php
/**
 * Front-end CSS and JS, built from resources/ into public/ (see bin/build).
 *
 * @package AthleticsClub
 */

declare( strict_types = 1 );

namespace AthleticsClub;

use AthleticsClub\Contracts\Registrable;

defined( 'ABSPATH' ) || exit;

final class Assets implements Registrable {

	public const APP_CSS    = 'public/css/app.css';
	public const EDITOR_CSS = 'public/css/editor.css';
	public const APP_JS     = 'public/js/app.js';

	private const HANDLE = 'athletics-club';

	public function register(): void {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
	}

	public function enqueue(): void {
		wp_enqueue_style( self::HANDLE, get_theme_file_uri( self::APP_CSS ), array(), $this->version( self::APP_CSS ) );

		wp_enqueue_script_module( self::HANDLE, get_theme_file_uri( self::APP_JS ), array(), $this->version( self::APP_JS ) );
	}

	/**
	 * File modification time, so a new build is never served from the browser cache.
	 *
	 * @param string $file Path inside the theme.
	 */
	private function version( string $file ): string {
		$path = get_theme_file_path( $file );
		return file_exists( $path ) ? (string) filemtime( $path ) : Theme::version();
	}
}
