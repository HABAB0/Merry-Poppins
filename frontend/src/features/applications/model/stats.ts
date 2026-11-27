import type { Application } from '@/shared'
import type { AdminStat } from '@/widgets/admin-dashboard'

const countByStatus = (applications: Application[], status: string): number =>
  applications.filter((application) => application.status === status).length

const trend = (applications: Application[], count: number): string =>
  applications.length ? `${Math.round((count / applications.length) * 100)}% от всех` : 'нет заявок'

export const buildApplicationStats = (applications: Application[]): AdminStat[] => [
  {
    label: 'Всего заявок',
    value: String(applications.length),
    icon: 'inbox',
    trend: 'за неделю',
    tone: 'primary',
    trendVariant: 'neutral',
  },
  {
    label: 'Новые',
    value: String(countByStatus(applications, 'new')),
    icon: 'user-plus',
    trend: trend(applications, countByStatus(applications, 'new')),
    tone: 'warning',
    trendVariant: 'warning',
  },
  {
    label: 'В работе',
    value: String(countByStatus(applications, 'processing')),
    icon: 'clock',
    trend: trend(applications, countByStatus(applications, 'processing')),
    tone: 'secondary',
    trendVariant: 'secondary',
  },
  {
    label: 'Обработано',
    value: String(countByStatus(applications, 'done')),
    icon: 'circle-check',
    trend: trend(applications, countByStatus(applications, 'done')),
    tone: 'success',
    trendVariant: 'success',
  },
]
