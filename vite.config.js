
import { defineConfig } from 'vite';
import { resolve, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
import { existsSync, unlinkSync, writeFileSync } from 'node:fs';

const themeDir = dirname(fileURLToPath(import.meta.url));

export default defineConfig({
  base: './',

  plugins: [
    {
      name: 'wordpress-hot-file',

      configureServer(server) {
        server.httpServer?.once('listening', () => {
          const address = server.httpServer.address();
          const port = address.port;

          writeFileSync(
            resolve(themeDir, 'hot'),
            `http://localhost:${port}`
          );
        });
      },

      closeBundle() {
        const hotFile = resolve(themeDir, 'hot');

        if (existsSync(hotFile)) {
          unlinkSync(hotFile);
        }
      }
    }
  ],

  server: {
    host: 'localhost',
    port: 5173,
    strictPort: true,
    cors: true
  },

  build: {
    manifest: true,
    outDir: 'dist',
    emptyOutDir: true,

    rollupOptions: {
      input: {
        main: resolve(themeDir, 'assets/js/main.js')
      }
    }
  }
});
