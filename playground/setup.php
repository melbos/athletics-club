<?php
/**
 * Sample content for the WordPress Playground demo (blueprint.json). Not part of the theme:
 * dev.sh zip leaves this folder out of the package for WordPress.org.
 *
 * Every page gets made-up content in core blocks, so each page of the theme shows how it looks.
 * Names are placeholders ("Name Surname"), never real people.
 *
 * @package AthleticsClub
 */

require_once '/wordpress/wp-load.php';

$para  = static fn( string $t ): string => "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->\n\n";
$head  = static fn( string $t ): string => "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$t</h2>\n<!-- /wp:heading -->\n\n";
$list  = static function ( array $items ): string {
	$li = '';
	foreach ( $items as $item ) {
		$li .= "<!-- wp:list-item -->\n<li>$item</li>\n<!-- /wp:list-item -->\n";
	}
	return "<!-- wp:list -->\n<ul class=\"wp-block-list\">$li</ul>\n<!-- /wp:list -->\n\n";
};
$table = static function ( array $head, array $rows ): string {
	$th = '<tr><th>' . implode( '</th><th>', $head ) . '</th></tr>';
	$tb = '';
	foreach ( $rows as $row ) {
		$tb .= '<tr><td>' . implode( '</td><td>', $row ) . '</td></tr>';
	}
	return "<!-- wp:table {\"className\":\"is-style-stripes\"} -->\n<figure class=\"wp-block-table is-style-stripes\"><table><thead>$th</thead><tbody>$tb</tbody></table></figure>\n<!-- /wp:table -->\n\n";
};
$button = static fn( string $label, string $url ): string => "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\"><!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\" href=\"$url\">$label</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->\n\n";
$people = static function ( array $people ): string {
	$cols = '';
	foreach ( $people as [ $name, $role, $text ] ) {
		$cols .= "<!-- wp:column -->\n<div class=\"wp-block-column\"><!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">$name</h3>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p><strong>$role</strong><br>$text</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:column -->\n\n";
	}
	return "<!-- wp:columns -->\n<div class=\"wp-block-columns\">$cols</div>\n<!-- /wp:columns -->\n\n";
};

