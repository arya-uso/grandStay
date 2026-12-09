// File purpose: centralize same-origin REST calls so authentication and error handling are consistent across every screen.

/** Purpose: read WordPress-provided API settings and retain a local fallback for frontend development. */
export function getApiConfig() {
  return window.GrandStayConfig || { apiUrl: `${window.location.origin}/wp-json/grandstay/v1`, nonce: '', loggedIn: false }
}

/** Purpose: call a GrandStay REST endpoint with WordPress cookies and the REST nonce when one is available. */
export async function apiRequest(path, options = {}) {
  const config = getApiConfig()
  const headers = { Accept: 'application/json', ...(options.body ? { 'Content-Type': 'application/json' } : {}), ...(config.nonce ? { 'X-WP-Nonce': config.nonce } : {}), ...options.headers }
  const response = await fetch(`${config.apiUrl}${path}`, { ...options, headers, credentials: 'same-origin' })
  const contentType = response.headers.get('content-type') || ''
  const payload = contentType.includes('application/json') ? await response.json() : await response.text()
  if (!response.ok) throw new Error(payload?.message || `Request failed (${response.status})`)
  return payload
}

/** Purpose: request an availability result for a service and date range without requiring an account. */
export function checkAvailability({ service, startDate, endDate, guests }) {
  const query = new URLSearchParams({ service, start_date: startDate, end_date: endDate, guests: String(guests) })
  return apiRequest(`/availability?${query}`)
}

/** Purpose: sign in with WordPress authentication and return its refreshed REST nonce for future writes. */
export async function signIn(email, password) {
  const result = await apiRequest('/auth/login', { method: 'POST', body: JSON.stringify({ email, password }) })
  window.GrandStayConfig = { ...getApiConfig(), nonce: result.nonce, loggedIn: true }
  return result.user
}

/** Purpose: create a WordPress customer account and immediately establish its authenticated session. */
export async function createAccount({ name, email, password }) {
  const result = await apiRequest('/auth/register', { method: 'POST', body: JSON.stringify({ name, email, password }) })
  window.GrandStayConfig = { ...getApiConfig(), nonce: result.nonce, loggedIn: true }
  return result.user
}

/** Purpose: load the signed-in customer's safe profile summary from WordPress. */
export function getCurrentUser() {
  return apiRequest('/auth/me')
}

/** Purpose: clear the WordPress authentication session and prevent later requests from reusing its nonce. */
export async function signOut() {
  const result = await apiRequest('/auth/logout', { method: 'POST', body: JSON.stringify({}) })
  window.GrandStayConfig = { ...getApiConfig(), nonce: '', loggedIn: false }
  return result
}

/** Purpose: save the customer's display name to their authenticated WordPress profile. */
export function updateProfile(name) {
  return apiRequest('/auth/me', { method: 'PATCH', body: JSON.stringify({ name }) })
}

/** Purpose: create a customer-owned booking using the availability and price rules enforced by the server. */
export function createBooking(booking) {
  return apiRequest('/bookings', { method: 'POST', body: JSON.stringify(booking) })
}

/** Purpose: retrieve bookings owned by the currently signed-in customer. */
export function getBookings() {
  return apiRequest('/bookings')
}

/** Purpose: retrieve food, campus transport, and checkout requests owned by the customer. */
export function getRequests() {
  return apiRequest('/requests')
}

/** Purpose: save a meal, transport, or checkout request through the authenticated customer API. */
export function createServiceRequest(request) {
  return apiRequest('/requests', { method: 'POST', body: JSON.stringify(request) })
}

/** Purpose: retrieve invoice metadata for the signed-in customer. */
export function getInvoices() {
  return apiRequest('/invoices')
}

/** Purpose: fetch a protected printable invoice and expose its HTML for a browser download. */
export async function getInvoiceHtml(id) {
  const result = await apiRequest(`/invoices/${id}/download`)
  return result.html
}

/** Purpose: load campus-wide booking summaries for users with the staff management capability. */
export function getAdminOverview() {
  return apiRequest('/admin/overview')
}

/** Purpose: retrieve the staff-only customer and staff directory. */
export function getAdminUsers() {
  return apiRequest('/admin/users')
}

/** Purpose: fetch all service requests for staff follow-up. */
export function getAdminRequests() {
  return apiRequest('/admin/requests')
}

/** Purpose: update the progress state of a meal, transport, or checkout request as staff. */
export function updateAdminRequest(id, status) {
  return apiRequest(`/admin/requests/${id}`, { method: 'PATCH', body: JSON.stringify({ status }) })
}

/** Purpose: retrieve the staff-only booking list used to review and manage reservations. */
export function getAdminBookings() {
  return apiRequest('/admin/bookings')
}

/** Purpose: update a reservation status through a capability-checked staff API. */
export function updateAdminBooking(id, updates) {
  return apiRequest(`/admin/bookings/${id}`, { method: 'PATCH', body: JSON.stringify(updates) })
}
