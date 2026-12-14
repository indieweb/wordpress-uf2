<?php
/**
 * Tests for Media.
 *
 * The class is only loaded when the uf2_media option is 1, so the tests
 * load it themselves and pin the u-photo classes it adds.
 *
 * @package Microformats2
 * @group uf2
 * @group media
 */

namespace Microformats2\Tests;

use Microformats2\Media;

/**
 * Media markup tests.
 */
class Test_Media extends \WP_UnitTestCase {

	/**
	 * Avatars get u-photo, whether the class arrives as a string, an array or not at all.
	 */
	public function test_get_avatar_data() {
		$this->assertSame( array( 'u-photo' ), Media::get_avatar_data( array() )['class'] );
		$this->assertSame( array( 'avatar', 'u-photo' ), Media::get_avatar_data( array( 'class' => 'avatar' ) )['class'] );
		$this->assertSame( array( 'avatar', 'u-photo' ), Media::get_avatar_data( array( 'class' => array( 'avatar' ) ) )['class'] );
	}

	/**
	 * Images attached to an image-format post get u-photo.
	 */
	public function test_attachment_in_image_post() {
		$post_id = self::factory()->post->create();
		set_post_format( $post_id, 'image' );
		$attachment = \get_post( self::factory()->attachment->create( array( 'post_parent' => $post_id ) ) );

		$this->assertSame( array( 'class' => 'wp-image u-photo' ), Media::wp_get_attachment_image_attributes( array( 'class' => 'wp-image' ), $attachment ) );
		$this->assertSame( array( 'class' => 'u-photo' ), Media::wp_get_attachment_image_attributes( array(), $attachment ) );
	}

	/**
	 * Images in other post formats, or unattached, are left alone.
	 */
	public function test_attachment_elsewhere() {
		$post_id    = self::factory()->post->create();
		$attached   = \get_post( self::factory()->attachment->create( array( 'post_parent' => $post_id ) ) );
		$unattached = \get_post( self::factory()->attachment->create() );

		$this->assertSame( array( 'class' => 'wp-image' ), Media::wp_get_attachment_image_attributes( array( 'class' => 'wp-image' ), $attached ) );
		$this->assertSame( array( 'class' => 'wp-image' ), Media::wp_get_attachment_image_attributes( array( 'class' => 'wp-image' ), $unattached ) );
	}
}
