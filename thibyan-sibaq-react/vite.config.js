import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import path from 'path';
import fs from 'fs';

export default defineConfig(({ command }) => ({
  base: command === 'build' ? '/thibyan-assets/' : '/',
  server: {
    proxy: {
      '/kiosk/api': 'http://127.0.0.1:8000',
    },
  },
  plugins: [
    react(),
    {
      name: 'remove-html',
      closeBundle() {
        const htmlPath = path.resolve(import.meta.dirname, '../public/thibyan-assets/index.html');
        if (fs.existsSync(htmlPath)) {
          fs.unlinkSync(htmlPath);
        }
      },
    },
  ],
  build: {
    outDir: path.resolve(import.meta.dirname, '../public/thibyan-assets'),
    emptyOutDir: true,
    assetsInlineLimit: 0,
    rollupOptions: {
      input: path.resolve(import.meta.dirname, 'index.html'),
      output: {
        entryFileNames: 'thibyan.js',
        chunkFileNames: 'assets/[name]-[hash].js',
        assetFileNames: (assetInfo) => {
          if (assetInfo.name && assetInfo.name.endsWith('.css')) {
            return 'thibyan.css';
          }
          return 'assets/[name]-[hash][extname]';
        },
      },
    },
  },
}));
