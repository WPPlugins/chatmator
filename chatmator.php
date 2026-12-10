<?php
/**
 * Plugin Name:       Chatmator
 * Plugin URI:        https://chatmator.com/wordpress-live-chat
 * Description:       Adds the Chatmator live chat widget, with an optional AI assistant, to every page of your site. Reply from the web or the iOS and Android apps.
 * Version:           1.2.0
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            Chatmator
 * Author URI:        https://chatmator.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       chatmator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * The Chatmator dashboard's "Download WordPress plugin" button fills these in, so
 * that download works right after activation. The WordPress.org version leaves
 * them as placeholders: the owner pastes their Site ID under Settings → Chatmator.
 * On activation, filled-in values are saved as settings, so plugin updates keep them.
 */
define( 'CHATMATOR_DEFAULT_SITE_ID', '__CHATMATOR_SITE_ID__' );
define( 'CHATMATOR_DEFAULT_SCRIPT_URL', '__CHATMATOR_SCRIPT_URL__' );

/** Chatmator's widget, used when no other script URL is set. */
define( 'CHATMATOR_WIDGET_URL', 'https://app.chatmator.com/widget/widget.js' );
define( 'CHATMATOR_SIGNUP_URL', 'https://app.chatmator.com/' );

/** True if a build-time placeholder was never replaced. */
function chatmator_is_placeholder( $value ) {
	return 0 === strpos( $value, '__CHATMATOR_' );
}

function chatmator_site_id() {
	$id = get_option( 'chatmator_site_id', '' );
	if ( '' === $id && ! chatmator_is_placeholder( CHATMATOR_DEFAULT_SITE_ID ) ) {
		$id = CHATMATOR_DEFAULT_SITE_ID;
	}
	return preg_replace( '/[^A-Za-z0-9]/', '', (string) $id );
}

function chatmator_script_url() {
	$url = get_option( 'chatmator_script_url', '' );
	if ( '' === $url && ! chatmator_is_placeholder( CHATMATOR_DEFAULT_SCRIPT_URL ) ) {
		$url = CHATMATOR_DEFAULT_SCRIPT_URL;
	}
	if ( '' === $url ) {
		$url = CHATMATOR_WIDGET_URL;
	}
	return esc_url_raw( (string) $url );
}

/**
 * Saves the values built into a dashboard download as settings, so they survive
 * an update to the WordPress.org version (which has no values built in).
 */
function chatmator_save_built_in_values() {
	if ( '' === get_option( 'chatmator_site_id', '' ) && ! chatmator_is_placeholder( CHATMATOR_DEFAULT_SITE_ID ) ) {
		update_option( 'chatmator_site_id', CHATMATOR_DEFAULT_SITE_ID );
	}
	if (
		'' === get_option( 'chatmator_script_url', '' )
		&& ! chatmator_is_placeholder( CHATMATOR_DEFAULT_SCRIPT_URL )
		&& CHATMATOR_WIDGET_URL !== CHATMATOR_DEFAULT_SCRIPT_URL
	) {
		update_option( 'chatmator_script_url', CHATMATOR_DEFAULT_SCRIPT_URL );
	}
}

/* ------------------------------------------------------------------ front end */

add_action( 'wp_enqueue_scripts', 'chatmator_enqueue_widget' );

function chatmator_enqueue_widget() {
	$site_id    = chatmator_site_id();
	$script_url = chatmator_script_url();
	if ( '' === $site_id || '' === $script_url || '1' !== get_option( 'chatmator_enabled', '1' ) ) {
		return;
	}

	// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- the widget is versioned and cached by Chatmator's server; ?ver= would only split the cache.
	wp_enqueue_script( 'chatmator-widget', $script_url, array(), null, array( 'in_footer' => true, 'strategy' => 'async' ) );

	// Fallback config, used if a caching/minify plugin strips the data attribute
	// or rewrites the script tag.
	$config = array(
		'siteId'    => $site_id,
		'scriptUrl' => $script_url,
	);

	// Optional (Chatmator Pro): identify logged-in WordPress users so they see the
	// same chats on every device. null tells the widget nobody is logged in.
	$secret = (string) get_option( 'chatmator_identity_secret', '' );
	if ( '' !== $secret ) {
		$config['user'] = null;
		if ( is_user_logged_in() ) {
			$user           = wp_get_current_user();
			$user_id        = 'wp_' . $user->ID;
			$config['user'] = array(
				'userId'   => $user_id,
				'userHash' => hash_hmac( 'sha256', $user_id, $secret ),
				'email'    => $user->user_email,
				'name'     => $user->display_name,
			);
		}
	}

	wp_add_inline_script( 'chatmator-widget', 'window.ChatmatorConfig = ' . wp_json_encode( $config ) . ';', 'before' );
}

