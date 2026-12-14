<?php
class MicroformatsTest extends WP_UnitTestCase {
	public function test() {
		$this->assertTrue( true );
	}

	/**
	 * Titles and author names are wrapped on pages, but not in feeds: feed
	 * templates and plugins such as Yoast SEO escape them, so the markup
	 * would show up as literal text in feed readers.
	 *
	 * @dataProvider wrapped_values
	 */
	public function test_values_are_wrapped_on_pages_only( $callback, $is_feed, $value, $expected ) {
		// UF2_Author only loads when the uf2_author option is saved.
		require_once dirname( dirname( __FILE__ ) ) . '/includes/class-uf2-author.php';

		$this->go_to( $is_feed ? get_feed_link() : home_url( '/' ) );
		$this->assertSame( $is_feed, is_feed() );

		// UF2_Post::the_title() only wraps titles inside the loop.
		$GLOBALS['wp_query']->in_the_loop = true;

		$this->assertSame( $expected, call_user_func( $callback, $value ) );
	}

	public static function wrapped_values() {
		$title  = array( 'UF2_Post', 'the_title' );
		$author = array( 'UF2_Author', 'the_author' );

		return array(
			'title on a page'  => array( $title, false, 'Quest Lab', "<span class='p-name'>Quest Lab</span>" ),
			'author on a page' => array( $author, false, 'Jordan', "<span class='p-author h-card'>Jordan</span>" ),
			'title in a feed'  => array( $title, true, 'Quest Lab', 'Quest Lab' ),
			'author in a feed' => array( $author, true, 'Jordan', 'Jordan' ),
		);
	}
}
