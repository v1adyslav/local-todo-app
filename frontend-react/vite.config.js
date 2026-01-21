import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import path from 'path';

export default defineConfig({
  plugins: [react()],
  // When built for production we serve the SPA from /spa/ (public/spa)
  base: '/spa/',
  build: {
    // Output into the Laravel public/spa folder
    outDir: path.resolve(__dirname, '../public/spa'),
    emptyOutDir: true,
  },
  server: {
    port: 5173,
  },
});