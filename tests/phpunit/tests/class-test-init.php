<?php
/**
 * Tests for the plugin setup.
 *
 * Classic themes get the legacy wrappers, block themes the block filters,
 * never both. The class filters run for both.
 *
 * @package Microformats2
 * @group uf2
 * @group init
 */

namespace Microformats2\Tests;

use function Microformats2\init;

/**
 * Setup tests.
 */
class Test_Init extends \WP_UnitTestCase {

	/**
	 * Remove the callbacks the plugin registered when WordPress loaded.
	 */
	public function set_up() {
		parent::set_up();

		global $wp_filter;

		foreach ( $wp_filter as $hook ) {
			foreach ( $hook->callbacks as $priority => $callbacks ) {
				foreach ( $callbacks as $callback ) {
					if ( \is_array( $callback['function'] ) && \is_object( $callback['function'][0] ) && 0 === \strpos( \get_class( $callback['function'][0] ), 'Microformats2\\' ) ) {
						$hook->remove_filter( '', $callback['function'], $priority );
					}
				}
			}
		}
	}

	/**
	 * Classic themes get the class filters and the legacy wrappers.
	 */
	public function test_classic_theme() {
		\switch_theme( 'default' );
		$this->assertFalse( \wp_is_block_theme() );

		init();

		$this->assertSame(
			array(
				'Microformats2\Legacy\Author',
				'Microformats2\Legacy\Comment',
				'Microformats2\Legacy\Post',
				'Microformats2\Media',
				'Microformats2\Post',
				'Microformats2\Settings',
			),
			$this->registered_classes()
		);
	}

	/**
	 * Block themes get the class filters and the block filters.
	 */
	public function test_block_theme() {
		\switch_theme( 'block-theme' );
		$this->assertTrue( \wp_is_block_theme() );

		init();

		$this->assertSame(
			array(
				'Microformats2\Blocks\Author',
				'Microformats2\Blocks\Comment',
				'Microformats2\Blocks\Post',
				'Microformats2\Comment',
				'Microformats2\Media',
				'Microformats2\Post',
				'Microformats2\Settings',
			),
			$this->registered_classes()
		);
	}

	/**
	 * Author and media markup default to on, also before the settings are registered.
	 */
	public function test_options_default_to_on() {
		\delete_option( 'uf2_author' );
		\delete_option( 'uf2_media' );
		\remove_all_filters( 'default_option_uf2_author' );
		\remove_all_filters( 'default_option_uf2_media' );

		init();

		$this->assertContains( 'Microformats2\Media', $this->registered_classes() );
		$this->assertContains( 'Microformats2\Legacy\Author', $this->registered_classes() );
	}

	/**
	 * Saved settings turn author and media markup off.
	 */
	public function test_options_turn_markup_off() {
		\update_option( 'uf2_author', 0 );
		\update_option( 'uf2_media', 0 );

		init();

		$this->assertNotContains( 'Microformats2\Media', $this->registered_classes() );
		$this->assertNotContains( 'Microformats2\Legacy\Author', $this->registered_classes() );
	}

	/**
	 * Themes that support microformats2 themselves only get the settings.
	 */
	public function test_theme_support() {
		\add_theme_support( 'microformats2' );

		init();

		$this->assertSame( array( 'Microformats2\Settings' ), $this->registered_classes() );
	}

	/**
	 * The sorted names of the classes with hooked callbacks.
	 *
	 * @return string[]
	 */
	private function registered_classes() {
		global $wp_filter;

		$classes = array();

		foreach ( $wp_filter as $hook ) {
			foreach ( $hook->callbacks as $callbacks ) {
				foreach ( $callbacks as $callback ) {
					if ( \is_array( $callback['function'] ) && \is_object( $callback['function'][0] ) && 0 === \strpos( \get_class( $callback['function'][0] ), 'Microformats2\\' ) ) {
						$classes[] = \get_class( $callback['function'][0] );
					}
				}
			}
		}

		$classes = \array_values( \array_unique( $classes ) );
		\sort( $classes );

		return $classes;
	}
}
