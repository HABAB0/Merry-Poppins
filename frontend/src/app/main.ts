import { createInertiaApp } from '@inertiajs/vue3'
import { createPinia } from 'pinia'
import { PiniaColada } from '@pinia/colada'

import '@/assets/css/main.css'

createInertiaApp({
  pages: '../pages',

  withApp(app) {
    app.use(createPinia())
    app.use(PiniaColada)
  },
})
