import { fileURLToPath, URL } from 'node:url'
import { defineConfig } from 'vite'

import laravel from 'laravel-vite-plugin'
import inertia from '@inertiajs/vite'
import vue from '@vitejs/plugin-vue'
import vueDevTools from 'vite-plugin-vue-devtools'
import tailwindcss from '@tailwindcss/vite'
import svgLoader from 'vite-svg-loader'

export default defineConfig({
  envDir: '../backend',
  plugins: [
    laravel({
      input: ['src/app/main.ts'],
      publicDirectory: '../backend/public',
      buildDirectory: 'build',
      refresh: true,
    }),

    inertia(),
    vue(),
    vueDevTools(),
    tailwindcss(),
    svgLoader({
      svgoConfig: {
        plugins: [
          {
            name: 'preset-default',
            params: {
              overrides: {
                cleanupIds: false,
              },
            },
          },
        ],
      },
    }),
  ],

  resolve: {
    alias: {
      '@': fileURLToPath(new URL('./src', import.meta.url)),
    },
  },
})
