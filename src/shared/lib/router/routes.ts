export const Routes = {
  home: '/',
  services: '/services',
  aboutUs: '/aboutUs',
  login: '/login',
} as const

export type RouteName = keyof typeof Routes
