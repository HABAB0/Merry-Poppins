export const Routes = {
  home: '/',
  services: '/services',
  login: '/login',
} as const

export type RouteName = keyof typeof Routes
