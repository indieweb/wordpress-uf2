<?php
/**
 * Stub of the Webmention plugin's is_webmention().
 *
 * Same check as the plugin: the comment's "protocol" meta. Comments
 * without that meta behave as if the plugin were not active.
 *
 * @package Microformats2
 */

if ( ! function_exists( 'is_webmention' ) ) {
	/**
	 * Return whether a comment is a Webmention.
	 *
	 * @param int|WP_Comment $comment Comment object or ID.
	 * @return bool
	 */
	function is_webmention( $comment ) {
		$comment = get_comment( $comment );

		return $comment && 'webmention' === get_comment_meta( $comment->comment_ID, 'protocol', true );
	}
}
