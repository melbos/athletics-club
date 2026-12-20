/**
 * Editor side of the theme's sections (app/Sections.php). A section is a core Group block with
 * BEM classes; the theme registers no block types:
 *
 *   <section class="wp-block-group c-block b-hero b-hero--light"> core blocks </section>
 *
 * - Each section is a variation of the Group block in the inserter. A new one is filled with the
 *   content of the design in use (or the first design that has the section).
 * - A selected section gets a Variant panel: its look, and "Load design content".
 * - A section outside a design part shows in its design's wrapper (c-design c-design--<design>).
 *
 * Plain script, no build step: it uses the wp globals.
 */
( function ( wp, sections, designContent, currentDesign ) {
	const { registerBlockVariation, parse } = wp.blocks;
	const { InspectorControls, store: blockEditorStore } = wp.blockEditor;
	const { PanelBody, SelectControl, Button } = wp.components;
	const { createHigherOrderComponent } = wp.compose;
	const { createElement: el, Fragment } = wp.element;
	const { addFilter } = wp.hooks;
	const { useSelect, useDispatch } = wp.data;
	const { __ } = wp.i18n;
	const DESIGNS = [ 'classic', 'light', 'dark', 'city' ];

	/**
	 * Classes of a section in a variant: c-block for page sections (b-), the section, its variant.
	 *
	 * @param {Object} section Section settings.
	 * @param {string} variant Variant slug.
	 * @return {string} Class names.
	 */
	const classes = ( section, variant ) =>
		[ section.class.startsWith( 'b-' ) ? 'c-block' : '', section.class, `${ section.class }--${ variant }` ]
			.filter( Boolean )
			.join( ' ' );

	/**
	 * The section and variant a Group block's classes name, or null.
	 *
	 * @param {string} className Classes of the block.
	 * @return {{slug: string, section: Object, variant: string}|null} Found section.
	 */
	const find = ( className ) => {
		const list = ( className || '' ).split( /\s+/ );
		for ( const [ slug, section ] of Object.entries( sections ) ) {
			const own = list.find( ( c ) => c.startsWith( `${ section.class }--` ) );
			if ( own ) {
				return { slug, section, variant: own.slice( section.class.length + 2 ) };
			}
		}
		return null;
	};

	/**
	 * Inner blocks of a section as a design shows it, parsed from the design's patterns, or null.
	 *
	 * @param {string} slug   Section slug.
	 * @param {string} design Design slug.
	 * @return {Array|null} Blocks.
	 */
	const designBlocks = ( slug, design ) => {
		const markup = designContent?.[ slug ]?.[ design ];
		return markup ? parse( markup )[ 0 ]?.innerBlocks || null : null;
	};

	/** A parsed block as a template entry: [ name, attributes, inner blocks ]. */
	const toTemplate = ( block ) => [ block.name, block.attributes, block.innerBlocks.map( toTemplate ) ];

	/** Replaces the section's own variant class, keeps any other class. */
	const withVariant = ( className, section, variant ) =>
		[
			...( className || '' )
				.split( /\s+/ )
				.filter( ( c ) => c && c !== 'c-block' && c !== section.class && ! c.startsWith( `${ section.class }--` ) ),
		]
			.concat( classes( section, variant ).split( ' ' ) )
			.join( ' ' )
			.trim();

	// ---- inserter: one Group variation per section ---------------------------------------------
	// The design content is parsed into blocks, so this waits until the core blocks are registered.
	const registerVariations = () =>
		Object.entries( sections || {} ).forEach( ( [ slug, section ] ) => {
			const content = designContent?.[ slug ] || {};
			const design = content[ currentDesign ] ? currentDesign : Object.keys( content )[ 0 ];
			const variant = design && section.variants[ design ] ? design : section.default;
			const inner = design ? designBlocks( slug, design ) : null;
			registerBlockVariation( 'core/group', {
				name: `athletics-club-${ slug }`,
				title: section.title,
				description: section.description,
				icon: section.icon,
				category: 'design',
				keywords: [ 'athletics club', slug ],
				scope: [ 'inserter', 'transform' ],
				attributes: {
					tagName: section.tagName,
					className: classes( section, variant ),
					metadata: { name: section.title },
					layout: { type: 'default' },
				},
				innerBlocks: inner ? inner.map( toTemplate ) : section.template,
				isActive: ( attributes ) => find( attributes.className )?.slug === slug,
			} );
		} );
	const unsubscribe = wp.data.subscribe( () => {
		if ( wp.blocks.getBlockType( 'core/paragraph' ) && wp.blocks.getBlockType( 'core/group' ) ) {
			unsubscribe();
			registerVariations();
		}
	}, wp.blocks.store );

	// ---- sidebar: the Variant panel --------------------------------------------------------------
	const VariantPanel = ( { found, attributes, setAttributes, clientId } ) => {
		const { slug, section, variant } = found;
		const content = designContent?.[ slug ];
		const { replaceInnerBlocks } = useDispatch( blockEditorStore );
		// A section drawn in some designs only offers those designs.
		const options = Object.entries( section.variants )
			.filter( ( [ value ] ) => ! content || ! DESIGNS.includes( value ) || content[ value ] )
			.map( ( [ value, label ] ) => ( { value, label } ) );
		return el(
			InspectorControls,
			null,
			el(
				PanelBody,
				{ title: __( 'Variant', 'athletics-club' ) },
				options.length > 1 &&
					el( SelectControl, {
						label: __( 'Block style', 'athletics-club' ),
						value: variant,
						options,
						onChange: ( value ) => setAttributes( { className: withVariant( attributes.className, section, value ) } ),
						__nextHasNoMarginBottom: true,
						__next40pxDefaultSize: true,
					} ),
				content?.[ variant ] &&
					el(
						'p',
						{ style: { marginTop: '16px' } },
						el(
							Button,
							{
								variant: 'secondary',
								onClick: () => replaceInnerBlocks( clientId, designBlocks( slug, variant ) || [], false ),
							},
							__( 'Load design content', 'athletics-club' )
						),
						el(
							'span',
							{ className: 'components-base-control__help', style: { display: 'block', marginTop: '8px' } },
							__( 'Replaces the block content with the text and images of the chosen design.', 'athletics-club' )
						)
					)
			)
		);
	};

	addFilter(
		'editor.BlockEdit',
		'athletics-club/sections',
		createHigherOrderComponent(
			( BlockEdit ) => ( props ) => {
				const found = props.name === 'core/group' ? find( props.attributes.className ) : null;
				if ( ! found || ! props.isSelected ) {
					return el( BlockEdit, props );
				}
				return el( Fragment, null, el( BlockEdit, props ), el( VariantPanel, { found, ...props } ) );
			},
			'withSectionVariant'
		)
	);

	// ---- canvas: a section on its own shows in its design's wrapper -------------------------------
	addFilter(
		'editor.BlockListBlock',
		'athletics-club/sections-solo',
		createHigherOrderComponent(
			( BlockListBlock ) => ( props ) => {
				const found = props.name === 'core/group' ? find( props.attributes.className ) : null;
				const inDesign = useSelect(
					( select ) => {
						if ( ! found ) {
							return true;
						}
						const store = select( blockEditorStore );
						return store
							.getBlockParents( props.clientId )
							.some( ( id ) => /(^|\s)c-design(\s|$)/.test( store.getBlockAttributes( id )?.className || '' ) );
					},
					[ found, props.clientId ]
				);
				if ( ! found || inDesign || ! DESIGNS.includes( found.variant ) || found.slug === 'submenu' ) {
					return el( BlockListBlock, props );
				}
				return el( BlockListBlock, {
					...props,
					className: [ props.className, `c-design c-design--${ found.variant }` ].filter( Boolean ).join( ' ' ),
				} );
			},
			'withSectionDesign'
		)
	);
} )( window.wp, window.athleticsClubSections || {}, window.athleticsClubDesigns || {}, window.athleticsClubDesign || 'classic' );
