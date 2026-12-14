<?php
/**
 * Legacy post class.
 *
 * @package Microformats2
 */

namespace Microformats2\Legacy;

/**
 * Wraps the post title, content and excerpt in microformats2 elements.
 *
 * For classic themes only: in block themes the post title and content
 * blocks run the same filters, and the block filters already add the
 * classes to the elements the blocks render.
 */
class Post {

	/**
	 * Register the post filters.
	 */
	public function __construct() {
		\add_filter( 'the_title', array( $this, 'the_title' ), 99, 1 );
		// The priority ensures that only the content is wrapped, not anything added dynamically by another plugin.
		\add_filter( 'the_content', array( $this, 'the_post' ), -1, 1 );
		\add_filter( 'the_excerpt', array( $this, 'the_excerpt' ), -1, 1 );
	}

	/**
	 * Wraps the post title in p-name.
	 *
	 * @param string $title The post title.
	 * @return string The filtered title.
	 */
	public static function the_title( $title ) {
		// Feeds and the plugins that extend them escape titles, so markup would show up as text.
		if ( ! \is_admin() && ! \is_feed() && \in_the_loop() ) {
			return "<span class='p-name'>$title</span>";
		}

		return $title;
	}

	/**
	 * Wraps the post content in e-content.
	 *
	 * @param string $post The post content.
	 * @return string The filtered content.
	 */
	public static function the_post( $post ): string {
		if ( ! \is_admin() &&
			! ( \function_exists( 'is_micropub_post' ) && \is_micropub_post() ) ) {
			return "<div class='e-content'>\n$post\n</div>";
		}

		return "\n" . $post . "\n";
	}

	/**
	 * Wraps the excerpt in e-content and p-summary.
	 *
	 * @param string $post The post excerpt.
	 * @return string The filtered excerpt.
	 */
	public static function the_excerpt( $post ) {
		if ( ! \is_admin() ) {
			return "<div class='e-content p-summary'>$post</div>";
		}

		return $post;
	}
}