add_filter( 'script_loader_tag', 'chatmator_add_site_id_attribute', 10, 2 );

function chatmator_add_site_id_attribute( $tag, $handle ) {
	if ( 'chatmator-widget' !== $handle ) {
		return $tag;
	}
	return str_replace( ' src=', ' data-site-id="' . esc_attr( chatmator_site_id() ) . '" src=', $tag );
}

/* ---------------------------------------------------------------- page caches */

/*
 * Caching plugins keep serving pages saved before the widget was added, so
 * logged-out visitors wouldn't see it. Clear them whenever the widget appears,
 * disappears or changes.
 */
function chatmator_purge_page_caches() {
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- triggers that cache plugin's own purge hook.
	do_action( 'litespeed_purge_all' );                     // LiteSpeed Cache.
	if ( function_exists( 'rocket_clean_domain' ) ) {       // WP Rocket.
		rocket_clean_domain();
	}
	if ( function_exists( 'w3tc_flush_all' ) ) {            // W3 Total Cache.
		w3tc_flush_all();
	}
	if ( function_exists( 'wp_cache_clear_cache' ) ) {      // WP Super Cache.
		wp_cache_clear_cache();
	}
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) { // SiteGround Optimizer.
		sg_cachepress_purge_cache();
	}
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- triggers that cache plugin's own purge hook.
	do_action( 'breeze_clear_all_cache' );                  // Breeze (Cloudways).
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- triggers that cache plugin's own purge hook.
	do_action( 'wpo_cache_flush' );                         // WP-Optimize.
	if ( class_exists( 'autoptimizeCache' ) ) {             // Autoptimize.
		autoptimizeCache::clearall();
	}
}

function chatmator_activate() {
	chatmator_save_built_in_values();
	chatmator_purge_page_caches();
}

register_activation_hook( __FILE__, 'chatmator_activate' );
register_deactivation_hook( __FILE__, 'chatmator_purge_page_caches' );
add_action( 'update_option_chatmator_site_id', 'chatmator_purge_page_caches' );
add_action( 'update_option_chatmator_identity_secret', 'chatmator_purge_page_caches' );
add_action( 'update_option_chatmator_enabled', 'chatmator_purge_page_caches' );
add_action( 'update_option_chatmator_script_url', 'chatmator_purge_page_caches' );
add_action( 'add_option_chatmator_site_id', 'chatmator_purge_page_caches' );

/* ------------------------------------------------------------------- settings */

add_action( 'admin_init', 'chatmator_register_settings' );

function chatmator_register_settings() {
	// Dashboard downloads updated in place (no activation hook): keep their values.
	chatmator_save_built_in_values();

	register_setting(
		'chatmator',
		'chatmator_site_id',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'chatmator_sanitize_site_id',
			'default'           => '',
		)
	);
	register_setting(
		'chatmator',
		'chatmator_script_url',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'esc_url_raw',
			'default'           => '',
		)
	);
	register_setting(
		'chatmator',
		'chatmator_identity_secret',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'chatmator_sanitize_secret',
			'default'           => '',
		)
	);
	register_setting(
		'chatmator',
		'chatmator_enabled',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'chatmator_sanitize_enabled',
			'default'           => '1',
		)
	);
}

function chatmator_sanitize_site_id( $value ) {
	return preg_replace( '/[^A-Za-z0-9]/', '', (string) $value );
}

function chatmator_sanitize_secret( $value ) {
	return preg_replace( '/[^a-f0-9]/', '', strtolower( (string) $value ) );
}

function chatmator_sanitize_enabled( $value ) {
	return $value ? '1' : '0';
}

add_action( 'admin_menu', 'chatmator_admin_menu' );

function chatmator_admin_menu() {
	add_options_page(
		__( 'Chatmator Live Chat', 'chatmator' ),
		__( 'Chatmator', 'chatmator' ),
		'manage_options',
		'chatmator',
		'chatmator_settings_page'
	);
}

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'chatmator_action_links' );

function chatmator_action_links( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=chatmator' ) ) . '">' . esc_html__( 'Settings', 'chatmator' ) . '</a>' );
	return $links;
}

