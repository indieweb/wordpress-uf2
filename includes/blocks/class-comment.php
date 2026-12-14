<?php
/**
 * Comment blocks class.
 *
 * @package Microformats2
 */

namespace Microformats2\Blocks;

/**
 * Adds h-cite properties to the comment blocks of block themes.
 *
 * The comment itself gets h-cite from the comment_class filter, which the
 * comment template block runs.
 */
class Comment {

	/**
	 * Register the block filters.
	 */
	public function __construct() {
		\add_filter( 'render_block_core/comment-author-name', array( $this, 'comment_author_name' ) );
		\add_filter( 'render_block_core/comment-date', array( $this, 'comment_date' ) );
		\add_filter( 'render_block_core/comment-content', array( $this, 'comment_content' ) );
	}

	/**
	 * Marks up the comment author as p-author h-card, with u-url on the link.
	 *
	 * @param string $block_content The block content.
	 * @return string The filtered block content.
	 */
	public static function comment_author_name( $block_content ): string {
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

	/**
	 * Adds dt-published to the comment date.
	 *
	 * @param string $block_content The block content.
	 * @return string The filtered block content.
	 */
	public static function comment_date( $block_content ): string {
		$tags = new \WP_HTML_Tag_Processor( (string) $block_content );

		if ( $tags->next_tag( 'time' ) ) {
			$tags->add_class( 'dt-published' );
		}

		return $tags->get_updated_html();
	}

	/**
	 * Adds the same properties as the classic comment text wrapper.
	 *
	 * @param string $block_content The block content.
	 * @return string The filtered block content.
	 */
	public static function comment_content( $block_content ): string {
		$tags = new \WP_HTML_Tag_Processor( (string) $block_content );

		if ( $tags->next_tag() ) {
			$tags->add_class( 'e-content' );
			$tags->add_class( 'p-name' );
			$tags->add_class( 'p-summary' );
		}

		return $tags->get_updated_html();
	}
}
