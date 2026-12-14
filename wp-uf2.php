<?php
/**
 * Plugin Name: Microformats 2
 * Plugin URI: https://github.com/indieweb/wordpress-uf2
 * Description: Adds Microformats 2 support to your WordPress installation or theme
 * Author: IndieWeb WordPress Outreach Club
 * Author URI: https://indieweb.org/WordPress_Outreach_Club
 * Version: 1.2.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Text Domain: wp-uf2
 *
 * @package Microformats2
 */

namespace Microformats2;

\defined( 'ABSPATH' ) || exit;

\define( 'MICROFORMATS2_PLUGIN_DIR', \plugin_dir_path( __FILE__ ) );

require_once MICROFORMATS2_PLUGIN_DIR . 'includes/class-autoloader.php';

Autoloader::register_path( __NAMESPACE__ . '\Integrations', MICROFORMATS2_PLUGIN_DIR . 'integrations' );
Autoloader::register_path( __NAMESPACE__, MICROFORMATS2_PLUGIN_DIR . 'includes' );

/**
 * Initialize the plugin.
 */
function init(): void {
	// The third argument must not be hardcoded, to account for relocated folders.
	\load_plugin_textdomain( 'wp-uf2', false, \dirname( \plugin_basename( __FILE__ ) ) . '/languages' );

	new Settings();

	// Check if the theme already supports Microformats 2.
	if ( \current_theme_supports( 'microformats2' ) ) {
		return;
	}

	/*
	 * The settings are registered on init, which runs after this, so pass
	 * their default: without it they are off until the settings are saved.
	 */
	$author = 1 === (int) \get_option( 'uf2_author', 1 );
	$media  = 1 === (int) \get_option( 'uf2_media', 1 );

	// Class filters, which classic and block themes both run.
	new Post();

	if ( $media ) {
		new Media();
	}

	/*
	 * One or the other, never both: the title, content and comment blocks
	 * run the same filters the legacy wrappers use, so the properties
	 * would nest.
	 */
	if ( \wp_is_block_theme() ) {
		Blocks::init( $author );
	} else {
		Legacy::init( $author );
	}
}
\add_action( 'after_setup_theme', __NAMESPACE__ . '\init', 99 );
