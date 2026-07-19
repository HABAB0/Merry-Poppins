export const Routes = {
  home: '/',
  services: '/services',
  aboutUs: '/aboutUs',
  news: '/news',
  reviews: '/reviews',
  login: '/login',
} as const

export type RouteName = keyof typeof Routes
