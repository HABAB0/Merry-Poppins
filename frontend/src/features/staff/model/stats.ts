import type { AdminStat } from '@/widgets/admin-dashboard'
import type { Worker } from '@/shared'

export const buildStaffStats = (workers: Worker[]): AdminStat[] => {
  const active = workers.filter((w) => w.status?.name === 'active').length
  const vacation = workers.filter((w) => w.status?.name === 'vacation').length
  const avg = workers.length
    ? Math.round((workers.reduce((sum, w) => sum + (w.experience ?? 0), 0) / workers.length) * 10) / 10
    : 0

  return [
    {
      label: 'Всего сотрудников',
      value: String(workers.length),
      icon: 'users',
      trend: 'в базе данных',
      tone: 'primary',
      trendVariant: 'primary',
    },
    {
      label: 'Работают',
      value: String(active),
      icon: 'circle-check',
      trend: workers.length ? `${Math.round((active / workers.length) * 100)}% от всех` : 'нет сотрудников',
      tone: 'success',
      trendVariant: 'success',
    },
    {
      label: 'В отпуске',
      value: String(vacation),
      icon: 'calendar',
      trend: workers.length ? `${Math.round((vacation / workers.length) * 100)}% от всех` : 'нет сотрудников',
      tone: 'warning',
      trendVariant: 'warning',
    },
    {
      label: 'Средний стаж',
      value: `${avg}`,
      icon: 'graduation-cap',
      trend: 'лет',
      tone: 'secondary',
      trendVariant: 'neutral',
    },
  ]
}
