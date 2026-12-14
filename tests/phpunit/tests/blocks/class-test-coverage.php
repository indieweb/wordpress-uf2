<?php
/**
 * Every post and comment block is either marked up or knowingly skipped.
 *
 * A block that WordPress adds later fails this test until it is decided:
 * add a filter for it, or add it to SKIPPED with the reason.
 *
 * @package Microformats2
 * @group uf2
 * @group blocks
 */

namespace Microformats2\Tests\Blocks;

use Microformats2\Blocks\Author;
use Microformats2\Blocks\Comment;
use Microformats2\Blocks\Post;

/**
 * Block coverage test.
 */
class Test_Coverage extends \WP_UnitTestCase {

	/**
	 * Blocks without a render filter, and why.
	 */
	const SKIPPED = array(
		'core/avatar'                      => 'get_avatar() runs get_avatar_data, where Media adds u-photo',
		'core/post-template'               => 'get_post_class() runs post_class, where Post adds h-entry',
		'core/comment-template'            => 'comment_class() runs comment_class, where Comment adds h-cite',
		'core/post-author-biography'       => 'p-note belongs to the author h-card, which this block is not part of',
		'core/post-comments-count'         => 'no microformats2 property',
		'core/post-comments-form'          => 'no microformats2 property',
		'core/post-comments-link'          => 'no microformats2 property',
		'core/post-navigation-link'        => 'no microformats2 property',
		'core/post-time-to-read'           => 'no microformats2 property',
		'core/post-comments'               => 'no microformats2 property',
		'core/comments'                    => 'no microformats2 property',
		'core/comments-title'              => 'no microformats2 property',
		'core/comments-pagination'         => 'no microformats2 property',
		'core/comments-pagination-next'    => 'no microformats2 property',
		'core/comments-pagination-numbers' => 'no microformats2 property',
		'core/comments-pagination-previous' => 'no microformats2 property',
		'core/comment-edit-link'           => 'no microformats2 property',
		'core/comment-reply-link'          => 'no microformats2 property',
	);

	/**
	 * Every post, comment and avatar block is handled or skipped, not both.
	 */
	public function test_every_block_is_decided() {
		new Post();
		new Author();
		new Comment();

		$blocks = \array_filter(
			\array_keys( \WP_Block_Type_Registry::get_instance()->get_all_registered() ),
			static function ( $name ) {
				return (bool) \preg_match( '#^core/(post-|comment|avatar)#', $name );
			}
		);

		$this->assertNotEmpty( $blocks );

		foreach ( $blocks as $name ) {
			$handled = $this->has_microformats2_filter( "render_block_{$name}" );
			$skipped = isset( self::SKIPPED[ $name ] );

			$this->assertTrue( $handled xor $skipped, "{$name} must have a render filter or be in SKIPPED, not both." );
		}
	}

	/**
	 * Whether a Microformats2 callback is hooked to a filter.
	 *
	 * @param string $hook Filter name.
	 * @return bool
	 */
	private function has_microformats2_filter( $hook ) {
		global $wp_filter;

		if ( ! isset( $wp_filter[ $hook ] ) ) {
			return false;
		}

		foreach ( $wp_filter[ $hook ]->callbacks as $callbacks ) {
			foreach ( $callbacks as $callback ) {
				if ( \is_array( $callback['function'] ) && \is_object( $callback['function'][0] ) && 0 === \strpos( \get_class( $callback['function'][0] ), 'Microformats2\\' ) ) {
					return true;
				}
			}
		}

		return false;
	}
}
