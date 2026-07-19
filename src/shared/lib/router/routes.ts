export const Routes = {
  home: '/',
  services: '/services',
  news: '/news',
  login: '/login',
} as const

export type RouteName = keyof typeof Routes
