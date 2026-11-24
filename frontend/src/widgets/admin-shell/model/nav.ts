import { AdminRoutes } from '@/shared/lib'

export interface AdminNavItem {
  label: string
  icon: string
  to: string
  badge?: string
}

export const adminDashboardItem: AdminNavItem = {
  label: 'Главная',
  icon: 'layout-dashboard',
  to: AdminRoutes.dashboard,
}

export const adminNav: AdminNavItem[] = [
  adminDashboardItem,
  { label: 'Новости', icon: 'newspaper', to: AdminRoutes.news },
  { label: 'Пользователи', icon: 'users', to: AdminRoutes.users },
  { label: 'Отзывы', icon: 'message-square-text', to: AdminRoutes.reviews },
  { label: 'Заявки', icon: 'inbox', to: AdminRoutes.applications, badge: '7' },
  { label: 'Дети', icon: 'baby', to: AdminRoutes.kids },
  { label: 'Группы', icon: 'shapes', to: AdminRoutes.groups },
  { label: 'Занятия', icon: 'book-open-check', to: AdminRoutes.lessons },
  { label: 'Тарифы', icon: 'badge-dollar-sign', to: AdminRoutes.pricing },
  { label: 'Сотрудники', icon: 'user-round-cog', to: AdminRoutes.staff },
  { label: 'Настройки', icon: 'settings', to: AdminRoutes.settings },
]

export const normalizeUrl = (url: string): string => {
  const path = url.split('?')[0]?.split('#')[0] ?? '/'
  return path.length > 1 ? path.replace(/\/+$/, '') : path
}

export const findAdminNavItem = (url: string): AdminNavItem => {
  const path = normalizeUrl(url)
  const exact = adminNav.find((item) => item.to === path)
  if (exact) return exact

  const nested = adminNav
    .filter((item) => item.to !== adminDashboardItem.to && path.startsWith(`${item.to}/`))
    .sort((a, b) => b.to.length - a.to.length)

  return nested[0] ?? adminDashboardItem
}
