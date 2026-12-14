<?php
/**
 * Tests for the legacy comment markup.
 *
 * Pins the comment text wrapper of classic themes, that the author link
 * keeps core's markup and only gains u-url, and that comments the
 * Webmention plugin renders itself are left alone.
 *
 * @package Microformats2
 * @group uf2
 * @group legacy
 */

namespace Microformats2\Tests\Legacy;

use Microformats2\Legacy\Comment;

require_once \dirname( __DIR__, 2 ) . '/stubs/webmention.php';

/**
 * Comment markup tests.
 */
class Test_Comment extends \WP_UnitTestCase {

	/**
	 * Register the filters; WordPress loaded the plugin with whatever theme was active.
	 */
	public function set_up() {
		parent::set_up();

		new Comment();
	}

	/**
	 * Comment text is wrapped in e-content, p-name and p-summary.
	 */
	public function test_comment_text_wraps_text() {
		$this->assertSame( "<div class='e-content p-name p-summary'><p>Hi</p></div>", Comment::comment_text( '<p>Hi</p>' ) );
	}

	/**
	 * Authors with a URL keep core's link, with u-url added.
	 */
	public function test_comment_author_link_with_url() {
		$comment_id = self::factory()->comment->create(
			array(
				'comment_author'     => 'Jane',
				'comment_author_url' => 'https://example.com/',
			)
		);

		$this->assertSame(
			'<a href="https://example.com/" class="url u-url" rel="ugc external nofollow">Jane</a>',
			\get_comment_author_link( $comment_id )
		);
	}

	/**
	 * Authors without a URL get the plain name.
	 */
	public function test_comment_author_link_without_url() {
		$comment_id = self::factory()->comment->create(
			array(
				'comment_author'     => 'Jane',
				'comment_author_url' => '',
			)
		);

		$this->assertSame( 'Jane', \get_comment_author_link( $comment_id ) );
	}

	/**
	 * A quote in the URL stays escaped; core escapes it before the filter runs.
	 */
	public function test_comment_author_link_keeps_escaping() {
		$comment_id = self::factory()->comment->create(
			array(
				'comment_author'     => 'Jane',
				'comment_author_url' => "https://example.com/'onmouseover='alert(1)",
			)
		);

		$this->assertStringNotContainsString( "'onmouseover", \get_comment_author_link( $comment_id ) );
	}

	/**
	 * Comments get u-comment and h-cite.
	 */
	public function test_comment_classes() {
		$comment_id = self::factory()->comment->create();

		$this->assertSame( array( 'comment', 'u-comment', 'h-cite' ), Comment::comment_classes( array( 'comment' ), '', $comment_id ) );
	}

	/**
	 * Webmentions are left to the Webmention plugin's walker, which has its own h-cite markup.
	 */
	public function test_webmentions_are_left_alone() {
		$comment_id = self::factory()->comment->create(
			array(
				'comment_author'     => 'Jane',
				'comment_author_url' => 'https://example.com/',
			)
		);
		\add_comment_meta( $comment_id, 'protocol', 'webmention' );

		$this->assertSame( array( 'comment' ), Comment::comment_classes( array( 'comment' ), '', $comment_id ) );
		$this->assertSame( '<p>Hi</p>', Comment::comment_text( '<p>Hi</p>', \get_comment( $comment_id ) ) );
		$this->assertStringNotContainsString( 'u-url', \get_comment_author_link( $comment_id ) );
	}
}
