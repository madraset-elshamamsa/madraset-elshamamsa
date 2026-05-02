import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';
import { imagetools } from 'vite-imagetools';

const rootDir = fileURLToPath(new URL('.', import.meta.url));
const frontendDir = path.resolve(rootDir, 'frontend');

export default defineConfig(({ command }) => ({
  appType: 'custom',
  base: command === 'build'
    ? 'https://assets.madraset-elshamamsa.com/static-js-css/'
    : '/',
  publicDir: false,
  plugins: [imagetools()],
  resolve: {
    alias: {
      '@': frontendDir,
    },
  },
  build: {
    manifest: 'manifest.json',
    outDir: path.resolve(rootDir, 'build'),
    emptyOutDir: true,
    assetsDir: '',
    rollupOptions: {
      input: {
        app: path.resolve(frontendDir, 'app.js'),
      },
    },
  },
  server: {
    host: 'localhost',
    port: 5173,
    strictPort: true,
    cors: true,
    origin: 'http://localhost:5173',
  },
}));
