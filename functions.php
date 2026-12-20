<?php
/**
 * Athletics Club: bootstraps the theme. The code lives in app/ (namespace AthleticsClub, PSR-4).
 *
 * @package AthleticsClub
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

if ( is_readable( __DIR__ . '/vendor/autoload.php' ) ) {
	require_once __DIR__ . '/vendor/autoload.php';
} else {
	require_once __DIR__ . '/app/Autoloader.php';
	\AthleticsClub\Autoloader::register( __DIR__ . '/app' );
}

\AthleticsClub\Theme::instance()->boot();
