<?php
/**
 * Legacy comment class.
 *
 * @package Microformats2
 */

namespace Microformats2\Legacy;

/**
 * Marks up the comments of classic themes.
 *
 * Adds the h-cite classes, wraps the comment text and adds u-url to the
 * author link. In block themes the comment content block runs comment_text
 * as well, and the block filters add the classes there.
 *
 * Comments that came in as webmentions are left alone: the Webmention
 * plugin's comment walker renders them with its own h-cite markup, which
 * ours would nest around.
 */
class Comment extends \Microformats2\Comment {

	/**
	 * Register the comment filters.
	 */
	public function __construct() {
		\add_filter( 'comment_class', array( $this, 'comment_classes' ), 10, 3 );
		\add_filter( 'get_comment_author_link', array( $this, 'get_comment_author_link' ), 10, 3 );
		\add_filter( 'comment_text', array( $this, 'comment_text' ), 99, 2 );
	}

	/**
	 * Adds u-comment and h-cite to the comment classes.
	 *
	 * @param string[]        $classes    Comment classes.
	 * @param string|string[] $css_class  Additional classes passed to comment_class().
	 * @param int|string      $comment_id The comment ID.
	 * @return string[] The filtered classes.
	 */
	public static function comment_classes( array $classes, $css_class = '', $comment_id = 0 ): array { // phpcs:ignore VariableAnalysis.CodeAnalysis.VariableAnalysis.UnusedVariable
		if ( \function_exists( 'is_webmention' ) && \is_webmention( $comment_id ) ) {
			return $classes;
		}

		return parent::comment_classes( $classes );
	}

	/**
	 * Wraps the comment text in e-content, p-name and p-summary.
	 *
	 * @param string           $comment_text The comment text.
	 * @param \WP_Comment|null $comment      The comment.
	 * @return string The filtered comment text.
	 */
	public static function comment_text( $comment_text, $comment = null ) {
		if ( \is_admin() || ( $comment && \function_exists( 'is_webmention' ) && \is_webmention( $comment ) ) ) {
			return $comment_text;
		}

		return "<div class='e-content p-name p-summary'>$comment_text</div>";
	}

	/**
	 * Adds u-url to the comment author link.
	 *
	 * Core builds the link (escaped URL, "url" class, "ugc" rel); this only
	 * adds the class. It is not wrapped in an h-card: comment templates of
	 * classic themes put the author in a microformats1 "vcard", which
	 * parsers read as the h-card, and a nested h-card would take its link.
	 *
	 * @param string     $comment_author_link The comment author link HTML.
	 * @param string     $comment_author      The comment author's name.
	 * @param int|string $comment_id          The comment ID.
	 * @return string The filtered author link.
	 */
	public static function get_comment_author_link( $comment_author_link, $comment_author = '', $comment_id = 0 ) { // phpcs:ignore VariableAnalysis.CodeAnalysis.VariableAnalysis.UnusedVariable
		if ( \function_exists( 'is_webmention' ) && \is_webmention( $comment_id ) ) {
			return $comment_author_link;
		}

		$tags = new \WP_HTML_Tag_Processor( (string) $comment_author_link );

		if ( ! $tags->next_tag( 'a' ) ) {
			return $comment_author_link;
		}

		$tags->add_class( 'u-url' );

		return $tags->get_updated_html();
	}
}
