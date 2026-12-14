<?php
/**
 * Tests for the post blocks.
 *
 * Renders the core blocks and checks that the classes land on the
 * elements the blocks render.
 *
 * @package Microformats2
 * @group uf2
 * @group blocks
 */

namespace Microformats2\Tests\Blocks;

use Microformats2\Blocks\Post;

/**
 * Post block tests.
 */
class Test_Post extends \WP_UnitTestCase {

	/**
	 * The post the blocks render.
	 *
	 * @var \WP_Post
	 */
	private $post;

	/**
	 * Register the block filters and set up a post as the current post.
	 */
	public function set_up() {
		parent::set_up();

		new Post();

		$this->post = self::factory()->post->create_and_get(
			array(
				'post_title'   => 'Hello',
				'post_content' => '<p>Content</p>',
				'post_excerpt' => 'Summary',
				'tags_input'   => array( 'one', 'two' ),
			)
		);

		// The modified date only shows when it is later than the publish date.
		global $wpdb;
		$wpdb->update( $wpdb->posts, array( 'post_modified' => '2099-01-01 00:00:00', 'post_modified_gmt' => '2099-01-01 00:00:00' ), array( 'ID' => $this->post->ID ) );
		\clean_post_cache( $this->post->ID );
		$this->post = \get_post( $this->post->ID );

		$GLOBALS['post'] = $this->post;
		\setup_postdata( $this->post );
	}

	/**
	 * Reset the current post.
	 */
	public function tear_down() {
		\wp_reset_postdata();

		parent::tear_down();
	}

	/**
	 * The title gets p-name, its link u-url.
	 */
	public function test_post_title() {
		$html = \do_blocks( '<!-- wp:post-title {"isLink":true} /-->' );

		$this->assertMatchesRegularExpression( '/<h2 class="[^"]*\bp-name\b/', $html );
		$this->assertMatchesRegularExpression( '/<a [^>]*class="u-url"/', $html );
	}

	/**
	 * A title without a link gets no u-url.
	 */
	public function test_post_title_without_link() {
		$html = \do_blocks( '<!-- wp:post-title /-->' );

		$this->assertStringContainsString( 'p-name', $html );
		$this->assertStringNotContainsString( 'u-url', $html );
	}

	/**
	 * The content wrapper gets e-content.
	 */
	public function test_post_content() {
		$this->go_to( \get_permalink( $this->post ) );
		\the_post();

		$html = \do_blocks( '<!-- wp:post-content /-->' );

		$this->assertMatchesRegularExpression( '/^<div class="[^"]*\be-content\b[^"]*"/', $html );
	}

	/**
	 * The excerpt gets p-summary, the "read more" link does not.
	 */
	public function test_post_excerpt() {
		$html = \do_blocks( '<!-- wp:post-excerpt {"moreText":"More"} /-->' );

		$this->assertMatchesRegularExpression( '/<p class="wp-block-post-excerpt__excerpt p-summary">/', $html );
		$this->assertMatchesRegularExpression( '/<p class="wp-block-post-excerpt__more-text">/', $html );
	}

	/**
	 * The date gets dt-published or dt-updated, depending on which date it shows.
	 *
	 * @dataProvider date_blocks
	 *
	 * @param string      $block    The block markup.
	 * @param string|null $property The expected property, null for none.
	 */
	public function test_post_date( $block, $property ) {
		$html = \do_blocks( $block );

		$this->assertStringContainsString( '<time', $html );

		if ( $property ) {
			$this->assertMatchesRegularExpression( '/<time class="' . $property . '"/', $html );
		} else {
			$this->assertStringNotContainsString( 'dt-', $html );
		}
	}

	/**
	 * Post date blocks, as saved before and since WordPress 6.9.
	 *
	 * @return array[]
	 */
	public function date_blocks() {
		return array(
			'publish date, before 6.9'   => array( '<!-- wp:post-date /-->', 'dt-published' ),
			'modified date, before 6.9'  => array( '<!-- wp:post-date {"displayType":"modified"} /-->', 'dt-updated' ),
			'publish date, bound'        => array( '<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}}} /-->', 'dt-published' ),
			'modified date, bound'       => array( '<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"modified"}}}}} /-->', 'dt-updated' ),
			'fixed date'                 => array( '<!-- wp:post-date {"datetime":"2020-01-01T00:00:00"} /-->', null ),
		);
	}

	/**
	 * The featured image gets u-featured.
	 */
	public function test_post_featured_image() {
		$attachment_id = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg', $this->post->ID );
		\set_post_thumbnail( $this->post, $attachment_id );

		$html = \do_blocks( '<!-- wp:post-featured-image /-->' );

		$this->assertMatchesRegularExpression( '/<img [^>]*class="[^"]*\bu-featured\b/', $html );
	}

	/**
	 * Every term link gets p-category.
	 */
	public function test_post_terms() {
		$html = \do_blocks( '<!-- wp:post-terms {"term":"post_tag"} /-->' );

		$this->assertSame( 2, \preg_match_all( '/<a [^>]*class="p-category"/', $html ) );
	}
}
