/**
 * Front-end scripts. Each component has its own module in components/ and finds its elements by a
 * js- class (js- classes are hooks for scripts only and are never styled). State goes in is- classes.
 */
import activeLinks from './components/active-links.js';
import submenu from './components/submenu.js';
import menuToggle from './components/menu-toggle.js';

const components = [ activeLinks, submenu, menuToggle ];

const ready = ( fn ) =>
	document.readyState === 'loading' ? document.addEventListener( 'DOMContentLoaded', fn ) : fn();

ready( () => components.forEach( ( init ) => init( document ) ) );
