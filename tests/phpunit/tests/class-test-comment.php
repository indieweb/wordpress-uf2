<?php
/**
 * Tests for Comment.
 *
 * Pins the h-cite classes that classic and block themes share.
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
}
