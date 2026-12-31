import react from '@vitejs/plugin-react';
import { defineConfig } from 'vitest/config';

export default defineConfig({
  plugins: [react()],
  server: {
    // In development, the API and the short links are answered by the project running in Docker.
    proxy: { '^/(api/.*|[0-9A-Za-z]{7})$': 'http://localhost:8080' },
  },
  test: { environment: 'jsdom' },
});
