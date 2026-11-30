import { defineConfig } from 'vite';
import { fileURLToPath } from 'node:url';

// Source lives in /metaverse-src, the built static files go to /metaverse,
// which is what Hostinger serves after `git pull` (no build step on the server).
export default defineConfig({
  base: '/metaverse/',
  build: {
    outDir: fileURLToPath(new URL('../metaverse', import.meta.url)),
    emptyOutDir: true,
    chunkSizeWarningLimit: 1000,
  },
});
