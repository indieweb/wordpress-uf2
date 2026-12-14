<?php
/**
 * Tests for the post author blocks.
 *
 * @package Microformats2
 * @group uf2
 * @group blocks
 */

namespace Microformats2\Tests\Blocks;

use Microformats2\Blocks\Author;

/**
 * Author block tests.
 */
class Test_Author extends \WP_UnitTestCase {

	/**
	 * Register the block filters and set up a post as the current post.
	 */
	public function set_up() {
		parent::set_up();

		new Author();

		$user_id = self::factory()->user->create(
			array(
				'display_name' => 'Jane',
				'description'  => 'Writes about <a href="https://example.org/">the web</a>.',
			)
		);

		$GLOBALS['post'] = self::factory()->post->create_and_get( array( 'post_author' => $user_id ) );
		\setup_postdata( $GLOBALS['post'] );
	}

	/**
	 * Reset the current post.
	 */
	public function tear_down() {
		\wp_reset_postdata();

		parent::tear_down();
	}

	/**
	 * The author block is an h-card with name, link and biography.
	 */
	public function test_post_author() {
		$html = \do_blocks( '<!-- wp:post-author {"isLink":true,"showBio":true} /-->' );

		$this->assertMatchesRegularExpression( '/^<div class="[^"]*\bp-author h-card"/', $html );
		$this->assertStringContainsString( '<p class="wp-block-post-author__name p-name"><a class="u-url" ', $html );
		$this->assertStringContainsString( '<p class="wp-block-post-author__bio p-note">', $html );
	}

	/**
	 * Without isLink, the link in the biography does not become the author's URL.
	 */
	public function test_post_author_without_link() {
		$html = \do_blocks( '<!-- wp:post-author {"showBio":true} /-->' );

		$this->assertStringContainsString( '<p class="wp-block-post-author__name p-name">Jane</p>', $html );
		$this->assertStringNotContainsString( 'u-url', $html );
	}

	/**
	 * The author name block is an h-card with the link as u-url.
	 */
	public function test_post_author_name() {
		$html = \do_blocks( '<!-- wp:post-author-name {"isLink":true} /-->' );

		$this->assertMatchesRegularExpression( '/^<div class="[^"]*\bp-author h-card"/', $html );
		$this->assertMatchesRegularExpression( '/<a [^>]*class="wp-block-post-author-name__link u-url"/', $html );
	}
}