/** A reminder on the Plugins screen until a Site ID is set. */
add_action( 'admin_notices', 'chatmator_setup_notice' );

function chatmator_setup_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'plugins' !== $screen->id || ! current_user_can( 'manage_options' ) || '' !== chatmator_site_id() ) {
		return;
	}
	printf(
		'<div class="notice notice-info"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
		esc_html__( 'Chatmator is almost ready: add your Site ID to show the chat on your site.', 'chatmator' ),
		esc_url( admin_url( 'options-general.php?page=chatmator' ) ),
		esc_html__( 'Set it up', 'chatmator' )
	);
}

function chatmator_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$site_id = chatmator_site_id();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Chatmator Live Chat', 'chatmator' ); ?></h1>
		<?php if ( '' === $site_id ) : ?>
			<div class="notice notice-info inline">
				<p><strong><?php esc_html_e( 'Connect your Chatmator account in three steps:', 'chatmator' ); ?></strong></p>
				<ol>
					<li>
						<?php
						printf(
							/* translators: %s: link to create a Chatmator account */
							esc_html__( 'Sign in or create a free account at %s and add your website.', 'chatmator' ),
							'<a href="' . esc_url( CHATMATOR_SIGNUP_URL ) . '" target="_blank" rel="noopener noreferrer">app.chatmator.com</a>'
						);
						?>
					</li>
					<li><?php esc_html_e( 'Open your website\'s Install tab and copy its Site ID.', 'chatmator' ); ?></li>
					<li><?php esc_html_e( 'Paste it below and click Save Changes.', 'chatmator' ); ?></li>
				</ol>
			</div>
		<?php elseif ( '1' === get_option( 'chatmator_enabled', '1' ) ) : ?>
			<div class="notice notice-success inline"><p><?php esc_html_e( 'The chat widget is on. Visit your site to see the chat bubble, and reply from app.chatmator.com or the Chatmator mobile app.', 'chatmator' ); ?></p></div>
		<?php else : ?>
			<div class="notice notice-warning inline"><p><?php esc_html_e( 'The chat widget is turned off.', 'chatmator' ); ?></p></div>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'chatmator' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="chatmator_site_id"><?php esc_html_e( 'Site ID', 'chatmator' ); ?></label></th>
					<td>
						<input type="text" class="regular-text code" id="chatmator_site_id" name="chatmator_site_id"
							value="<?php echo esc_attr( $site_id ); ?>" />
						<p class="description"><?php esc_html_e( 'From the Install tab of your website in the Chatmator dashboard.', 'chatmator' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="chatmator_enabled"><?php esc_html_e( 'Show chat widget', 'chatmator' ); ?></label></th>
					<td><input type="checkbox" id="chatmator_enabled" name="chatmator_enabled" value="1" <?php checked( get_option( 'chatmator_enabled', '1' ), '1' ); ?> /></td>
				</tr>
				<tr>
					<th scope="row"><label for="chatmator_identity_secret"><?php esc_html_e( 'Identity secret (optional)', 'chatmator' ); ?></label></th>
					<td>
						<input type="password" class="regular-text code" id="chatmator_identity_secret" name="chatmator_identity_secret" autocomplete="off"
							value="<?php echo esc_attr( get_option( 'chatmator_identity_secret', '' ) ); ?>" />
						<p class="description"><?php esc_html_e( 'From Chatmator → Settings → Logged-in users (Chatmator Pro). Logged-in customers then see the same conversations on every device, and your team sees who they are.', 'chatmator' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="chatmator_script_url"><?php esc_html_e( 'Widget script URL (advanced)', 'chatmator' ); ?></label></th>
					<td>
						<input type="url" class="regular-text code" id="chatmator_script_url" name="chatmator_script_url"
							value="<?php echo esc_attr( get_option( 'chatmator_script_url', '' ) ); ?>"
							placeholder="<?php echo esc_attr( CHATMATOR_WIDGET_URL ); ?>" />
						<p class="description"><?php esc_html_e( 'Leave empty. Only change this if Chatmator support asks you to.', 'chatmator' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

register_uninstall_hook( __FILE__, 'chatmator_uninstall' );

function chatmator_uninstall() {
	delete_option( 'chatmator_site_id' );
	delete_option( 'chatmator_script_url' );
	delete_option( 'chatmator_enabled' );
	delete_option( 'chatmator_identity_secret' );
}
