<?php
/**
 * The theme: creates its parts and registers them with WordPress.
 *
 * The theme is presentation only. Club data such as members, fees and sign-up forms belongs
 * in a plugin, so it stays when the theme changes.
 *
 * @package AthleticsClub
 */

declare( strict_types = 1 );

namespace AthleticsClub;

use AthleticsClub\Contracts\Registrable;

defined( 'ABSPATH' ) || exit;

final class Theme {

	public const TEXT_DOMAIN = 'athletics-club';

	private static ?Theme $instance = null;

	/**
	 * Parts of the theme, in the order they are registered.
	 *
	 * @var Registrable[]
	 */
	private array $services;

	private function __construct() {
		$this->services = array(
			new Setup(),
			new Assets(),
			$designs = new Designs(),
			new Sections(),
			new DesignContent( $designs ),
			new Patterns(),
		);
	}

	public static function instance(): Theme {
		return self::$instance ??= new self();
	}

	/**
	 * Hooks every part into WordPress. Called once, from functions.php.
	 */
	public function boot(): void {
		foreach ( $this->services as $service ) {
			$service->register();
		}
	}

	/**
	 * Version from style.css, for cache busting.
	 */
	public static function version(): string {
		return (string) wp_get_theme( get_template() )->get( 'Version' );
	}
}
