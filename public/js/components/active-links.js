/**
 * Marks the menu link of the page being viewed: is-active and aria-current="page".
 * Works on every c-nav (header menus of all designs).
 *
 * @param {ParentNode} root Where to look.
 */
export default function activeLinks( root ) {
	const here = normalise( window.location.href );
	root.querySelectorAll( '.c-nav a[href]' ).forEach( ( link ) => {
		const target = normalise( link.href );
		const isHome = target === normalise( window.location.origin + '/' );
		if ( target === here || ( ! isHome && here.startsWith( target ) ) ) {
			link.classList.add( 'is-active' );
			link.setAttribute( 'aria-current', 'page' );
		}
	} );
}

function normalise( url ) {
	const u = new URL( url, window.location.href );
	return u.origin + u.pathname.replace( /\/?$/, '/' );
}
