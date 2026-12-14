<?php
/**
 * Tests for Post.
 *
 * Pins the markup the classic-theme filters produce today, so a refactor
 * can prove it emits the same h-entry/h-feed classes and wrappers.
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
	 * The plugin registers its post filters on after_setup_theme.
	 */
	public function test_filters_are_registered() {
		$this->assertNotFalse( has_filter( 'post_class' ) );
		$this->assertTrue( $this->has_uf2_callback( 'post_class', 'post_classes' ) );
		$this->assertTrue( $this->has_uf2_callback( 'body_class', 'body_classes' ) );
		$this->assertTrue( $this->has_uf2_callback( 'the_title', 'the_title' ) );
		$this->assertTrue( $this->has_uf2_callback( 'the_content', 'the_post' ) );
		$this->assertTrue( $this->has_uf2_callback( 'the_excerpt', 'the_excerpt' ) );
		$this->assertTrue( $this->has_uf2_callback( 'date_i18n', 'fix_c_time_format' ) );
	}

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
	 * Titles inside the loop are wrapped in p-name.
	 */
	public function test_the_title_in_the_loop() {
		global $wp_query;
		$wp_query->in_the_loop = true;

		$this->assertSame( "<span class='p-name'>Hello</span>", Post::the_title( 'Hello' ) );
	}

	/**
	 * Titles outside the loop (menus, widgets) are left alone.
	 */
	public function test_the_title_outside_the_loop() {
		global $wp_query;
		$wp_query->in_the_loop = false;

		$this->assertSame( 'Hello', Post::the_title( 'Hello' ) );
	}

	/**
	 * Titles in feeds are left alone: feed templates and plugins such as
	 * Yoast SEO escape them, so the markup would show up as literal text.
	 */
	public function test_the_title_in_a_feed() {
		$this->go_to( \get_feed_link() );
		$this->assertTrue( \is_feed() );

		global $wp_query;
		$wp_query->in_the_loop = true;

		$this->assertSame( 'Hello', Post::the_title( 'Hello' ) );
	}

	/**
	 * Content is wrapped in e-content.
	 */
	public function test_the_post_wraps_content() {
		$this->assertSame( "<div class='e-content'>\n<p>Hi</p>\n</div>", Post::the_post( '<p>Hi</p>' ) );
	}

	/**
	 * Excerpts are wrapped in e-content and p-summary.
	 */
	public function test_the_excerpt_wraps_excerpt() {
		$this->assertSame( "<div class='e-content p-summary'><p>Hi</p></div>", Post::the_excerpt( '<p>Hi</p>' ) );
	}

	/**
	 * The "c" date format is rendered as W3C, with the site's timezone offset.
	 */
	public function test_fix_c_time_format() {
		$post = new Post();

		$this->assertSame( date_i18n( DATE_W3C, 0 ), $post->fix_c_time_format( 'ignored', 'c', 0 ) );
		$this->assertSame( 'untouched', $post->fix_c_time_format( 'untouched', 'Y-m-d', 0 ) );
	}

	/**
	 * Whether a Post callback is hooked to a filter.
	 *
	 * @param string $hook   Filter name.
	 * @param string $method Post method.
	 * @return bool
	 */
	private function has_uf2_callback( $hook, $method ) {
		global $wp_filter;

		if ( ! isset( $wp_filter[ $hook ] ) ) {
			return false;
		}

		foreach ( $wp_filter[ $hook ]->callbacks as $callbacks ) {
			foreach ( $callbacks as $callback ) {
				if ( is_array( $callback['function'] ) && $callback['function'][0] instanceof Post && $method === $callback['function'][1] ) {
					return true;
				}
			}
		}

		return false;
	}
}
