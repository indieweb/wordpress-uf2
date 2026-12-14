<?php
/**
 * Settings class.
 *
 * @package Microformats2
 */

namespace Microformats2;

/**
 * Registers the plugin settings and the settings page.
 */
class Settings {

	/**
	 * Register the settings hooks.
	 */
	public function __construct() {
		\add_action( 'admin_menu', array( $this, 'admin_menu' ) );
		\add_action( 'init', array( $this, 'register_settings' ) );
		\add_action( 'admin_menu', array( $this, 'admin_settings' ), 11 );
	}

	/**
	 * Add the settings page.
	 */
	public function admin_menu(): void {
		// If the IndieWeb Plugin is installed use its menu.
		if ( \class_exists( 'IndieWeb_Plugin' ) ) {
			\add_submenu_page(
				'indieweb',
				\__( 'Microformats', 'wp-uf2' ), // Page title.
				\__( 'Microfomats', 'wp-uf2' ), // Menu title.
				'manage_options', // Access capability.
				'uf2',
				array( $this, 'uf2_options' )
			);
		} else {
			\add_options_page(
				'',
				'Microformats',
				'manage_options',
				'uf2',
				array( $this, 'uf2_options' )
			);
		}
	}

	/**
	 * Register the settings.
	 */
	public function register_settings(): void {
		$section = 'uf2';

		\register_setting(
			$section,
			'uf2_author',
			array(
				'type'         => 'boolean',
				'description'  => \__( 'Attempt to Markup Author', 'wp-uf2' ),
				'show_in_rest' => true,
				'default'      => 1,
			)
		);

		\register_setting(
			$section,
			'uf2_media',
			array(
				'type'         => 'boolean',
				'description'  => \__( 'Attempt to add Photo Property to Media', 'wp-uf2' ),
				'show_in_rest' => true,
				'default'      => 1,
			)
		);
	}

	/**
	 * Add the settings section and fields.
	 */
	public function admin_settings(): void {
		$page    = 'uf2';
		$section = 'uf2';

		\add_settings_section(
			$section, // ID used to identify this section and with which to register options.
			\__( 'General Settings', 'wp-uf2' ), // Title to be displayed on the administration page.
			array( $this, 'uf2_options_callback' ), // Callback used to render the description of the section.
			$page // Page on which to add this section of options.
		);

		\add_settings_field(
			'uf2_author', // ID used to identify the field throughout the theme.
			\__( 'Author', 'wp-uf2' ), // The label to the left of the option interface element.
			array( $this, 'checkbox_callback' ), // The name of the function responsible for rendering the option interface.
			$page, // The page on which this option will be displayed.
			$section, // The name of the section to which this field belongs.
			array( // The array of arguments to pass to the callback. In this case, just a description.
				'name'        => 'uf2_author',
				'description' => \__( 'Attempt to mark up author', 'wp-uf2' ),
			)
		);

		\add_settings_field(
			'uf2_media', // ID used to identify the field throughout the theme.
			\__( 'Media', 'wp-uf2' ), // The label to the left of the option interface element.
			array( $this, 'checkbox_callback' ), // The name of the function responsible for rendering the option interface.
			$page, // The page on which this option will be displayed.
			$section, // The name of the section to which this field belongs.
			array( // The array of arguments to pass to the callback. In this case, just a description.
				'name'        => 'uf2_media',
				'description' => \__( 'Attempt to add photo property to all images and avatars', 'wp-uf2' ),
			)
		);
	}

	/**
	 * Render the settings section description.
	 */
	public function uf2_options_callback(): void {
	}

	/**
	 * Render the settings page.
	 */
	public function uf2_options(): void {
		?>
	<h1><?php \esc_html_e( 'Microformats 2', 'wp-uf2' ); ?></h1>
	<p> <?php echo \wp_kses( \__( 'The Microformats 2 plugin attempts to add microformats to WordPress themes using WordPress hooks and filters. This does not work as well as having microformats built into your theme.You can check how your page is marked up by visiting <a href="http://indiewebify.me">Indiewebify.me</a>', 'wp-uf2' ), array( 'a' => array( 'href' => array() ) ) ); ?> </p>

	<div class="wrap">
	<form method="post" action="options.php">
		<?php \settings_fields( 'uf2' ); ?>
		<?php \do_settings_sections( 'uf2' ); ?>
		<?php \submit_button(); ?>
	</form></div>
		<?php
	}

	/**
	 * Render a settings checkbox.
	 *
	 * @param array $args Field arguments: name, description, disabled.
	 */
	public function checkbox_callback( array $args ): void {
		$option   = \get_option( $args['name'] );
		$disabled = isset( $args['disabled'] ) ? $args['disabled'] : false;

		echo "<input name='" . \esc_attr( $args['name'] ) . "' type='hidden' value='0' />";
		echo "<input name='" . \esc_attr( $args['name'] ) . "' type='checkbox' value='1' " . \checked( $option, 1, false ) . ( $disabled ? ' disabled ' : ' ' ) . '/> ';

		if ( \array_key_exists( 'description', $args ) ) {
			echo '<label for="' . \esc_attr( $args['name'] ) . '">' . \esc_html( $args['description'] ) . '</label>';
		}
	}
}
