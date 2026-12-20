<?php
/**
 * A part of the theme that hooks itself into WordPress.
 *
 * @package AthleticsClub
 */

declare( strict_types = 1 );

namespace AthleticsClub\Contracts;

defined( 'ABSPATH' ) || exit;

interface Registrable {

	/**
	 * Adds the actions and filters of this part.
	 */
	public function register(): void;
}
