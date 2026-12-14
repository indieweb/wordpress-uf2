<?php
/**
 * Tests for the legacy post wrappers.
 *
 * Pins the p-name, e-content and p-summary wrappers of classic themes.
 *
 * @package Microformats2
 * @group uf2
 * @group legacy
 */

namespace Microformats2\Tests\Legacy;

use Microformats2\Legacy\Post;

/**
 * Post markup tests.
 */
class Test_Post extends \WP_UnitTestCase {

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
}
