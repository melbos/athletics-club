/**
 * Header menu on phones (c-menu-toggle): the button opens and closes the menu it controls
 * (aria-controls). Escape closes it and returns focus to the button.
 *
 * @param {Document|Element} root Where to look for menu buttons.
 */
export default function menuToggle( root ) {
	root.querySelectorAll( '.js-menu-toggle' ).forEach( ( button ) => {
		const header = button.closest( '.c-header' ) || button.parentElement;
		const set = ( open ) => {
			button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			header.classList.toggle( 'is-menu-open', open );
		};
		button.addEventListener( 'click', () => set( button.getAttribute( 'aria-expanded' ) !== 'true' ) );
		header.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'Escape' && button.getAttribute( 'aria-expanded' ) === 'true' ) {
				set( false );
				button.focus();
			}
		} );
	} );
}
