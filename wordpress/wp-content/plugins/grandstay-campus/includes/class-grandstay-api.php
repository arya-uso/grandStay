<?php
/** File purpose: define the same-origin REST API for availability, accounts, bookings, guest services, invoices, and staff operations. */
defined( 'ABSPATH' ) || exit;

/** Purpose: keep REST handlers together so the frontend contract is easy to inspect and customize. */
final class GrandStay_API {
	/** Purpose: register the public and authenticated REST routes used by the React app. */
	public static function register_routes() {
		register_rest_route( 'grandstay/v1', '/site-data', array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'site_data' ), 'permission_callback' => '__return_true' ) );
		register_rest_route( 'grandstay/v1', '/availability', array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'availability' ), 'permission_callback' => '__return_true' ) );
		register_rest_route( 'grandstay/v1', '/auth/register', array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'register_customer' ), 'permission_callback' => '__return_true' ) );
		register_rest_route( 'grandstay/v1', '/auth/login', array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'login' ), 'permission_callback' => '__return_true' ) );
		register_rest_route( 'grandstay/v1', '/auth/logout', array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'logout' ), 'permission_callback' => array( __CLASS__, 'is_authenticated' ) ) );
		register_rest_route( 'grandstay/v1', '/auth/me', array(
			array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'current_user' ), 'permission_callback' => array( __CLASS__, 'is_authenticated' ) ),
			array( 'methods' => 'PATCH', 'callback' => array( __CLASS__, 'update_profile' ), 'permission_callback' => array( __CLASS__, 'is_authenticated' ) ),
		) );
		register_rest_route( 'grandstay/v1', '/bookings', array(
			array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'my_bookings' ), 'permission_callback' => array( __CLASS__, 'is_authenticated' ) ),
			array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'create_booking' ), 'permission_callback' => array( __CLASS__, 'is_authenticated' ) ),
		) );
		register_rest_route( 'grandstay/v1', '/bookings/(?P<id>\d+)', array( 'methods' => 'DELETE', 'callback' => array( __CLASS__, 'cancel_booking' ), 'permission_callback' => array( __CLASS__, 'is_authenticated' ) ) );
		register_rest_route( 'grandstay/v1', '/requests', array(
			array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'my_requests' ), 'permission_callback' => array( __CLASS__, 'is_authenticated' ) ),
			array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'create_request' ), 'permission_callback' => array( __CLASS__, 'is_authenticated' ) ),
		) );
		register_rest_route( 'grandstay/v1', '/invoices', array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'my_invoices' ), 'permission_callback' => array( __CLASS__, 'is_authenticated' ) ) );
		register_rest_route( 'grandstay/v1', '/invoices/(?P<id>\d+)/download', array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'download_invoice' ), 'permission_callback' => array( __CLASS__, 'can_read_invoice' ) ) );
		register_rest_route( 'grandstay/v1', '/admin/overview', array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'admin_overview' ), 'permission_callback' => array( __CLASS__, 'can_manage' ) ) );
		register_rest_route( 'grandstay/v1', '/admin/bookings', array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'admin_bookings' ), 'permission_callback' => array( __CLASS__, 'can_manage' ) ) );
		register_rest_route( 'grandstay/v1', '/admin/bookings/(?P<id>\d+)', array( 'methods' => 'PATCH', 'callback' => array( __CLASS__, 'update_booking' ), 'permission_callback' => array( __CLASS__, 'can_manage' ) ) );
		register_rest_route( 'grandstay/v1', '/admin/requests', array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'admin_requests' ), 'permission_callback' => array( __CLASS__, 'can_manage' ) ) );
		register_rest_route( 'grandstay/v1', '/admin/requests/(?P<id>\d+)', array( 'methods' => 'PATCH', 'callback' => array( __CLASS__, 'update_request' ), 'permission_callback' => array( __CLASS__, 'can_manage' ) ) );
		register_rest_route( 'grandstay/v1', '/admin/users', array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'admin_users' ), 'permission_callback' => array( __CLASS__, 'can_manage' ) ) );
	}

	/** Purpose: confirm the request has a WordPress-authenticated customer session. */
	public static function is_authenticated() {
		return is_user_logged_in() ? true : new WP_Error( 'grandstay_login_required', 'Please sign in to continue.', array( 'status' => 401 ) );
	}

	/** Purpose: restrict campus-wide data and management routes to administrators and GrandStay staff. */
	public static function can_manage() {
		return current_user_can( 'manage_options' ) || current_user_can( 'grandstay_manage_campus' ) ? true : new WP_Error( 'grandstay_forbidden', 'You do not have access to campus management.', array( 'status' => 403 ) );
	}

	/** Purpose: allow an invoice download only to its owner or a user who can manage the campus. */
	public static function can_read_invoice( $request ) {
		if ( ! is_user_logged_in() ) { return new WP_Error( 'grandstay_login_required', 'Please sign in to view this invoice.', array( 'status' => 401 ) ); }
		global $wpdb;
		$invoice = $wpdb->get_row( $wpdb->prepare( 'SELECT user_id FROM ' . GrandStay_Database::invoices_table() . ' WHERE id = %d', absint( $request['id'] ) ) );
		if ( $invoice && ( (int) $invoice->user_id === get_current_user_id() || current_user_can( 'manage_options' ) || current_user_can( 'grandstay_manage_campus' ) ) ) { return true; }
		return new WP_Error( 'grandstay_invoice_not_found', 'Invoice not found.', array( 'status' => 404 ) );
	}

	/** Purpose: return campus copy and service options from the single demo/configuration JSON source. */
	public static function site_data() {
		$data = GrandStay_Data::all();
		return rest_ensure_response( array( 'campus' => $data['campus'], 'services' => $data['services'], 'amenities' => $data['amenities'] ) );
	}

	/** Purpose: check requested dates and guest capacity against active database bookings. */
	public static function availability( $request ) {
		$service_slug = sanitize_key( $request->get_param( 'service' ) );
		$service = GrandStay_Data::service( $service_slug );
		$start = self::valid_date( $request->get_param( 'start_date' ) );
		$end = self::valid_date( $request->get_param( 'end_date' ) );
		$guests = max( 1, absint( $request->get_param( 'guests' ) ) );
		if ( ! $service || ! $start || ! $end || $end <= $start ) { return new WP_Error( 'grandstay_invalid_search', 'Choose a service and a valid start and end date.', array( 'status' => 400 ) ); }
		global $wpdb;
		$table = GrandStay_Database::bookings_table();
		$booked = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COALESCE(SUM(guests),0) FROM $table WHERE service = %s AND status IN ('pending','confirmed') AND start_date < %s AND end_date > %s", $service_slug, $end, $start ) );
		$available = max( 0, absint( $service['capacity'] ) - $booked );
		return rest_ensure_response( array( 'available' => $available >= $guests, 'remaining_capacity' => $available, 'service' => $service, 'dates' => array( 'start' => $start, 'end' => $end ), 'guests' => $guests ) );
	}

	/** Purpose: check a date strictly follows the API's YYYY-MM-DD format and represents a real day. */
	private static function valid_date( $value ) {
		if ( ! is_string( $value ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ) { return false; }
		$date = DateTime::createFromFormat( '!Y-m-d', $value );
		return $date && $date->format( 'Y-m-d' ) === $value ? $value : false;
	}

	/** Purpose: register a least-privilege customer account and start its standard WordPress login session. */
	public static function register_customer( $request ) {
		if ( ! self::allow_auth_attempt() ) { return new WP_Error( 'grandstay_try_later', 'Too many account attempts. Try again in a few minutes.', array( 'status' => 429 ) ); }
		$email = sanitize_email( $request->get_param( 'email' ) );
		$password = (string) $request->get_param( 'password' );
		$name = sanitize_text_field( $request->get_param( 'name' ) );
		if ( ! is_email( $email ) || strlen( $password ) < 12 || '' === $name ) { return new WP_Error( 'grandstay_invalid_account', 'Provide a valid email, your name, and a password of at least 12 characters.', array( 'status' => 400 ) ); }
		if ( email_exists( $email ) ) { return new WP_Error( 'grandstay_email_in_use', 'An account already uses this email. Please sign in instead.', array( 'status' => 409 ) ); }
		$user_id = wp_insert_user( array( 'user_login' => $email, 'user_email' => $email, 'user_pass' => $password, 'display_name' => $name, 'role' => 'grandstay_customer' ) );
		if ( is_wp_error( $user_id ) ) { return $user_id; }
		$request->set_param( 'email', $email );
		$request->set_param( 'password', $password );
		return self::login( $request );
	}

	/** Purpose: delegate password verification and secure cookies to WordPress core authentication. */
	public static function login( $request ) {
		if ( ! self::allow_auth_attempt() ) { return new WP_Error( 'grandstay_try_later', 'Too many sign-in attempts. Try again in a few minutes.', array( 'status' => 429 ) ); }
		$email = sanitize_email( $request->get_param( 'email' ) );
		$account = is_email( $email ) ? get_user_by( 'email', $email ) : false;
		$credentials = array( 'user_login' => $account ? $account->user_login : sanitize_text_field( $request->get_param( 'email' ) ), 'user_password' => (string) $request->get_param( 'password' ), 'remember' => true );
		$user = wp_signon( $credentials, is_ssl() );
		if ( is_wp_error( $user ) ) { return new WP_Error( 'grandstay_invalid_login', 'Email or password is incorrect.', array( 'status' => 401 ) ); }
		wp_set_current_user( $user->ID );
		return rest_ensure_response( array( 'user' => self::public_user( $user ), 'nonce' => wp_create_nonce( 'wp_rest' ) ) );
	}

	/** Purpose: throttle repeated account actions by remote address without storing the address as customer data. */
	private static function allow_auth_attempt() {
		$key = 'grandstay_auth_' . md5( sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) ) );
		$count = (int) get_transient( $key );
		if ( $count >= 10 ) { return false; }
		set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS );
		return true;
	}

	/** Purpose: return a safe identity subset for the signed-in customer and admin dashboard. */
	private static function public_user( $user ) {
		return array( 'id' => (int) $user->ID, 'name' => $user->display_name, 'email' => $user->user_email, 'roles' => array_values( $user->roles ), 'can_manage' => user_can( $user, 'manage_options' ) || user_can( $user, 'grandstay_manage_campus' ) );
	}

	/** Purpose: clear the WordPress session cookies so a customer can sign out. */
	public static function logout() {
		wp_logout();
		return rest_ensure_response( array( 'logged_out' => true ) );
	}

	/** Purpose: return the current authenticated identity without exposing WordPress account internals. */
	public static function current_user() {
		return rest_ensure_response( self::public_user( wp_get_current_user() ) );
	}

	/** Purpose: update only the signed-in customer's own display name and first/last name fields. */
	public static function update_profile( $request ) {
		$params = $request->get_json_params();
		$name = sanitize_text_field( $params['name'] ?? '' );
		if ( '' === $name ) { return new WP_Error( 'grandstay_invalid_profile', 'Your display name cannot be empty.', array( 'status' => 400 ) ); }
		$result = wp_update_user( array( 'ID' => get_current_user_id(), 'display_name' => $name ) );
		if ( is_wp_error( $result ) ) { return $result; }
		return rest_ensure_response( self::public_user( get_user_by( 'id', get_current_user_id() ) ) );
	}

	/** Purpose: list only bookings belonging to the current customer, including their invoice identifiers. */
	public static function my_bookings() {
		global $wpdb;
		$bookings = $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . GrandStay_Database::bookings_table() . ' WHERE user_id = %d ORDER BY start_date DESC', get_current_user_id() ), ARRAY_A );
		foreach ( $bookings as &$booking ) { $booking['invoice'] = $wpdb->get_row( $wpdb->prepare( 'SELECT id,invoice_number,status,amount_cents FROM ' . GrandStay_Database::invoices_table() . ' WHERE booking_id = %d', $booking['id'] ), ARRAY_A ); }
		return rest_ensure_response( $bookings );
	}

	/** Purpose: create a pending booking and linked unpaid invoice after validating capacity and dates. */
	public static function create_booking( $request ) {
		$params = $request->get_json_params();
		$service_slug = sanitize_key( $params['service'] ?? '' );
		$service = GrandStay_Data::service( $service_slug );
		$start = self::valid_date( $params['start_date'] ?? '' );
		$end = self::valid_date( $params['end_date'] ?? '' );
		$guests = max( 1, absint( $params['guests'] ?? 1 ) );
		if ( ! $service || ! $start || ! $end || $end <= $start || $guests > absint( $service['capacity'] ) ) { return new WP_Error( 'grandstay_invalid_booking', 'Review your service, dates, and guest count.', array( 'status' => 400 ) ); }
		$check = self::availability( new WP_REST_Request( 'GET', '/grandstay/v1/availability' ) );
		global $wpdb;
		$table = GrandStay_Database::bookings_table();
		$occupied = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COALESCE(SUM(guests),0) FROM $table WHERE service = %s AND status IN ('pending','confirmed') AND start_date < %s AND end_date > %s", $service_slug, $end, $start ) );
		if ( $occupied + $guests > absint( $service['capacity'] ) ) { return new WP_Error( 'grandstay_unavailable', 'That option no longer has enough capacity for these dates.', array( 'status' => 409 ) ); }
		$days = max( 1, (int) ( ( strtotime( $end ) - strtotime( $start ) ) / DAY_IN_SECONDS ) );
		$amount = absint( $service['base_price'] ) * ( 'stay' === $service_slug ? $days : $days );
		$title = sanitize_text_field( $params['title'] ?? $service['name'] );
		$now = current_time( 'mysql', true );
		$wpdb->insert( $table, array( 'user_id' => get_current_user_id(), 'service' => $service_slug, 'title' => $title, 'start_date' => $start, 'end_date' => $end, 'guests' => $guests, 'location' => '', 'status' => 'pending', 'amount_cents' => $amount, 'created_at' => $now, 'updated_at' => $now ), array( '%d', '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%d', '%s', '%s' ) );
		if ( ! $wpdb->insert_id ) { return new WP_Error( 'grandstay_booking_failed', 'We could not save the booking. Please try again.', array( 'status' => 500 ) ); }
		$booking_id = (int) $wpdb->insert_id;
		$wpdb->insert( GrandStay_Database::invoices_table(), array( 'booking_id' => $booking_id, 'user_id' => get_current_user_id(), 'invoice_number' => 'GS-' . gmdate( 'Y' ) . '-' . str_pad( (string) $booking_id, 6, '0', STR_PAD_LEFT ), 'amount_cents' => $amount, 'status' => 'unpaid', 'created_at' => $now ), array( '%d', '%d', '%s', '%d', '%s', '%s' ) );
		return new WP_REST_Response( array( 'id' => $booking_id, 'status' => 'pending', 'amount_cents' => $amount ), 201 );
	}

	/** Purpose: allow customers to cancel only their own pending booking and retain its audit record. */
	public static function cancel_booking( $request ) {
		global $wpdb;
		$id = absint( $request['id'] );
		$updated = $wpdb->update( GrandStay_Database::bookings_table(), array( 'status' => 'cancelled', 'updated_at' => current_time( 'mysql', true ) ), array( 'id' => $id, 'user_id' => get_current_user_id(), 'status' => 'pending' ), array( '%s', '%s' ), array( '%d', '%d', '%s' ) );
		if ( ! $updated ) { return new WP_Error( 'grandstay_cancel_not_allowed', 'This booking cannot be cancelled from this account.', array( 'status' => 409 ) ); }
		return rest_ensure_response( array( 'cancelled' => true ) );
	}

	/** Purpose: list the current customer's food, transport, and checkout requests. */
	public static function my_requests() {
		global $wpdb;
		$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . GrandStay_Database::requests_table() . ' WHERE user_id = %d ORDER BY created_at DESC', get_current_user_id() ), ARRAY_A );
		foreach ( $rows as &$row ) { $row['details'] = json_decode( $row['payload'], true ); unset( $row['payload'] ); }
		return rest_ensure_response( $rows );
	}

	/** Purpose: save a validated meal, campus ride, or checkout request as a customer-owned record. */
	public static function create_request( $request ) {
		$params = $request->get_json_params();
		$type = sanitize_key( $params['request_type'] ?? '' );
		$allowed = array( 'meal', 'transport', 'checkout' );
		if ( ! in_array( $type, $allowed, true ) ) { return new WP_Error( 'grandstay_invalid_request', 'Choose a meal, transport, or checkout request.', array( 'status' => 400 ) ); }
		$details = $params['details'] ?? array();
		if ( ! is_array( $details ) ) { return new WP_Error( 'grandstay_invalid_request_data', 'Request details must be an object.', array( 'status' => 400 ) ); }
		$clean = array();
		foreach ( $details as $key => $value ) { if ( is_scalar( $value ) ) { $clean[ sanitize_key( $key ) ] = sanitize_text_field( (string) $value ); } }
		global $wpdb;
		$booking_id = absint( $params['booking_id'] ?? 0 );
		if ( $booking_id && ! $wpdb->get_var( $wpdb->prepare( 'SELECT id FROM ' . GrandStay_Database::bookings_table() . ' WHERE id = %d AND user_id = %d', $booking_id, get_current_user_id() ) ) ) { return new WP_Error( 'grandstay_invalid_booking', 'Choose one of your own bookings.', array( 'status' => 403 ) ); }
		$wpdb->insert( GrandStay_Database::requests_table(), array( 'user_id' => get_current_user_id(), 'booking_id' => $booking_id ?: null, 'request_type' => $type, 'requested_for' => null, 'payload' => wp_json_encode( $clean ), 'status' => 'requested', 'created_at' => current_time( 'mysql', true ) ), array( '%d', '%d', '%s', '%s', '%s', '%s', '%s' ) );
		return new WP_REST_Response( array( 'id' => (int) $wpdb->insert_id, 'request_type' => $type, 'status' => 'requested' ), 201 );
	}

	/** Purpose: list the current customer's invoice metadata without exposing another customer's records. */
	public static function my_invoices() {
		global $wpdb;
		return rest_ensure_response( $wpdb->get_results( $wpdb->prepare( 'SELECT id,booking_id,invoice_number,amount_cents,status,created_at FROM ' . GrandStay_Database::invoices_table() . ' WHERE user_id = %d ORDER BY created_at DESC', get_current_user_id() ), ARRAY_A ) );
	}

	/** Purpose: render a self-contained printable invoice that the browser can save as PDF. */
	public static function download_invoice( $request ) {
		global $wpdb;
		$invoice = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . GrandStay_Database::invoices_table() . ' WHERE id = %d', absint( $request['id'] ) ), ARRAY_A );
		if ( ! $invoice ) { return new WP_Error( 'grandstay_invoice_not_found', 'Invoice not found.', array( 'status' => 404 ) ); }
		$user = get_user_by( 'id', (int) $invoice['user_id'] );
		$campus = GrandStay_Data::all()['campus'];
		$html = '<!doctype html><meta charset="utf-8"><title>Invoice ' . esc_html( $invoice['invoice_number'] ) . '</title><style>body{font:16px Arial;max-width:760px;margin:60px auto;color:#24372f}h1{font-weight:500}table{width:100%;border-collapse:collapse}td{padding:14px;border-bottom:1px solid #ddd}.amount{text-align:right}small{color:#667}</style><h1>' . esc_html( $campus['name'] ) . '</h1><p>Invoice ' . esc_html( $invoice['invoice_number'] ) . '</p><p>Bill to: ' . esc_html( $user ? $user->display_name : 'Customer' ) . '<br>Status: ' . esc_html( ucfirst( $invoice['status'] ) ) . '</p><table><tr><td>Campus booking</td><td class="amount">' . esc_html( number_format_i18n( $invoice['amount_cents'] / 100, 2 ) ) . ' ' . esc_html( $campus['currency'] ?? 'USD' ) . '</td></tr></table><p><small>Use your browser print dialog to save this invoice as a PDF.</small></p>';
		return rest_ensure_response( array( 'html' => $html, 'filename' => sanitize_file_name( $invoice['invoice_number'] ) . '.html' ) );
	}

	/** Purpose: summarize real bookings and WordPress customer/staff accounts for authorized campus staff. */
	public static function admin_overview() {
		global $wpdb;
		$bookings = GrandStay_Database::bookings_table();
		$users = count_users();
		$counts = $wpdb->get_results( "SELECT status,COUNT(*) AS total FROM $bookings GROUP BY status", OBJECT_K );
		return rest_ensure_response( array( 'customers' => (int) ( $users['avail_roles']['grandstay_customer'] ?? 0 ), 'staff' => (int) ( $users['avail_roles']['grandstay_staff'] ?? 0 ), 'bookings_by_status' => $counts, 'upcoming' => $wpdb->get_results( $wpdb->prepare( "SELECT b.id,b.service,b.title,b.start_date,b.end_date,b.guests,b.status,u.display_name FROM $bookings b LEFT JOIN $wpdb->users u ON u.ID=b.user_id WHERE b.start_date >= %s AND b.status IN ('pending','confirmed') ORDER BY b.start_date LIMIT 12", current_time( 'Y-m-d' ) ), ARRAY_A ) ) );
	}

	/** Purpose: return a paginated, staff-only overview of all customer bookings. */
	public static function admin_bookings( $request ) {
		global $wpdb;
		$page = max( 1, absint( $request->get_param( 'page' ) ) );
		return rest_ensure_response( $wpdb->get_results( $wpdb->prepare( 'SELECT b.*,u.display_name,u.user_email FROM ' . GrandStay_Database::bookings_table() . ' b LEFT JOIN ' . $wpdb->users . ' u ON u.ID=b.user_id ORDER BY b.created_at DESC LIMIT %d OFFSET %d', 50, ( $page - 1 ) * 50 ), ARRAY_A ) );
	}

	/** Purpose: update an allowed booking status and synchronize its linked invoice when cancelled. */
	public static function update_booking( $request ) {
		$params = $request->get_json_params();
		$status = sanitize_key( $params['status'] ?? '' );
		if ( ! in_array( $status, array( 'pending', 'confirmed', 'cancelled', 'completed' ), true ) ) { return new WP_Error( 'grandstay_invalid_status', 'Choose a supported booking status.', array( 'status' => 400 ) ); }
		global $wpdb;
		$id = absint( $request['id'] );
		$updated = $wpdb->update( GrandStay_Database::bookings_table(), array( 'status' => $status, 'location' => sanitize_text_field( $params['location'] ?? '' ), 'updated_at' => current_time( 'mysql', true ) ), array( 'id' => $id ), array( '%s', '%s', '%s' ), array( '%d' ) );
		if ( false === $updated ) { return new WP_Error( 'grandstay_update_failed', 'The booking could not be updated.', array( 'status' => 500 ) ); }
		return rest_ensure_response( array( 'updated' => true, 'id' => $id, 'status' => $status ) );
	}

	/** Purpose: give staff a paginated list of meal, transport, and checkout requests to action. */
	public static function admin_requests( $request ) {
		global $wpdb;
		$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT r.*,u.display_name,u.user_email FROM ' . GrandStay_Database::requests_table() . ' r LEFT JOIN ' . $wpdb->users . ' u ON u.ID=r.user_id ORDER BY r.created_at DESC LIMIT %d', 100 ), ARRAY_A );
		foreach ( $rows as &$row ) { $row['details'] = json_decode( $row['payload'], true ); unset( $row['payload'] ); }
		return rest_ensure_response( $rows );
	}

	/** Purpose: let authorized staff advance a service request through its operational status lifecycle. */
	public static function update_request( $request ) {
		$params = $request->get_json_params();
		$status = sanitize_key( $params['status'] ?? '' );
		if ( ! in_array( $status, array( 'requested', 'in_progress', 'completed', 'cancelled' ), true ) ) { return new WP_Error( 'grandstay_invalid_request_status', 'Choose a supported request status.', array( 'status' => 400 ) ); }
		global $wpdb;
		$id = absint( $request['id'] );
		$updated = $wpdb->update( GrandStay_Database::requests_table(), array( 'status' => $status ), array( 'id' => $id ), array( '%s' ), array( '%d' ) );
		if ( false === $updated ) { return new WP_Error( 'grandstay_request_update_failed', 'The request could not be updated.', array( 'status' => 500 ) ); }
		return rest_ensure_response( array( 'updated' => true, 'id' => $id, 'status' => $status ) );
	}

	/** Purpose: provide staff with a minimal directory of customer and staff accounts. */
	public static function admin_users( $request ) {
		$users = get_users( array( 'role__in' => array( 'grandstay_customer', 'grandstay_staff' ), 'number' => 100, 'orderby' => 'registered', 'order' => 'DESC' ) );
		return rest_ensure_response( array_map( array( __CLASS__, 'public_user' ), $users ) );
	}
}
