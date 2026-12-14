<?php
/**
 * Post class.
 *
 * @package Microformats2
 */

namespace Microformats2;

/**
 * Adds microformats2 support to your posts.
 */
class Post {

	/**
	 * Register the post filters.
	 */
	public function __construct() {
		\add_filter( 'post_class', array( $this, 'post_classes' ) );
		\add_filter( 'body_class', array( $this, 'body_classes' ) );
		\add_filter( 'the_title', array( $this, 'the_title' ), 99, 1 );
		// The priority ensures that only the content is wrapped, not anything added dynamically by another plugin.
		\add_filter( 'the_content', array( $this, 'the_post' ), -1, 1 );
		\add_filter( 'the_excerpt', array( $this, 'the_excerpt' ), -1, 1 );

		\add_filter( 'date_i18n', array( $this, 'fix_c_time_format' ), 10, 3 );
	}

	/**
	 * Render the "c" date format as W3C, with the site's timezone offset.
	 *
	 * @param string $date      Formatted date.
	 * @param string $format    Format to display the date.
	 * @param int    $timestamp Unix timestamp.
	 * @return string The formatted date.
	 */
	public function fix_c_time_format( $date, $format, $timestamp ) {
		if ( 'c' === $format ) {
			$date = \date_i18n( DATE_W3C, $timestamp );
		}

		return $date;
	}

	/**
	 * Adds h-entry classes to the post classes.
	 *
	 * @param string[] $classes Post classes.
	 * @return string[] The filtered classes.
	 */
	public static function post_classes( array $classes ): array {
		$classes = \array_diff( $classes, array( 'hentry' ) );

		if ( ! \is_singular() ) {
			// Adds a class for microformats v2.
			$classes[] = 'h-entry';
			// Add hentry to the same tag as h-entry.
			$classes[] = 'hentry';
		}

		return \array_unique( $classes );
	}

	/**
	 * Adds h-feed or h-entry classes to the body classes.
	 *
	 * @param string[] $classes Body classes.
	 * @return string[] The filtered classes.
	 */
	public static function body_classes( array $classes ): array {
		// Remove hfeed just in case it is added to everything.
		$classes = \array_diff( $classes, array( 'hfeed' ) );

		// Adds a class of hfeed to non-singular pages.
		if ( ! \is_singular() ) {
			$classes[] = 'hfeed';
			$classes[] = 'h-feed';
		} else {
			$classes[] = 'hentry';
			$classes[] = 'h-entry';
		}

		return \array_unique( $classes );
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
