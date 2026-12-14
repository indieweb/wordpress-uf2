<?php
/**
 * Tests for Author.
 *
 * The class is only loaded when the uf2_author option is 1, so the tests
 * load it themselves and pin the markup of its filter.
 *
 * @package Microformats2
 * @group uf2
 * @group author
 */

namespace Microformats2\Tests;

use Microformats2\Author;

/**
 * Author markup tests.
 */
class Test_Author extends \WP_UnitTestCase {

	/**
	 * The author name is wrapped in p-author h-card.
	 */
	public function test_the_author_wraps_name() {
		$this->go_to( \home_url( '/' ) );

		$this->assertSame( "<span class='p-author h-card'>Jane</span>", Author::the_author( 'Jane' ) );
	}

	/**
	 * Author names in feeds are left alone, feeds treat them as plain text.
	 */
	public function test_the_author_in_a_feed() {
		$this->go_to( \get_feed_link() );
		$this->assertTrue( \is_feed() );

		$this->assertSame( 'Jane', Author::the_author( 'Jane' ) );
	}
}
