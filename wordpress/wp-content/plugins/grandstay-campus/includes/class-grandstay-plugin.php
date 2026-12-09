<?php
/** File purpose: connect plugin services, register the React mount shortcode, and load the built frontend bundle. */
defined( 'ABSPATH' ) || exit;

/** Purpose: provide the WordPress integration points used by the customer-facing GrandStay app. */
final class GrandStay_Plugin {
	/** Purpose: register REST routes and frontend integration once WordPress is ready. */
	public static function init() {
		add_action( 'rest_api_init', array( 'GrandStay_API', 'register_routes' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
		add_filter( 'script_loader_tag', array( __CLASS__, 'module_script_tag' ), 10, 2 );
		add_shortcode( 'grandstay', array( __CLASS__, 'render_app' ) );
	}

	/** Purpose: enqueue the Vite production bundle and expose same-origin REST configuration to React. */
	public static function register_assets() {
		if ( is_singular() ) {
			global $post;
			if ( ! $post || ! has_shortcode( $post->post_content, 'grandstay' ) ) { return; }
		}
		$manifest_path = dirname( __DIR__ ) . '/assets/build/.vite/manifest.json';
		if ( ! is_readable( $manifest_path ) ) { return; }
		$manifest = json_decode( file_get_contents( $manifest_path ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$entry = $manifest['src/main.jsx'] ?? null;
		if ( ! is_array( $entry ) || empty( $entry['file'] ) ) { return; }
		$base = plugin_dir_url( dirname( __DIR__ ) . '/grandstay-campus.php' ) . 'assets/build/';
		wp_enqueue_script( 'grandstay-app', $base . $entry['file'], array(), '1.0.0', true );
		if ( ! empty( $entry['css'] ) ) {
			foreach ( $entry['css'] as $index => $css_file ) { wp_enqueue_style( 'grandstay-app-' . $index, $base . $css_file, array(), '1.0.0' ); }
		}
		wp_script_add_data( 'grandstay-app', 'type', 'module' );
		$config = array(
			'apiUrl' => esc_url_raw( rest_url( 'grandstay/v1' ) ),
			'nonce' => is_user_logged_in() ? wp_create_nonce( 'wp_rest' ) : '',
			'loggedIn' => is_user_logged_in(),
			'siteUrl' => esc_url_raw( home_url( '/' ) ),
		);
		wp_add_inline_script( 'grandstay-app', 'window.GrandStayConfig = ' . wp_json_encode( $config ) . ';', 'before' );
	}

	/** Purpose: output a predictable React root and let customers place the app in any WordPress page. */
	public static function render_app() {
		wp_enqueue_script( 'grandstay-app' );
		return '<div id="grandstay-root" class="grandstay-app" aria-live="polite"></div>';
	}

	/** Purpose: mark the Vite ES module bundle as a browser module on WordPress versions without module enqueue helpers. */
	public static function module_script_tag( $tag, $handle ) {
		if ( 'grandstay-app' !== $handle ) { return $tag; }
		if ( false !== strpos( $tag, 'type=' ) ) { return $tag; }
		return str_replace( '<script ', '<script type="module" ', $tag );
	}
}
