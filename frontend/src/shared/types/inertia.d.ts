import '@inertiajs/core'

declare global {
  namespace App {
    interface PageProps {
      auth: {
        user: Models.User | null
      }
    }
  }
}

declare module '@inertiajs/core' {
  export interface InertiaConfig {
    sharedPageProps: App.PageProps
  }
}
