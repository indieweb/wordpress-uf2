<?php
/**
 * Comment class.
 *
 * @package Microformats2
 */

namespace Microformats2;

/**
 * Adds h-cite classes to comments.
 *
 * The comment template block calls comment_class(), so this filter works
 * for classic and block themes alike.
 */
class Comment {

	/**
	 * Register the comment filters.
	 */
	public function __construct() {
		\add_filter( 'comment_class', array( $this, 'comment_classes' ) );
	}

	/**
	 * Adds u-comment and h-cite to the comment classes.
	 *
	 * @param string[] $classes Comment classes.
	 * @return string[] The filtered classes.
	 */
	public static function comment_classes( array $classes ): array {
		$classes[] = 'u-comment';
		$classes[] = 'h-cite';

		return \array_unique( $classes );
	}
}
