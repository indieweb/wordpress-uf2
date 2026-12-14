<?php
/**
 * Tests for Comment.
 *
 * Pins the output of the comment callbacks. The constructor is named
 * construct(), not __construct(), so none of these callbacks is hooked
 * today; the tests call them directly.
 *
 * @package Microformats2
 * @group uf2
 * @group comment
 */

namespace Microformats2\Tests;

use Microformats2\Comment;

/**
 * Comment markup tests.
 */
class Test_Comment extends \WP_UnitTestCase {

	/**
	 * Comments get u-comment and h-cite.
	 */
	public function test_comment_classes() {
		$this->assertSame( array( 'comment', 'u-comment', 'h-cite' ), Comment::comment_classes( array( 'comment' ) ) );
	}

	/**
	 * Comment text is wrapped in e-content, p-name and p-summary.
	 */
	public function test_comment_text_wraps_text() {
		$this->assertSame( "<div class='e-content p-name p-summary'><p>Hi</p></div>", Comment::comment_text( '<p>Hi</p>' ) );
	}

	/**
	 * Authors with a URL get a u-url link.
	 */
	public function test_comment_author_link_with_url() {
		$comment_id = self::factory()->comment->create( array( 'comment_author_url' => 'https://example.com/' ) );

		$this->assertSame(
			"<a href='https://example.com/' rel='external nofollow' class='url u-url'>Jane</a>",
			Comment::get_comment_author_link( '', 'Jane', $comment_id )
		);
	}

	/**
	 * Authors without a URL get the plain name.
	 */
	public function test_comment_author_link_without_url() {
		$comment_id = self::factory()->comment->create( array( 'comment_author_url' => '' ) );

		$this->assertSame( 'Jane', Comment::get_comment_author_link( '', 'Jane', $comment_id ) );
	}
}
