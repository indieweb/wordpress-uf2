<?php
/**
 * Post blocks class.
 *
 * @package Microformats2
 */

namespace Microformats2\Blocks;

/**
 * Adds h-entry properties to the post blocks of block themes.
 *
 * The classes go on the elements the core blocks already render, so no
 * wrapper elements are added.
 */
class Post {

	/**
	 * Register the block filters.
	 */
	public function __construct() {
		\add_filter( 'render_block_core/post-title', array( $this, 'post_title' ), 10, 2 );
		\add_filter( 'render_block_core/post-content', array( $this, 'post_content' ) );
		\add_filter( 'render_block_core/post-excerpt', array( $this, 'post_excerpt' ) );
		\add_filter( 'render_block_core/post-date', array( $this, 'post_date' ), 10, 2 );
		\add_filter( 'render_block_core/post-featured-image', array( $this, 'post_featured_image' ) );
		\add_filter( 'render_block_core/post-terms', array( $this, 'post_terms' ) );
	}

	/**
	 * Adds p-name to the title, and u-url to its link.
	 *
	 * @param string $block_content The block content.
	 * @param array  $block         The parsed block.
	 * @return string The filtered block content.
	 */
	public static function post_title( $block_content, array $block ): string {
		$tags = new \WP_HTML_Tag_Processor( (string) $block_content );

		if ( $tags->next_tag() ) {
			$tags->add_class( 'p-name' );
		}

		if ( ! empty( $block['attrs']['isLink'] ) && $tags->next_tag( 'a' ) ) {
			$tags->add_class( 'u-url' );
		}

		return $tags->get_updated_html();
	}

	/**
	 * Adds e-content to the content.
	 *
	 * @param string $block_content The block content.
	 * @return string The filtered block content.
	 */
	public static function post_content( $block_content ): string {
		$tags = new \WP_HTML_Tag_Processor( (string) $block_content );

		if ( $tags->next_tag() ) {
			$tags->add_class( 'e-content' );
		}

		return $tags->get_updated_html();
	}

	/**
	 * Adds p-summary to the excerpt, without the "read more" link.
	 *
	 * @param string $block_content The block content.
	 * @return string The filtered block content.
	 */
	public static function post_excerpt( $block_content ): string {
		$tags = new \WP_HTML_Tag_Processor( (string) $block_content );

		if ( $tags->next_tag( array( 'class_name' => 'wp-block-post-excerpt__excerpt' ) ) ) {
			$tags->add_class( 'p-summary' );
		}

		return $tags->get_updated_html();
	}

	/**
	 * Adds dt-published or dt-updated to the date.
	 *
	 * The block shows the publish date, the modified date, or any date a
	 * block binding provides. Only the first two are post properties.
	 *
	 * @param string $block_content The block content.
	 * @param array  $block         The parsed block.
	 * @return string The filtered block content.
	 */
	public static function post_date( $block_content, array $block ): string {
		$attrs = $block['attrs'] ?? array();

		if ( isset( $attrs['metadata']['bindings']['datetime'] ) ) {
			$binding = $attrs['metadata']['bindings']['datetime'];

			if ( 'core/post-data' !== ( $binding['source'] ?? '' ) ) {
				return (string) $block_content;
			}

			$field = $binding['args']['field'] ?? $binding['args']['key'] ?? '';
		} elseif ( isset( $attrs['datetime'] ) ) {
			// A fixed date, not one of the post.
			return (string) $block_content;
		} else {
			// Blocks saved before WordPress 6.9 choose the date with displayType.
			$field = 'modified' === ( $attrs['displayType'] ?? '' ) ? 'modified' : 'date';
		}

		$properties = array(
			'date'     => 'dt-published',
			'modified' => 'dt-updated',
		);

		$tags = new \WP_HTML_Tag_Processor( (string) $block_content );

		if ( isset( $properties[ $field ] ) && $tags->next_tag( 'time' ) ) {
			$tags->add_class( $properties[ $field ] );
		}

		return $tags->get_updated_html();
	}

	/**
	 * Adds u-featured to the featured image.
	 *
	 * @param string $block_content The block content.
	 * @return string The filtered block content.
	 */
	public static function post_featured_image( $block_content ): string {
		$tags = new \WP_HTML_Tag_Processor( (string) $block_content );

		if ( $tags->next_tag( 'img' ) ) {
			$tags->add_class( 'u-featured' );
		}

		return $tags->get_updated_html();
	}

	/**
	 * Adds p-category to every term link.
	 *
	 * @param string $block_content The block content.
	 * @return string The filtered block content.
	 */
	public static function post_terms( $block_content ): string {
		$tags = new \WP_HTML_Tag_Processor( (string) $block_content );

		while ( $tags->next_tag( 'a' ) ) {
			$rel = (string) $tags->get_attribute( 'rel' );

			if ( \in_array( 'tag', \explode( ' ', $rel ), true ) ) {
				$tags->add_class( 'p-category' );
			}
		}

		return $tags->get_updated_html();
	}
}