$y     = (int) gmdate( 'Y' );
$pages = array(
	'about'      => array(
		'About',
		0,
		$para( 'We are a recreational running club, founded in 2011 by a few friends who ran the same harbour path every morning. Today we are more than a hundred members, from beginners to marathon runners.' )
		. $head( 'What we believe in' )
		. $list( array( 'Everyone runs at their own pace, and nobody is left behind.', 'Training is free for members; races are a celebration, not a test.', 'We look after our town: every race we organise ends with a clean-up.' ) )
		. $para( 'Read about our <a href="/about/history/">history</a>, meet the <a href="/about/coaches/">coaches</a> or see the <a href="/about/records/">club records</a>.' ),
	),
	'history'    => array(
		'History',
		'about',
		$para( 'From a handful of friends to a club with its own race.' )
		. $table( array( 'Year', 'What happened' ), array( array( '2011', 'The club is founded by twelve runners.' ), array( '2014', 'First club members finish a marathon.' ), array( '2017', 'The first Harbour 10K night race, with 300 runners.' ), array( '2021', 'A beginners\' group starts every spring and autumn.' ), array( (string) ( $y - 1 ), 'More than a hundred members for the first time.' ) ) ),
	),
	'coaches'    => array(
		'Coaches',
		'about',
		$para( 'Our coaches are club members with a coaching licence. They plan the training and answer your questions.' )
		. $people( array( array( 'Name Surname', 'Head coach', 'Marathon and half marathon. Plans the weekly training.' ), array( 'Name Surname', 'Beginners\' coach', 'Leads the beginners\' group from the first kilometre.' ), array( 'Name Surname', 'Trail coach', 'Hills, trails and the long Sunday runs.' ) ) ),
	),
	'records'    => array(
		'Club records',
		'about',
		$para( 'The fastest times run by club members in official races.' )
		. $table( array( 'Distance', 'Women', 'Men' ), array( array( '5 km', '18:42 · Name Surname', '16:05 · Name Surname' ), array( '10 km', '38:51 · Name Surname', '33:40 · Name Surname' ), array( 'Half marathon', '1:24:10 · Name Surname', '1:13:55 · Name Surname' ), array( 'Marathon', '3:02:37 · Name Surname', '2:38:12 · Name Surname' ) ) ),
	),
	'sponsors'   => array(
		'Sponsors',
		'about',
		$para( 'Our races and training are free for members thanks to local businesses who believe in sport for everyone.' )
		. $list( array( '<strong>Main sponsor:</strong> Company Name', '<strong>Race partner:</strong> Company Name', '<strong>Friends of the club:</strong> Company Name, Company Name, Company Name' ) )
		. $para( 'Would you like to support the club? <a href="/contact/">Write to us</a>.' ),
	),
	'training'   => array(
		'How we run',
		0,
		$para( 'Three group runs a week, at an easy pace where you can still talk. New runners are welcome at every training; just come ten minutes early.' )
		. $table( array( 'Day', 'Time', 'Meeting point', 'Run' ), array( array( 'Tuesday', '18:30', 'Harbour promenade', 'Intervals, 6–8 km' ), array( 'Thursday', '18:30', 'City park, main gate', 'Easy run, 8 km' ), array( 'Sunday', '8:00', 'Lighthouse car park', 'Long run, 12–25 km' ) ) )
		. $head( 'Beginners' )
		. $para( 'Twice a year, in spring and in autumn, a ten-week beginners\' group goes from walking to running 5 km without stopping.' ),
	),
	'races'      => array(
		'Races',
		0,
		$para( 'The races we organise, and those where you will find us at the start.' )
		. $table( array( 'Date', 'Race', 'Distance' ), array( array( "14 March $y", 'Lakeside half marathon', '21.1 km' ), array( "9 May $y", 'Spring trail race', '15 km' ), array( "18 July $y", 'Harbour 10K night race (ours)', '10 km' ), array( "11 October $y", 'City Marathon', '42.2 km, 10 km' ) ) )
		. $button( 'Enter the Harbour 10K', '/contact/' ),
	),
	'results'    => array(
		'Results',
		0,
		$para( 'Club members at the latest races.' )
		. $head( 'City Marathon' )
		. $table( array( 'Place', 'Runner', 'Time' ), array( array( '38', 'Name Surname', '2:58:41' ), array( '112', 'Name Surname', '3:21:07' ), array( '240', 'Name Surname', '3:44:30' ) ) )
		. $head( 'Harbour 10K night race' )
		. $table( array( 'Place', 'Runner', 'Time' ), array( array( '3', 'Name Surname', '35:12' ), array( '17', 'Name Surname', '41:58' ), array( '25', 'Name Surname', '44:03' ) ) ),
	),
	'contact'    => array(
		'Contact',
		0,
		$para( '<strong>Athletics Club</strong><br>Street and number<br>Postcode and town' )
		. $para( 'Email: <a href="mailto:hello@example.com">hello@example.com</a><br>Training: see <a href="/training/">How we run</a>' )
		. $para( 'The easiest way to meet us is at a training: come ten minutes early and ask for a coach.' ),
	),
	'membership' => array(
		'Membership',
		0,
		$para( 'Membership covers all trainings, the club shirt and lower entry fees at our races.' )
		. $table( array( 'Membership', 'Per year' ), array( array( 'Adults', '60 €' ), array( 'Students and pensioners', '30 €' ), array( 'Families', '100 €' ) ) )
		. $head( 'How to join' )
		. $list( array( 'Come to two trainings and see if you like it.', 'Fill in the membership form.', 'Pay the membership fee and get your club shirt.' ) )
		. $button( 'Join the club', '/contact/' ),
	),
);

$ids = array();
foreach ( $pages as $slug => [ $title, $parent, $content ] ) {
	$ids[ $slug ] = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_parent'  => $parent ? $ids[ $parent ] : 0,
			'post_content' => $content,
		)
	);
}

$home = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Home', 'post_name' => 'home' ) );
$news = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'News', 'post_name' => 'news' ) );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
update_option( 'page_for_posts', $news );

$posts = array(
	'City Marathon: our first finishers' => 'Twenty-two club members finished the City Marathon, eight of them for the first time. The fastest was under three hours.',
	'Lakeside half marathon'             => 'A windy morning at the lake, and new personal bests for nine members.',
	'Harbour 10K night race'             => 'More than 400 runners at our own night race along the harbour. Thank you to all the volunteers.',
	'Annual general meeting'             => 'The annual general meeting is in the clubhouse on the first Friday of February. Every member is welcome.',
);
$i = 0;
foreach ( $posts as $title => $text ) {
	wp_insert_post(
		array(
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_date'    => gmdate( 'Y-m-d H:i:s', time() - $i++ * DAY_IN_SECONDS * 9 ),
			'post_content' => $para( $text ),
		)
	);
}

// The theme links to /coaches/ and /sponsors/; in the demo they are sub-pages of About.
wp_mkdir_p( WP_CONTENT_DIR . '/mu-plugins' );
file_put_contents(
	WP_CONTENT_DIR . '/mu-plugins/athletics-club-demo.php',
	"<?php\nadd_action( 'template_redirect', static function () {\n\tif ( is_404() && preg_match( '#^/(coaches|sponsors|history|records)/?$#', (string) parse_url( \$_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), \$m ) ) {\n\t\twp_safe_redirect( home_url( '/about/' . \$m[1] . '/' ), 301 );\n\t\texit;\n\t}\n} );\n"
);

update_option( 'permalink_structure', '/%postname%/' );
flush_rewrite_rules();
