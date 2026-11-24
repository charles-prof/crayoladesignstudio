import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

// Custom plugin to make production stylesheets non-blocking via media="print" onload="this.media='all'"
function nonBlockingCss() {
  return {
    name: 'non-blocking-css',
    enforce: 'post',
    transformIndexHtml(html) {
      return html.replace(
        /<link rel="stylesheet" crossorigin href="([^"]+\.css)">/g,
        '<link rel="stylesheet" crossorigin href="$1" media="print" onload="this.media=\'all\'">\n    <noscript><link rel="stylesheet" crossorigin href="$1"></noscript>'
      );
    }
  };
}

export default defineConfig({
  plugins: [react(), nonBlockingCss()],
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
            if (id.includes('gsap')) return 'gsap';
            if (id.includes('hls.js')) return 'hls';
            return 'vendor';
          }
        }
      }
    }
  }
})
