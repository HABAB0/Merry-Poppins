export const Routes = {
  home: '/',
  services: '/services',
  aboutUs: '/about',
  news: '/news',
  reviews: '/reviews',
  applicationSignup: '/applications',
  login: '/login',
} as const

export type RouteName = keyof typeof Routes

export const AdminRoutes = {
  dashboard: '/admin',
  news: '/admin/news',
  users: '/admin/users',
  reviews: '/admin/reviews',
  applications: '/admin/applications',
  kids: '/admin/kids',
  groups: '/admin/groups',
  lessons: '/admin/lessons',
  pricing: '/admin/pricing',
  staff: '/admin/staff',
  settings: '/admin/settings',
} as const

export type AdminRouteName = keyof typeof AdminRoutes
