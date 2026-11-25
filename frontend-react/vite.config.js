import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

export default defineConfig({
  plugins: [react()],
  build: {
    modulePreload: {
      resolveDependencies(filename, deps) {
        // Exclude heavy libraries (GSAP, PostHog, HLS) from initial page load modulepreload
        return deps.filter(dep => !dep.includes('gsap') && !dep.includes('posthog') && !dep.includes('hls'));
      }
    },
    rollupOptions: {
      output: {
        manualChunks(id) {
          if (id.includes('node_modules')) {
            if (id.includes('posthog-js')) return 'posthog';
            if (id.includes('hls.js')) return 'hls';
            if (id.includes('gsap')) return undefined;
            return 'vendor';
          }
        }
      }
    }
  }
})
