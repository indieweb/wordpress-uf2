<?php
/**
 * Blocks class.
 *
 * @package Microformats2
 */

namespace Microformats2;

/**
 * Sets up the microformats2 markup for block themes.
 *
 * Adds the classes to the elements the core blocks render, so no wrapper
 * elements are added.
 */
class Blocks {

	/**
	 * Register the block filters.
	 *
	 * @param bool $author Whether to mark up the post author.
	 */
	public static function init( bool $author ): void {
		new Blocks\Post();

		if ( $author ) {
			new Blocks\Author();
		}

		// The comment template block calls comment_class() for the h-cite.
		new Comment();
		new Blocks\Comment();
	}
}
