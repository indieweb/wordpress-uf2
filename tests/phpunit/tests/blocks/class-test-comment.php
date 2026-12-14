<?php
/**
 * Tests for the comment blocks.
 *
 * @package Microformats2
 * @group uf2
 * @group blocks
 */

namespace Microformats2\Tests\Blocks;

use Microformats2\Blocks\Comment;

/**
 * Comment block tests.
 */
class Test_Comment extends \WP_UnitTestCase {

	/**
	 * The comment the blocks render.
	 *
	 * @var int
	 */
	private $comment_id;

	/**
	 * Register the block filters and create a comment.
	 */
	public function set_up() {
		parent::set_up();

		new Comment();

		$this->comment_id = self::factory()->comment->create(
			array(
				'comment_post_ID'    => self::factory()->post->create(),
				'comment_author'     => 'Jane',
				'comment_author_url' => 'https://example.com/',
				'comment_content'    => 'Hi',
			)
		);
	}

	/**
	 * The author name is an h-card with the link as u-url.
	 */
	public function test_comment_author_name() {
		$html = $this->render( '<!-- wp:comment-author-name {"isLink":true,"linkTarget":"_self"} /-->' );

		$this->assertMatchesRegularExpression( '/^<div class="[^"]*\bp-author h-card"/', $html );
		$this->assertMatchesRegularExpression( '/<a [^>]*class="u-url"/', $html );
	}

	/**
	 * The date gets dt-published.
	 */
	public function test_comment_date() {
		$this->assertStringContainsString( '<time class="dt-published" datetime=', $this->render( '<!-- wp:comment-date /-->' ) );
	}

	/**
	 * The content gets the same properties as the classic wrapper.
	 */
	public function test_comment_content() {
		$this->assertMatchesRegularExpression( '/^<div class="[^"]*\be-content p-name p-summary"/', $this->render( '<!-- wp:comment-content /-->' ) );
	}

	/**
	 * Render a block in the context of the comment.
	 *
	 * @param string $markup The block markup.
	 * @return string The rendered block.
	 */
	private function render( $markup ) {
		$block = new \WP_Block( \parse_blocks( $markup )[0], array( 'commentId' => $this->comment_id ) );

		return $block->render();
	}
}
