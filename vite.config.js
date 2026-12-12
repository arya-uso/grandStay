// Build the standalone React application and copy production assets into the WordPress plugin.
import { defineConfig } from 'vite';
// Enable React JSX transformation while keeping WordPress integration simple.
import react from '@vitejs/plugin-react';

// Configure Vite so the same source works in development and on a WordPress page.
export default defineConfig({
  // Use the React plugin for JSX and fast local refresh.
  plugins: [react()],
  // Forward local API requests to WordPress and support installations without pretty permalinks.
  server: {
    // Keep the browser API paths readable while WordPress accepts its rest_route query format.
    proxy: {
      '/wp-json': {
        // Use the local Docker WordPress host unless another development host is configured.
        target: process.env.GRANDSTAY_WP_ORIGIN || 'http://localhost:8081',
        // Preserve the host header expected by the WordPress container.
        changeOrigin: true,
        // Convert /wp-json/grandstay/v1/... to /?rest_route=/grandstay/v1/... and retain filters.
        rewrite: (path) => {
          // Split filters from the route so they remain ordinary REST query parameters.
          const [route, query] = path.replace(/^\/wp-json/, '').split('?');
          // Encode the route value while leaving availability filter parameters intact.
          return `/?rest_route=${encodeURIComponent(route)}${query ? `&${query}` : ''}`;
        }
      }
    }
  },
  // Use the repository root as the app entry point.
  root: '.',
  // Copy built frontend files into the plugin directory WordPress serves.
  build: {
    // Place distributable files where the shortcode plugin expects them.
    outDir: 'wordpress/wp-content/plugins/grandstay/assets',
    // Rebuild the asset directory from scratch on each production build.
    emptyOutDir: true,
    // Keep generated assets relative to the WordPress plugin URL.
    assetsDir: 'static',
    // Generate a manifest so PHP can reliably enqueue hashed filenames.
    manifest: true,
    // Build the React entry file as a WordPress-loadable module.
    rollupOptions: { input: 'index.html' }
  }
});
