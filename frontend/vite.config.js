import { defineConfig, loadEnv } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '')
  return {
    plugins: [vue()],
    define: {
      'import.meta.env.VITE_API_URL': JSON.stringify(env.VITE_API_URL || '/api'),
    },
    server: {
      host: '0.0.0.0',
      port: 5173,
      allowedHosts: ['telega-test.ru.tuna.am'],
    },
    build: {
      outDir: 'dist',
    },
  }
})
