<?php
/**
 * Pattern categories of the theme.
 *
 * @package AthleticsClub
 */

declare( strict_types = 1 );

namespace AthleticsClub;

use AthleticsClub\Contracts\Registrable;

defined( 'ABSPATH' ) || exit;

final class Patterns implements Registrable {

	public function register(): void {
		add_action( 'init', array( $this, 'categories' ) );
	}

	public function categories(): void {
		register_block_pattern_category(
			'athletics-club-home',
			array(
				'label'       => __( 'Club homepages', 'athletics-club' ),
				'description' => __( 'Full homepages, one for each design of the theme.', 'athletics-club' ),
			)
		);
		register_block_pattern_category(
			'athletics-club-pages',
			array(
				'label'       => __( 'Club pages', 'athletics-club' ),
				'description' => __( 'Page sections: contact, sponsors, results tables.', 'athletics-club' ),
			)
		);
	}
}
