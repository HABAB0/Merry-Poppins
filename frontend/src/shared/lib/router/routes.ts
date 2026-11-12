export const Routes = {
  home: '/',
  services: '/services',
  aboutUs: '/about',
  news: '/news',
  reviews: '/reviews',
  login: '/login',
} as const

export type RouteName = keyof typeof Routes
