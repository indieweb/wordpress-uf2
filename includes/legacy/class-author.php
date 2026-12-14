<?php
/**
 * Legacy author class.
 *
 * @package Microformats2
 */

namespace Microformats2\Legacy;

/**
 * Wraps the author name in p-author h-card.
 *
 * For classic themes only: the author blocks in block themes do not run
 * the_author, the block filters add the classes there.
 */
class Author {

	/**
	 * Register the author filter.
	 */
	public function __construct() {
		\add_filter( 'the_author', array( $this, 'the_author' ), 99, 1 );
	}

	/**
	 * Wraps the author name in p-author h-card.
	 *
	 * @param string $author The author's display name.
	 * @return string The filtered author.
	 */
	public static function the_author( $author ) {
		// Feeds treat the author name as plain text, so markup would show up as text.
		if ( ! \is_admin() && ! \is_feed() ) {
			return "<span class='p-author h-card'>$author</span>";
		}

		return $author;
	}
}
