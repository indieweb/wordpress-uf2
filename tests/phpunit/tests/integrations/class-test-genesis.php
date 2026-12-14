<?php
/**
 * Tests for the Genesis integration.
 *
 * Pins the classes the Genesis attribute filters add, the hidden permalink,
 * and that the remove_filter() calls leave the generic filters in place.
 *
 * @package Microformats2
 * @group uf2
 * @group genesis
 */

namespace Microformats2\Tests\Integrations;

use Microformats2\Integrations\Genesis;
use Microformats2\Legacy\Post;

/**
 * Genesis integration tests.
 */
class Test_Genesis extends \WP_UnitTestCase {

	/**
	 * Every attribute filter appends its classes, with or without existing ones.
	 */
	public function test_attribute_filters() {
		$expected = array(
			'attr_entry_title'       => 'p-name',
			'attr_entry_content'     => 'e-content',
			'attr_entry_time'        => 'dt-published',
			'attr_entry_author'      => 'p-author h-card',
			'attr_entry_author_link' => 'u-url',
			'attr_entry_author_name' => 'p-name',
			'attr_comment'           => 'p-comment h-entry',
			'attr_comment_author'    => 'p-author h-card',
		);

		foreach ( $expected as $method => $classes ) {
			$this->assertSame( array( 'class' => 'entry ' . $classes ), Genesis::$method( array( 'class' => 'entry' ) ), $method );
			$this->assertSame( array( 'class' => $classes ), Genesis::$method( array( 'class' => '' ) ), $method );
		}
	}

	/**
	 * The site title is p-name on archives only.
	 */
	public function test_attr_site_title() {
		$this->go_to( \home_url( '/' ) );
		$this->assertSame( array( 'class' => 'site-title p-name' ), Genesis::attr_site_title( array( 'class' => 'site-title' ) ) );

		$this->go_to( \get_permalink( self::factory()->post->create() ) );
		$this->assertSame( array( 'class' => 'site-title' ), Genesis::attr_site_title( array( 'class' => 'site-title' ) ) );
	}

	/**
	 * The entry header gets a hidden u-url permalink.
	 */
	public function test_entry_permalink() {
		$post_id = self::factory()->post->create();
		$this->go_to( \get_permalink( $post_id ) );
		\setup_postdata( \get_post( $post_id ) );

		$this->expectOutputString( '<a class="u-url" href="' . \get_permalink( $post_id ) . '"></a>' );
		Genesis::entry_permalink();
	}

	/**
	 * The remove_filter() calls match no registered callback, so the generic wrappers stay.
	 */
	public function test_init_keeps_generic_filters() {
		$post = new Post();
		Genesis::init();

		$this->assertSame( -1, \has_filter( 'the_content', array( $post, 'the_post' ) ) );
		$this->assertSame( 20, \has_filter( 'genesis_attr_entry-content', array( Genesis::class, 'attr_entry_content' ) ) );
	}
}
