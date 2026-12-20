<?php
/**
 * The designs' own content for each block: when a block of the theme is inserted on its own, the
 * editor fills it with what the design shows (hero text and photo, news cards, ...), and a block
 * placed outside a design part still gets its design's wrapper (fonts, sizes, colours).
 *
 * @package AthleticsClub
 */

declare( strict_types = 1 );

namespace AthleticsClub;

use AthleticsClub\Contracts\Registrable;

defined( 'ABSPATH' ) || exit;

final class DesignContent implements Registrable {

	/** Marks the end of a wrapper added on the website, so a design part can take it away again. */
	private const SOLO_END = '</div><!-- /c-design-solo -->';

	public function __construct( private Designs $designs ) {}

	public function register(): void {
		add_action( 'enqueue_block_editor_assets', array( $this, 'editor_data' ), 6 );
		add_filter( 'render_block', array( $this, 'wrap' ), 10, 2 );
	}

	/**
	 * Gives the editor script the content of each block in each design, and the design in use.
	 */
	public function editor_data(): void {
		wp_add_inline_script(
			Sections::EDITOR_HANDLE,
			sprintf(
				'window.athleticsClubDesign = %s; window.athleticsClubDesigns = %s;',
				wp_json_encode( $this->designs->current() ),
				wp_json_encode( $this->content() )
			),
			'before'
		);
	}

	/**
	 * Section markup by section slug and design, from the design's home, header and footer patterns.
	 *
	 * @return array<string, array<string, string>>
	 */
	public function content(): array {
		$out = array();
		foreach ( array_keys( $this->designs->all() ) as $design ) {
			foreach ( Designs::PARTS as $part ) {
				$file = get_theme_file_path( "patterns/{$part}-{$design}.php" );
				if ( ! is_readable( $file ) ) {
					continue;
				}
				ob_start();
				include $file;
				$this->collect( parse_blocks( (string) ob_get_clean() ), $design, $out );
			}
		}
		return $out;
	}

	/**
	 * @param array<int, array<string, mixed>>     $blocks Parsed blocks.
	 * @param string                               $design Design slug.
	 * @param array<string, array<string, string>> $out    Collected markup.
	 */
	private function collect( array $blocks, string $design, array &$out ): void {
		foreach ( $blocks as $block ) {
			$found = 'core/group' === ( $block['blockName'] ?? '' ) ? Sections::find( (string) ( $block['attrs']['className'] ?? '' ) ) : null;
			if ( $found && ! empty( $block['innerBlocks'] ) ) {
				$out[ $found[0] ][ $design ] ??= serialize_block( $block );
				continue;
			}
			$this->collect( (array) ( $block['innerBlocks'] ?? array() ), $design, $out );
		}
	}

	/**
	 * On the website: a design block outside a design part gets the design's wrapper; a design
	 * part (core/group .c-design) takes such wrappers off its own blocks again.
	 *
	 * @param string               $html  Rendered block.
	 * @param array<string, mixed> $block Parsed block.
	 */
	public function wrap( string $html, array $block ): string {
		if ( 'core/group' !== ( $block['blockName'] ?? '' ) || '' === trim( $html ) ) {
			return $html;
		}
		$class = (string) ( $block['attrs']['className'] ?? '' );
		if ( preg_match( '/(^|\s)c-design(\s|$)/', $class ) ) {
			return (string) preg_replace( '#<div class="c-design c-design--[a-z]+ c-design--solo">(.*?)' . preg_quote( self::SOLO_END, '#' ) . '#s', '$1', $html );
		}
		$found = Sections::find( $class );
		// The drop-down menu sits inside the header and takes the header's wrapper.
		if ( ! $found || 'submenu' === $found[0] || ! isset( $this->designs->all()[ $found[1] ] ) ) {
			return $html;
		}
		return sprintf( '<div class="c-design c-design--%s c-design--solo">%s%s', esc_attr( $found[1] ), $html, self::SOLO_END );
	}
}
