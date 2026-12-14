<?php
/**
 * Post class.
 *
 * @package Microformats2
 */

namespace Microformats2;

/**
 * Adds h-entry and h-feed classes to posts and the body.
 *
 * Block themes call the same core functions (body_class() in the template
 * canvas, get_post_class() in the post template block), so these filters
 * work for classic and block themes alike.
 */
class Post {

	/**
	 * Register the post filters.
	 */
	public function __construct() {
		\add_filter( 'post_class', array( $this, 'post_classes' ) );
		\add_filter( 'body_class', array( $this, 'body_classes' ) );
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

		/*
		 * On singular pages the body is the h-entry. Posts in a query loop
		 * block ("wp-block-post") are other entries, also on singular pages,
		 * or their properties would end up in the h-entry of the page.
		 */
		if ( ! \is_singular() || \in_array( 'wp-block-post', $classes, true ) ) {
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
}
