import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

export default defineConfig({
  plugins: [react()],
  build: {
    rollupOptions: {
      output: {
        manualChunks(id) {
          if (id.includes('node_modules')) {
            if (id.includes('posthog-js')) return 'posthog';
            if (id.includes('gsap')) return 'gsap';
            if (id.includes('hls.js')) return 'hls';
            return 'vendor';
          }
        }
      }
    }
  }
})
