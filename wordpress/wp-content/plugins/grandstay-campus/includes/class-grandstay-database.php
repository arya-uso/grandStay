<?php
/** File purpose: install the plugin's MySQL tables and WordPress roles using WordPress database APIs. */
defined( 'ABSPATH' ) || exit;

/** Purpose: own schema installation and table-name helpers for GrandStay records. */
final class GrandStay_Database {
	/** Purpose: construct the prefixed bookings table name using the active WordPress site's prefix. */
	public static function bookings_table() { global $wpdb; return $wpdb->prefix . 'grandstay_bookings'; }
	/** Purpose: construct the prefixed service-requests table name. */
	public static function requests_table() { global $wpdb; return $wpdb->prefix . 'grandstay_requests'; }
	/** Purpose: construct the prefixed invoices table name. */
	public static function invoices_table() { global $wpdb; return $wpdb->prefix . 'grandstay_invoices'; }

	/** Purpose: create or update application tables and roles when the plugin is enabled. */
	public static function activate() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$collate = $wpdb->get_charset_collate();
		$bookings = self::bookings_table();
		$requests = self::requests_table();
		$invoices = self::invoices_table();
		$schema = "CREATE TABLE $bookings (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			user_id bigint(20) unsigned NOT NULL,
			service varchar(24) NOT NULL,
			title varchar(190) NOT NULL,
			start_date date NOT NULL,
			end_date date NOT NULL,
			guests smallint(5) unsigned NOT NULL DEFAULT 1,
			location varchar(190) NOT NULL DEFAULT '',
			status varchar(24) NOT NULL DEFAULT 'pending',
			amount_cents bigint(20) unsigned NOT NULL DEFAULT 0,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY user_status (user_id,status),
			KEY service_dates (service,start_date,end_date,status)
		) $collate;
		CREATE TABLE $requests (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			user_id bigint(20) unsigned NOT NULL,
			booking_id bigint(20) unsigned NULL,
			request_type varchar(24) NOT NULL,
			requested_for datetime NULL,
			payload longtext NOT NULL,
			status varchar(24) NOT NULL DEFAULT 'requested',
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY user_type (user_id,request_type),
			KEY booking_id (booking_id)
		) $collate;
		CREATE TABLE $invoices (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			booking_id bigint(20) unsigned NOT NULL,
			user_id bigint(20) unsigned NOT NULL,
			invoice_number varchar(32) NOT NULL,
			amount_cents bigint(20) unsigned NOT NULL DEFAULT 0,
			status varchar(24) NOT NULL DEFAULT 'unpaid',
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY invoice_number (invoice_number),
			KEY user_status (user_id,status),
			KEY booking_id (booking_id)
		) $collate;";
		dbDelta( $schema );
		add_role( 'grandstay_customer', 'GrandStay Customer', array( 'read' => true ) );
		add_role( 'grandstay_staff', 'GrandStay Staff', array( 'read' => true, 'grandstay_manage_campus' => true ) );
		update_option( 'grandstay_db_version', '1.0.0' );
	}
}
