import type { BadgeVariants } from '@/shared'

export type AdminStatTone = 'primary' | 'secondary' | 'success' | 'warning' | 'danger'

export interface AdminStat {
  label: string
  value: string
  icon: string
  trend: string
  tone: AdminStatTone
  trendVariant: BadgeVariants['variant']
}

export const dashboardStats: AdminStat[] = [
  {
    label: 'Пользователи',
    value: '248',
    icon: 'users',
    trend: '+12 за месяц',
    tone: 'primary',
    trendVariant: 'primary',
  },
  {
    label: 'Новости',
    value: '36',
    icon: 'newspaper',
    trend: '+4 за месяц',
    tone: 'secondary',
    trendVariant: 'secondary',
  },
  {
    label: 'Новые заявки',
    value: '7',
    icon: 'inbox',
    trend: 'Требуют внимания',
    tone: 'warning',
    trendVariant: 'warning',
  },
  {
    label: 'Отзывы',
    value: '128',
    icon: 'message-square-text',
    trend: '+9 за месяц',
    tone: 'success',
    trendVariant: 'success',
  },
]

export interface DashboardNews {
  id: number
  title: string
  category: string
  date: string
  status: 'published' | 'draft' | 'pending'
}

export const dashboardNews: DashboardNews[] = [
  {
    id: 1,
    title: 'Осенний утренник: как это было',
    category: 'События',
    date: '18 ноября',
    status: 'published',
  },
  {
    id: 2,
    title: 'Открыт набор в группу «Почемучки»',
    category: 'Набор',
    date: '15 ноября',
    status: 'published',
  },
  {
    id: 3,
    title: 'Новое меню и расписание питания',
    category: 'Объявления',
    date: '12 ноября',
    status: 'pending',
  },
  {
    id: 4,
    title: 'День открытых дверей в декабре',
    category: 'Анонсы',
    date: '10 ноября',
    status: 'draft',
  },
]

export const newsStatus: Record<
  DashboardNews['status'],
  { label: string; variant: BadgeVariants['variant'] }
> = {
  published: { label: 'Опубликовано', variant: 'success' },
  draft: { label: 'Черновик', variant: 'neutral' },
  pending: { label: 'На проверке', variant: 'warning' },
}

export interface DashboardUser {
  id: number
  name: string
  role: string
  time: string
}

export const dashboardUsers: DashboardUser[] = [
  { id: 1, name: 'Анна Смирнова', role: 'Родитель', time: '5 мин назад' },
  { id: 2, name: 'Игорь Петров', role: 'Родитель', time: '24 мин назад' },
  { id: 3, name: 'Мария Козлова', role: 'Воспитатель', time: '1 час назад' },
  { id: 4, name: 'Дмитрий Соколов', role: 'Родитель', time: '2 часа назад' },
]

export interface DashboardApplication {
  id: number
  parent: string
  phone: string
  comment: string
  date: string
  status: 'new' | 'processing' | 'done'
}

export const dashboardApplications: DashboardApplication[] = [
  {
    id: 1,
    parent: 'Екатерина Иванова',
    phone: '+7 (912) 345-67-89',
    comment: 'Хотим посмотреть группу полного дня',
    date: '20 ноября',
    status: 'new',
  },
  {
    id: 2,
    parent: 'Сергей Морозов',
    phone: '+7 (903) 111-22-33',
    comment: 'Интересует логопед и подготовка к школе',
    date: '19 ноября',
    status: 'processing',
  },
  {
    id: 3,
    parent: 'Ольга Кузнецова',
    phone: '+7 (926) 777-88-99',
    comment: 'Прошу рассказать о расписании и питании',
    date: '18 ноября',
    status: 'done',
  },
]

export const applicationStatus: Record<
  DashboardApplication['status'],
  { label: string; variant: BadgeVariants['variant'] }
> = {
  new: { label: 'Новая', variant: 'warning' },
  processing: { label: 'В работе', variant: 'secondary' },
  done: { label: 'Обработана', variant: 'success' },
}
