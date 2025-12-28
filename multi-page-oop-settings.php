<?php
/**
 * Plugin Name: Multi Page OOP Settings Plugin
 * Description: Simple multi settings page plugin using PHP OOP (Intern Practice).
 * Version: 1.0.0
 * Author: Muslim Khan
 * Text Domain: multi-page-oop-settings
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Multi_Page_OOP_Settings {

	private $text_option     = 'mp_text_option';
	private $feature_option  = 'mp_feature_option';

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
	}

	/**
	 * Register main menu & submenus
	 */
	public function register_menu() {

		add_menu_page(
			'Plugin Settings',
			'Plugin Settings',
			'manage_options',
			'mp-settings',
			array( $this, 'text_settings_page' ),
			'dashicons-admin-settings'
		);

		add_submenu_page(
			'mp-settings',
			'Text Settings',
			'Text Settings',
			'manage_options',
			'mp-text-settings',
			array( $this, 'text_settings_page' )
		);

		add_submenu_page(
			'mp-settings',
			'Feature Settings',
			'Feature Settings',
			'manage_options',
			'mp-feature-settings',
			array( $this, 'feature_settings_page' )
		);
	}

	/**
	 * Text Settings Page
	 */
	public function text_settings_page() {

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( isset( $_POST['mp_text_submit'] ) ) {
			check_admin_referer( 'mp_text_nonce' );

			$text_value = isset( $_POST['mp_text'] )
				? sanitize_text_field( $_POST['mp_text'] )
				: '';

			update_option( $this->text_option, $text_value );

			echo '<div class="updated notice is-dismissible"><p>Text saved.</p></div>';
		}

		$text_option = get_option( $this->text_option, '' );
		?>

		<div class="wrap">
			<h1>Text Settings</h1>

			<form method="post">
				<?php wp_nonce_field( 'mp_text_nonce' ); ?>

				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="mp_text">Custom Text</label>
						</th>
						<td>
							<input
								type="text"
								id="mp_text"
								name="mp_text"
								value="<?php echo esc_attr( $text_option ); ?>"
								class="regular-text"
							/>
						</td>
					</tr>
				</table>

				<?php submit_button( 'Save Text', 'primary', 'mp_text_submit' ); ?>
			</form>
		</div>

		<?php
	}

	/**
	 * Feature Settings Page
	 */
	public function feature_settings_page() {

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( isset( $_POST['mp_feature_submit'] ) ) {
			check_admin_referer( 'mp_feature_nonce' );

			$feature_value = isset( $_POST['mp_feature'] ) ? 'yes' : 'no';
			update_option( $this->feature_option, $feature_value );

			echo '<div class="updated notice is-dismissible"><p>Feature setting saved.</p></div>';
		}

		$feature_option = get_option( $this->feature_option, 'no' );
		?>

		<div class="wrap">
			<h1>Feature Settings</h1>

			<form method="post">
				<?php wp_nonce_field( 'mp_feature_nonce' ); ?>

				<table class="form-table">
					<tr>
						<th scope="row">Enable Feature</th>
						<td>
							<label>
								<input
									type="checkbox"
									name="mp_feature"
									<?php checked( $feature_option, 'yes' ); ?>
								/>
								Enable this feature
							</label>
						</td>
					</tr>
				</table>

				<?php submit_button( 'Save Feature', 'primary', 'mp_feature_submit' ); ?>
			</form>
		</div>

		<?php
	}
}

// Initialize
new Multi_Page_OOP_Settings();
