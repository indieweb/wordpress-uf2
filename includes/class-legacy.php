<?php
/**
 * Legacy class.
 *
 * @package Microformats2
 */

namespace Microformats2;

/**
 * Sets up the microformats2 markup for classic themes.
 *
 * Classic themes print the title, content and comments with template tags,
 * so the markup is added with wrapper elements in their filters.
 */
class Legacy {

	/**
	 * Register the legacy filters.
	 *
	 * @param bool $author Whether to mark up the post author.
	 */
	public static function init( bool $author ): void {
		new Legacy\Post();

		if ( $author ) {
			new Legacy\Author();
		}

		new Legacy\Comment();

		if ( \function_exists( 'genesis_html5' ) && \genesis_html5() ) {
			Integrations\Genesis::init();
		}
	}
}
