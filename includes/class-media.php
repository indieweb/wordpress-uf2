<?php
/**
 * Media class.
 *
 * @package Microformats2
 */

namespace Microformats2;

/**
 * Adds microformats2 support to media and post formats.
 */
class Media {

	/**
	 * Register the media filters.
	 */
	public function __construct() {
		\add_filter( 'wp_get_attachment_image_attributes', array( $this, 'wp_get_attachment_image_attributes' ), 10, 2 );
		\add_filter( 'get_avatar_data', array( $this, 'get_avatar_data' ) );
	}

	/**
	 * Adds u-photo to avatars.
	 *
	 * @param array $args Arguments passed to get_avatar_data().
	 * @return array The filtered arguments.
	 */
	public static function get_avatar_data( array $args ): array {
		if ( ! isset( $args['class'] ) ) {
			$args['class'] = array();
		}

		if ( \is_string( $args['class'] ) ) {
			$args['class'] = \explode( ' ', $args['class'] );
		}

		// Adds a class for microformats v2.
		$args['class'][] = 'u-photo';
		$args['class']   = \array_unique( $args['class'] );

		return $args;
	}

	/**
	 * Adds u-photo to images attached to an image-format post.
	 *
	 * @param array    $attr       Attributes for the image markup.
	 * @param \WP_Post $attachment Image attachment post.
	 * @return array The filtered attributes.
	 */
	public static function wp_get_attachment_image_attributes( array $attr, \WP_Post $attachment ): array {
		$parents = \get_post_ancestors( $attachment );

		// Unattached images.
		if ( 0 === \count( $parents ) ) {
			return $attr;
		}

		$id = $parents[ \count( $parents ) - 1 ];

		if ( 'image' !== \get_post_format( $id ) ) {
			return $attr;
		}

		if ( isset( $attr['class'] ) ) {
			$class         = \explode( ' ', $attr['class'] );
			$class[]       = 'u-photo';
			$attr['class'] = \implode( ' ', \array_unique( $class ) );
		} else {
			$attr['class'] = 'u-photo';
		}

		return $attr;
	}
}
