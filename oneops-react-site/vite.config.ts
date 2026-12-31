import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

// https://vitejs.dev/config/
export default defineConfig({
  plugins: [react()],
  build: {
    rollupOptions: {
      output: {
        entryFileNames: `assets/oneops-v2.js`,
        chunkFileNames: `assets/oneops-v2-chunk.js`,
        assetFileNames: `assets/oneops-v2.[ext]`
      }
    }
  }
})
