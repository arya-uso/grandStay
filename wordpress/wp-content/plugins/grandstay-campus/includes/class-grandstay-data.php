<?php
/** File purpose: read the central demo-data JSON and expose safe defaults when a host omits that file. */
defined( 'ABSPATH' ) || exit;

/** Purpose: keep demonstration content in one editable JSON source for both the app and API. */
final class GrandStay_Data {
	/** Purpose: load the shared demo dataset, falling back to documented minimal values if unavailable. */
	public static function all() {
		$paths = array(
			__DIR__ . '/../data/demo-data.json',
			WP_CONTENT_DIR . '/grandstay-data/demo-data.json',
		);
		foreach ( $paths as $path ) {
			if ( is_readable( $path ) ) {
				$data = json_decode( file_get_contents( $path ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
				if ( is_array( $data ) ) {
					return $data;
				}
			}
		}
		return array(
			'campus' => array( 'name' => 'GrandStay Campus', 'tagline' => 'A better stay starts here.', 'contact_email' => get_option( 'admin_email' ), 'currency' => 'USD', 'timezone' => 'UTC' ),
			'services' => array(),
			'amenities' => array(),
			'sample_bookings' => array(),
			'sample_admin_metrics' => array(),
		);
	}

	/** Purpose: retrieve one configured service by its public slug for validation and pricing. */
	public static function service( $slug ) {
		$data = self::all();
		foreach ( $data['services'] as $service ) {
			if ( isset( $service['slug'] ) && $slug === $service['slug'] && ! empty( $service['active'] ) ) {
				return $service;
			}
		}
		return null;
	}
}
