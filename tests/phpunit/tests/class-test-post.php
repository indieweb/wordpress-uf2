<?php
/**
 * Tests for Post.
 *
 * Pins the h-entry and h-feed classes that classic and block themes share.
 *
 * @package Microformats2
 * @group uf2
 * @group post
 */

namespace Microformats2\Tests;

use Microformats2\Post;

/**
 * Post markup tests.
 */
class Test_Post extends \WP_UnitTestCase {

	/**
	 * Archive views get h-entry and hentry on each post.
	 */
	public function test_post_classes_on_archive() {
		$this->go_to( home_url( '/' ) );

		$classes = Post::post_classes( array( 'post', 'hentry' ) );

		$this->assertSame( array( 'post', 'h-entry', 'hentry' ), array_values( $classes ) );
	}

	/**
	 * Singular views move h-entry to the body, so the post loses hentry.
	 */
	public function test_post_classes_on_singular() {
		$post_id = self::factory()->post->create();
		$this->go_to( get_permalink( $post_id ) );

		$classes = Post::post_classes( array( 'post', 'hentry' ) );

		$this->assertSame( array( 'post' ), array_values( $classes ) );
	}

	/**
	 * Posts in a query loop block stay h-entry on singular pages, so their
	 * properties do not end up in the page's h-entry.
	 */
	public function test_post_classes_in_query_loop_on_singular() {
		$post_id = self::factory()->post->create();
		$this->go_to( get_permalink( $post_id ) );

		$classes = Post::post_classes( array( 'wp-block-post', 'post', 'hentry' ) );

		$this->assertSame( array( 'wp-block-post', 'post', 'h-entry', 'hentry' ), array_values( $classes ) );
	}

	/**
	 * Archive views mark the body as h-feed.
	 */
	public function test_body_classes_on_archive() {
		$this->go_to( home_url( '/' ) );

		$classes = Post::body_classes( array( 'home', 'hfeed' ) );

		$this->assertSame( array( 'home', 'hfeed', 'h-feed' ), array_values( $classes ) );
	}

	/**
	 * Singular views mark the body as h-entry.
	 */
	public function test_body_classes_on_singular() {
		$post_id = self::factory()->post->create();
		$this->go_to( get_permalink( $post_id ) );

		$classes = Post::body_classes( array( 'single', 'hfeed' ) );

		$this->assertSame( array( 'single', 'hentry', 'h-entry' ), array_values( $classes ) );
	}

	/**
	 * The "c" date format is rendered as W3C, with the site's timezone offset.
	 */
	public function test_fix_c_time_format() {
		$post = new Post();

		$this->assertSame( date_i18n( DATE_W3C, 0 ), $post->fix_c_time_format( 'ignored', 'c', 0 ) );
		$this->assertSame( 'untouched', $post->fix_c_time_format( 'untouched', 'Y-m-d', 0 ) );
	}
}
