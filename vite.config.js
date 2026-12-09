import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

// Purpose: bundle the React frontend as WordPress plugin assets while retaining Vite's local development server.
export default defineConfig({
  plugins: [react()],
  base: './',
  build: {
    manifest: true,
    outDir: 'wordpress/wp-content/plugins/grandstay-campus/assets/build',
    emptyOutDir: true,
    rollupOptions: { input: 'src/main.jsx' },
  },
})
