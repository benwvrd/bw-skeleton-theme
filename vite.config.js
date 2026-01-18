import { defineConfig } from 'vite';

export default defineConfig({
  build: {
    // output directory for compiled assets
    outDir: 'assets',
    rollupOptions: {
      // your entry points
      input: {
        main: 'resources/js/main.js',
        style: 'resources/css/app.css',
      },
    },
  },
  server: {
    // This allows for HMR (Hot Module Replacement)
    cors: true,
    strictPort: true,
    port: 3000,
  },
});