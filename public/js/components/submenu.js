/**
 * Drop-down menus (c-submenu). Without JavaScript they open on hover and keyboard focus (CSS);
 * this adds the toggle button for touch and click, aria-expanded, Escape and closing on a click
 * outside. State: is-open.
 *
 * @param {ParentNode} root Where to look.
 */
export default function submenu( root ) {
	const menus = [ ...root.querySelectorAll( '.js-submenu' ) ];

	const set = ( menu, open ) => {
		menu.classList.toggle( 'is-open', open );
		menu.querySelector( '.js-submenu-toggle' )?.setAttribute( 'aria-expanded', String( open ) );
	};

	menus.forEach( ( menu ) => {
		const toggle = menu.querySelector( '.js-submenu-toggle' );
		const list = menu.querySelector( '.c-submenu__list' );
		if ( ! toggle || ! list ) {
			return;
		}
		list.id ||= `c-submenu-${ menus.indexOf( menu ) + 1 }`;
		toggle.setAttribute( 'aria-controls', list.id );
		toggle.addEventListener( 'click', () => {
			const open = ! menu.classList.contains( 'is-open' );
			menus.forEach( ( other ) => other !== menu && set( other, false ) );
			set( menu, open );
		} );
		menu.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'Escape' && menu.classList.contains( 'is-open' ) ) {
				set( menu, false );
				toggle.focus();
			}
		} );
		menu.addEventListener( 'focusout', ( event ) => {
			if ( ! menu.contains( event.relatedTarget ) ) {
				set( menu, false );
			}
		} );
	} );

	document.addEventListener( 'click', ( event ) => {
		menus.forEach( ( menu ) => ! menu.contains( event.target ) && set( menu, false ) );
	} );
}
