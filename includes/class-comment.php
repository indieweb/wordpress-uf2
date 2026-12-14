<?php
/**
 * Comment class.
 *
 * @package Microformats2
 */

namespace Microformats2;

/**
 * Adds microformats2 support to your comments.
 */
class Comment {

	/**
	 * Register the comment filters.
	 *
	 * Named construct(), not __construct(), so it never runs and the comment
	 * filters are not registered. Kept as is until the comment markup is
	 * escaped; see the follow-up refactor.
	 */
	public static function construct() {
		// Check if the theme already supports Microformats 2 or if the Semantic Linkbacks plugin is installed, as it duplicates this effort.
		if ( \current_theme_supports( 'microformats2' ) || \class_exists( 'Semantic_Linkbacks_Plugin' ) ) {
			return;
		}

		\add_filter( 'comment_class', array( $this, 'comment_classes' ) ); // phpcs:ignore -- see the method docblock.
		\add_filter( 'get_comment_author_link', array( $this, 'get_comment_author_link' ), 10, 2 ); // phpcs:ignore -- see the method docblock.
		\add_filter( 'comment_text', array( $this, 'comment_text' ), 99, 1 ); // phpcs:ignore -- see the method docblock.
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

	/**
	 * Wraps the comment text in e-content, p-name and p-summary.
	 *
	 * @param string $comment The comment text.
	 * @return string The filtered comment text.
	 */
	public static function comment_text( $comment ) {
		if ( ! \is_admin() ) {
			return "<div class='e-content p-name p-summary'>$comment</div>";
		}

		return $comment;
	}

	/**
	 * Adds u-url to the comment author link.
	 *
	 * @param string     $comment_author_link The comment author link HTML.
	 * @param string     $author              The comment author's name.
	 * @param int|string $comment_id          The comment ID.
	 * @return string The filtered author link.
	 */
	public static function get_comment_author_link( $comment_author_link, $author, $comment_id ) { // phpcs:ignore VariableAnalysis.CodeAnalysis.VariableAnalysis.UnusedVariable
		$comment = \get_comment( $comment_id );
		$url     = \get_comment_author_url( $comment );

		if ( empty( $url ) || 'http://' === $url ) {
			return $author;
		}

		return "<a href='$url' rel='external nofollow' class='url u-url'>$author</a>";
	}
}
