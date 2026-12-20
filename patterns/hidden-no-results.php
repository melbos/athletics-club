<?php
/**
 * Title: No posts
 * Slug: athletics-club/hidden-no-results
 * Inserter: no
 * Description: The message shown when a list of posts is empty.
 *
 * @package AthleticsClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:paragraph {"className":"b-post-list__empty"} -->
<p class="b-post-list__empty"><?php esc_html_e( 'No posts yet.', 'athletics-club' ); ?></p>
<!-- /wp:paragraph -->
