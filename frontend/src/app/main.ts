import { createInertiaApp } from '@inertiajs/vue3'
import AdminLayout from '@/app/layouts/AdminLayout.vue'
import DefaultLayout from '@/app/layouts/DefaultLayout.vue'
import { vReveal } from '@/shared/lib'

import '@/assets/css/main.css'

createInertiaApp({
  pages: '../pages',
  layout: (name) => (name.startsWith('admin/') ? AdminLayout : DefaultLayout),

  withApp(app) {
    app.directive('reveal', vReveal)
  },
})
