<?php
/**
 * Author blocks class.
 *
 * @package Microformats2
 */

namespace Microformats2\Blocks;

/**
 * Marks up the post author blocks of block themes as p-author h-card.
 */
class Author {

	/**
	 * Register the block filters.
	 */
	public function __construct() {
		\add_filter( 'render_block_core/post-author', array( $this, 'post_author' ), 10, 2 );
		\add_filter( 'render_block_core/post-author-name', array( $this, 'post_author_name' ) );
	}

	/**
	 * Marks up the author block: name, link and biography.
	 *
	 * The avatar gets u-photo from the media filters, if they are enabled.
	 *
	 * @param string $block_content The block content.
	 * @param array  $block         The parsed block.
	 * @return string The filtered block content.
	 */
	public static function post_author( $block_content, array $block ): string {
		$tags = new \WP_HTML_Tag_Processor( (string) $block_content );

		if ( ! $tags->next_tag() ) {
			return $tags->get_updated_html();
		}

		$tags->add_class( 'p-author' );
		$tags->add_class( 'h-card' );

		if ( $tags->next_tag( array( 'class_name' => 'wp-block-post-author__name' ) ) ) {
			$tags->add_class( 'p-name' );

			// Without isLink, the next link could be one in the biography.
			if ( ! empty( $block['attrs']['isLink'] ) && $tags->next_tag( 'a' ) ) {
				$tags->add_class( 'u-url' );
			}
		}

		if ( $tags->next_tag( array( 'class_name' => 'wp-block-post-author__bio' ) ) ) {
			$tags->add_class( 'p-note' );
		}

		return $tags->get_updated_html();
	}

	/**
	 * Marks up the author name block; its text is the implied name.
	 *
	 * @param string $block_content The block content.
	 * @return string The filtered block content.
	 */
	public static function post_author_name( $block_content ): string {
		$tags = new \WP_HTML_Tag_Processor( (string) $block_content );

		if ( $tags->next_tag() ) {
			$tags->add_class( 'p-author' );
			$tags->add_class( 'h-card' );
		}

		if ( $tags->next_tag( 'a' ) ) {
			$tags->add_class( 'u-url' );
		}

		return $tags->get_updated_html();
	}
}
